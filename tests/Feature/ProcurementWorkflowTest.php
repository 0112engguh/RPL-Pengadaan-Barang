<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReturnRecord;
use App\Models\UnitOfMeasure;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcurementWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private WorkUnit $workUnit;

    private Item $item;

    private Vendor $vendor;

    private Vendor $otherVendor;

    private User $staff;

    private User $approver;

    private User $procurement;

    private User $vendorUser;

    private User $otherVendorUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->workUnit = WorkUnit::create(['code' => 'WU-01', 'name' => 'Unit Umum']);
        $unit = UnitOfMeasure::create(['code' => 'PCS', 'name' => 'Piece', 'symbol' => 'pcs']);
        $category = ItemCategory::create(['code' => 'CAT-01', 'name' => 'ATK']);

        $this->item = Item::create([
            'code' => 'ITM-01',
            'name' => 'Kertas A4',
            'category_id' => $category->id,
            'unit_of_measure_id' => $unit->id,
            'last_price' => 50000,
        ]);

        $this->vendor = Vendor::create(['code' => 'VND-01', 'name' => 'CV Sumber Makmur']);
        $this->otherVendor = Vendor::create(['code' => 'VND-02', 'name' => 'PT Lain']);

        $this->staff = User::factory()->create(['role' => 'staff', 'work_unit_id' => $this->workUnit->id]);
        $this->approver = User::factory()->create(['role' => 'approver']);
        $this->procurement = User::factory()->create(['role' => 'procurement']);
        $this->vendorUser = User::factory()->create(['role' => 'vendor', 'vendor_id' => $this->vendor->id]);
        $this->otherVendorUser = User::factory()->create(['role' => 'vendor', 'vendor_id' => $this->otherVendor->id]);
    }

    public function test_staff_can_submit_purchase_request(): void
    {
        $this->actingAs($this->staff)->post('/staff/purchase-requests', [
            'reason' => 'Kebutuhan alat tulis bulan ini.',
            'action' => 'submit',
            'items' => [
                ['item_id' => $this->item->id, 'quantity' => 5],
            ],
        ])->assertRedirect();

        $pr = PurchaseRequest::firstOrFail();

        $this->assertSame('menunggu_persetujuan', $pr->status);
        $this->assertSame($this->staff->id, $pr->requested_by);
        $this->assertSame(1, $pr->items()->count());
        $this->assertDatabaseHas('approval_histories', [
            'purchase_request_id' => $pr->id,
            'action' => 'submit',
        ]);
    }

    public function test_purchase_request_requires_at_least_one_item(): void
    {
        $this->actingAs($this->staff)->post('/staff/purchase-requests', [
            'reason' => 'Tanpa barang.',
            'action' => 'submit',
            'items' => [],
        ])->assertSessionHasErrors('items');
    }

    public function test_staff_cannot_view_another_staffs_purchase_request(): void
    {
        $otherStaff = User::factory()->create(['role' => 'staff']);
        $pr = $this->makePurchaseRequest();

        $this->actingAs($otherStaff)->get("/staff/purchase-requests/{$pr->id}")->assertForbidden();
        $this->actingAs($this->staff)->get("/staff/purchase-requests/{$pr->id}")->assertOk();
    }

    public function test_approver_can_approve_or_reject_a_pending_request(): void
    {
        $pr = $this->makePurchaseRequest('menunggu_persetujuan');

        $this->actingAs($this->approver)->get("/approver/purchase-requests/{$pr->id}")->assertOk();

        $this->actingAs($this->approver)->post("/approver/purchase-requests/{$pr->id}/reject", [])
            ->assertSessionHasErrors('note');

        $this->actingAs($this->approver)->post("/approver/purchase-requests/{$pr->id}/approve", [
            'note' => 'Disetujui.',
        ])->assertRedirect(route('approver.purchase-requests.index'));

        $pr->refresh();
        $this->assertSame('disetujui', $pr->status);
        $this->assertSame($this->approver->id, $pr->approved_by);
        $this->assertDatabaseHas('approval_histories', [
            'purchase_request_id' => $pr->id,
            'action' => 'approve',
        ]);
    }

    public function test_rejected_request_cannot_be_approved_twice(): void
    {
        $pr = $this->makePurchaseRequest('menunggu_persetujuan');

        $this->actingAs($this->approver)->post("/approver/purchase-requests/{$pr->id}/reject", [
            'note' => 'Anggaran tidak tersedia.',
        ])->assertRedirect();

        $this->assertSame('ditolak', $pr->fresh()->status);

        $this->actingAs($this->approver)->post("/approver/purchase-requests/{$pr->id}/approve")
            ->assertStatus(422);
    }

    public function test_procurement_can_create_po_from_approved_request(): void
    {
        $pr = $this->makePurchaseRequest();

        $this->actingAs($this->procurement)->post('/procurement/purchase-orders', [
            'purchase_request_id' => $pr->id,
            'vendor_id' => $this->vendor->id,
            'expected_date' => now()->addWeek()->toDateString(),
            'items' => [
                ['item_id' => $this->item->id, 'quantity' => 10, 'price' => 50000],
            ],
        ])->assertRedirect();

        $po = PurchaseOrder::firstOrFail();

        $this->assertSame('menunggu_konfirmasi_vendor', $po->status);
        $this->assertSame('500000.00', $po->total_amount);
        $this->assertSame('po_dibuat', $pr->fresh()->status);
    }

    public function test_same_request_cannot_get_a_second_po(): void
    {
        $pr = $this->makePurchaseRequest();
        $this->makePurchaseOrder($pr);

        $this->actingAs($this->procurement)->post('/procurement/purchase-orders', [
            'purchase_request_id' => $pr->id,
            'vendor_id' => $this->vendor->id,
            'items' => [
                ['item_id' => $this->item->id, 'quantity' => 10, 'price' => 50000],
            ],
        ])->assertStatus(422);

        $this->assertSame(1, PurchaseOrder::count());
    }

    public function test_vendor_can_only_see_their_own_purchase_orders(): void
    {
        $po = $this->makePurchaseOrder($this->makePurchaseRequest());

        $this->actingAs($this->vendorUser)->get("/vendor/purchase-orders/{$po->id}")->assertOk();
        $this->actingAs($this->otherVendorUser)->get("/vendor/purchase-orders/{$po->id}")->assertForbidden();

        $this->actingAs($this->otherVendorUser)
            ->post("/vendor/purchase-orders/{$po->id}/confirm")
            ->assertForbidden();

        $this->assertSame('menunggu_konfirmasi_vendor', $po->fresh()->status);
    }

    public function test_vendor_confirmation_shipping_and_complete_goods_receipt_close_the_flow(): void
    {
        $pr = $this->makePurchaseRequest();
        $po = $this->makePurchaseOrder($pr);

        $this->actingAs($this->vendorUser)
            ->post("/vendor/purchase-orders/{$po->id}/confirm", ['note' => 'Siap diproses.'])
            ->assertRedirect();

        $this->assertSame('dikonfirmasi_vendor', $po->fresh()->status);
        $this->assertSame('diproses', $pr->fresh()->status);

        $this->actingAs($this->vendorUser)
            ->post("/vendor/purchase-orders/{$po->id}/ship", ['note' => 'Dikirim kurir internal.'])
            ->assertRedirect();

        $this->assertSame('dalam_pengiriman', $po->fresh()->status);

        $poItem = $po->items()->firstOrFail();

        $this->actingAs($this->procurement)->post('/procurement/goods-receipts', [
            'purchase_order_id' => $po->id,
            'received_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'quantity_received' => 10,
                    'quantity_rejected' => 0,
                    'condition' => 'baik',
                ],
            ],
        ])->assertRedirect(route('procurement.goods-receipts.index'));

        $this->assertSame('selesai', $po->fresh()->status);
        $this->assertSame('selesai', $pr->fresh()->status);
        $this->assertDatabaseHas('goods_receipts', ['purchase_order_id' => $po->id, 'status' => 'lengkap']);
    }

    public function test_goods_receipt_cannot_exceed_ordered_quantity(): void
    {
        $po = $this->makePurchaseOrder($this->makePurchaseRequest());
        $poItem = $po->items()->firstOrFail();

        $this->actingAs($this->procurement)->post('/procurement/goods-receipts', [
            'purchase_order_id' => $po->id,
            'received_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'quantity_received' => 11,
                    'quantity_rejected' => 0,
                    'condition' => 'baik',
                ],
            ],
        ])->assertStatus(422);

        $this->assertDatabaseCount('goods_receipts', 0);
    }

    public function test_return_flow_from_damaged_goods_to_vendor_reshipment(): void
    {
        $pr = $this->makePurchaseRequest();
        $po = $this->makePurchaseOrder($pr);
        $poItem = $po->items()->firstOrFail();

        $this->actingAs($this->procurement)->post('/procurement/goods-receipts', [
            'purchase_order_id' => $po->id,
            'received_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'quantity_received' => 10,
                    'quantity_rejected' => 2,
                    'condition' => 'rusak',
                    'note' => 'Dua dus penyok.',
                ],
            ],
        ])->assertRedirect();

        $this->assertSame('perlu_retur', $po->fresh()->status);
        $this->assertSame('perlu_retur', $pr->fresh()->status);

        $this->actingAs($this->procurement)->post('/procurement/returns', [
            'purchase_order_id' => $po->id,
            'reason' => 'Barang rusak saat diterima.',
        ])->assertRedirect();

        $return = ReturnRecord::firstOrFail();
        $this->assertSame('diminta', $return->status);
        $this->assertSame($this->vendor->id, $return->vendor_id);

        $this->actingAs($this->otherVendorUser)
            ->post("/vendor/returns/{$return->id}/confirm", ['resolution_note' => 'Coba.'])
            ->assertForbidden();

        $this->actingAs($this->vendorUser)
            ->post("/vendor/returns/{$return->id}/confirm", ['resolution_note' => 'Kami kirim pengganti.'])
            ->assertRedirect();

        $this->assertSame('dikonfirmasi', $return->fresh()->status);

        $this->actingAs($this->vendorUser)
            ->post("/vendor/returns/{$return->id}/ship", ['resolution_note' => 'Pengganti dikirim.'])
            ->assertRedirect();

        $this->assertSame('dikirim_ulang', $return->fresh()->status);

        $this->actingAs($this->procurement)
            ->post("/procurement/returns/{$return->id}/complete")
            ->assertRedirect();

        $this->assertSame('selesai', $return->fresh()->status);

        // PO masih perlu retur sampai barang pengganti diterima.
        $this->assertSame('perlu_retur', $po->fresh()->status);

        $this->actingAs($this->procurement)->post('/procurement/goods-receipts', [
            'purchase_order_id' => $po->id,
            'received_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'quantity_received' => 2,
                    'quantity_rejected' => 0,
                    'condition' => 'baik',
                ],
            ],
        ])->assertRedirect(route('procurement.goods-receipts.index'));

        $this->assertSame('selesai', $po->fresh()->status);
        $this->assertSame('selesai', $pr->fresh()->status);
    }

    public function test_report_export_streams_csv(): void
    {
        $this->makePurchaseRequest();

        $response = $this->actingAs($this->procurement)->get('/procurement/reports/export?type=pr');

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_po_can_be_downloaded_as_pdf(): void
    {
        $po = $this->makePurchaseOrder($this->makePurchaseRequest());

        $response = $this->actingAs($this->procurement)
            ->get("/procurement/purchase-orders/{$po->id}/pdf");

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    private function makePurchaseRequest(string $status = 'disetujui'): PurchaseRequest
    {
        $pr = PurchaseRequest::create([
            'pr_number' => 'PR-TEST-'.PurchaseRequest::count() + 1,
            'requested_by' => $this->staff->id,
            'work_unit_id' => $this->workUnit->id,
            'reason' => 'Kebutuhan operasional.',
            'estimated_total' => 500000,
            'status' => $status,
            'submitted_at' => now(),
            'approved_by' => $status === 'disetujui' ? $this->approver->id : null,
            'approved_at' => $status === 'disetujui' ? now() : null,
        ]);

        $pr->items()->create([
            'item_id' => $this->item->id,
            'quantity' => 10,
        ]);

        return $pr;
    }

    private function makePurchaseOrder(PurchaseRequest $pr): PurchaseOrder
    {
        $po = PurchaseOrder::create([
            'po_number' => 'PO-TEST-'.PurchaseOrder::count() + 1,
            'purchase_request_id' => $pr->id,
            'vendor_id' => $this->vendor->id,
            'created_by' => $this->procurement->id,
            'total_amount' => 500000,
            'status' => 'menunggu_konfirmasi_vendor',
        ]);

        $po->items()->create([
            'item_id' => $this->item->id,
            'quantity' => 10,
            'price' => 50000,
            'subtotal' => 500000,
        ]);

        return $po;
    }
}
