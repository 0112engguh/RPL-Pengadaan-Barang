<?php

namespace Database\Seeders;

use App\Models\ApprovalHistory;
use App\Models\GoodsReceipt;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReturnRecord;
use App\Models\Setting;
use App\Models\UnitOfMeasure;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorDeliveryConfirmation;
use App\Models\WorkUnit;
use App\Support\Recorder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->settings();
            [$units, $categories, $uoms] = $this->masterData();
            [$items, $vendors] = $this->itemsAndVendors($categories, $uoms);
            $users = $this->users($units, $vendors);
            $this->transactions($users, $units, $items, $vendors);
        });
    }

    private function settings(): void
    {
        foreach ([
            'company_name' => 'SiPBarang',
            'company_address' => 'Jl. Diponegoro No. 18, Jakarta Pusat 10320',
            'pr_prefix' => 'PR',
            'po_prefix' => 'PO',
            'gr_prefix' => 'GR',
            'return_prefix' => 'RET',
        ] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }

    private function masterData(): array
    {
        $units = collect([
            ['code' => 'IT', 'name' => 'IT Support', 'description' => 'Infrastruktur dan layanan TI'],
            ['code' => 'SEK', 'name' => 'Sekretariat Utama', 'description' => 'Administrasi dan kesekretariatan'],
            ['code' => 'KEU', 'name' => 'Keuangan', 'description' => 'Anggaran dan pelaporan'],
            ['code' => 'UM', 'name' => 'Umum & Rumah Tangga', 'description' => 'Sarana dan prasarana kantor'],
        ])->mapWithKeys(fn ($row) => [$row['code'] => WorkUnit::create($row)]);

        $categories = collect([
            ['code' => 'ATK', 'name' => 'Alat Tulis Kantor'],
            ['code' => 'IT', 'name' => 'Perangkat IT'],
            ['code' => 'FUR', 'name' => 'Furnitur'],
            ['code' => 'ELK', 'name' => 'Elektronik'],
        ])->mapWithKeys(fn ($row) => [$row['code'] => ItemCategory::create($row)]);

        $uoms = collect([
            ['code' => 'RIM', 'name' => 'Rim', 'symbol' => 'rim'],
            ['code' => 'BTL', 'name' => 'Botol', 'symbol' => 'botol'],
            ['code' => 'UNIT', 'name' => 'Unit', 'symbol' => 'unit'],
            ['code' => 'BOX', 'name' => 'Box', 'symbol' => 'box'],
            ['code' => 'PCS', 'name' => 'Pieces', 'symbol' => 'pcs'],
        ])->mapWithKeys(fn ($row) => [$row['code'] => UnitOfMeasure::create($row)]);

        return [$units, $categories, $uoms];
    }

    private function itemsAndVendors($categories, $uoms): array
    {
        $items = collect([
            ['code' => 'ITM-001', 'name' => 'Kertas HVS A4 70gsm', 'category' => 'ATK', 'uom' => 'RIM', 'price' => 55000],
            ['code' => 'ITM-002', 'name' => 'Tinta Printer Epson Original', 'category' => 'ATK', 'uom' => 'BTL', 'price' => 125000],
            ['code' => 'ITM-003', 'name' => 'Laptop Core i7 16GB RAM', 'category' => 'IT', 'uom' => 'UNIT', 'price' => 15025000],
            ['code' => 'ITM-004', 'name' => 'Kursi Kerja Ergonomis Mesh', 'category' => 'FUR', 'uom' => 'UNIT', 'price' => 1750000],
            ['code' => 'ITM-005', 'name' => 'Proyektor Portable 4K', 'category' => 'ELK', 'uom' => 'UNIT', 'price' => 5000000],
            ['code' => 'ITM-006', 'name' => 'Hard Disk External 2TB', 'category' => 'IT', 'uom' => 'UNIT', 'price' => 1250000],
            ['code' => 'ITM-007', 'name' => 'Map Arsip Plastik', 'category' => 'ATK', 'uom' => 'BOX', 'price' => 45000],
            ['code' => 'ITM-008', 'name' => 'Kabel HDMI 3 Meter', 'category' => 'ELK', 'uom' => 'PCS', 'price' => 95000],
        ])->mapWithKeys(fn ($row) => [$row['code'] => Item::create([
            'code' => $row['code'],
            'name' => $row['name'],
            'category_id' => $categories[$row['category']]->id,
            'unit_of_measure_id' => $uoms[$row['uom']]->id,
            'last_price' => $row['price'],
            'description' => $row['name'],
            'is_active' => true,
        ])]);

        $vendors = collect([
            ['code' => 'VND-001', 'name' => 'PT Sumber Makmur', 'contact_person' => 'Hendra Wijaya', 'phone' => '081234567890', 'email' => 'sales@sumbermakmur.co.id', 'address' => 'Jl. Industri No. 1, Jakarta Pusat'],
            ['code' => 'VND-002', 'name' => 'CV Cipta Mandiri', 'contact_person' => 'Dewi Lestari', 'phone' => '081987654321', 'email' => 'sales@ciptamandiri.co.id', 'address' => 'Jl. Raya Bogor KM 24, Depok'],
            ['code' => 'VND-003', 'name' => 'PT Teknologi Nusantara', 'contact_person' => 'Rudi Hermawan', 'phone' => '085711223344', 'email' => 'info@teknusa.com', 'address' => 'Kawasan Cyber 2, Jakarta Selatan'],
        ])->mapWithKeys(fn ($row) => [$row['code'] => Vendor::create($row)]);

        return [$items, $vendors];
    }

    private function users($units, $vendors): array
    {
        $make = fn (array $data) => User::create([
            'password' => Hash::make('password'),
            'is_active' => true,
            ...$data,
        ]);

        return [
            'admin' => $make(['name' => 'Super Admin', 'email' => 'admin@sipbarang.local', 'role' => 'super_admin']),
            'staff' => $make(['name' => 'Ratna Dewi', 'email' => 'staff@sipbarang.local', 'role' => 'staff', 'work_unit_id' => $units['IT']->id, 'phone' => '081200000001']),
            'staff2' => $make(['name' => 'Ahmad Fauzi', 'email' => 'ahmad@sipbarang.local', 'role' => 'staff', 'work_unit_id' => $units['SEK']->id]),
            'approver' => $make(['name' => 'Sinta Wulandari', 'email' => 'approver@sipbarang.local', 'role' => 'approver', 'phone' => '081200000002']),
            'procurement' => $make(['name' => 'Budi Santoso', 'email' => 'procurement@sipbarang.local', 'role' => 'procurement', 'phone' => '081200000003']),
            'vendor' => $make(['name' => 'Hendra Wijaya (PT Sumber Makmur)', 'email' => 'vendor@sipbarang.local', 'role' => 'vendor', 'vendor_id' => $vendors['VND-001']->id]),
            'vendor2' => $make(['name' => 'Dewi Lestari (CV Cipta Mandiri)', 'email' => 'vendor2@sipbarang.local', 'role' => 'vendor', 'vendor_id' => $vendors['VND-002']->id]),
        ];
    }

    private function transactions(array $users, $units, $items, $vendors): void
    {
        $now = now();

        $createPr = function (array $data, array $lines) use ($users, $units) {
            $pr = PurchaseRequest::create([
                'requested_by' => $users['staff']->id,
                'work_unit_id' => $units['IT']->id,
                'estimated_total' => 0,
                ...$data,
            ]);

            $total = 0;
            foreach ($lines as $line) {
                $item = $line['item'];
                $pr->items()->create([
                    'item_id' => $item->id,
                    'quantity' => $line['quantity'],
                    'note' => $line['note'] ?? null,
                ]);
                $total += ($item->last_price ?? 0) * $line['quantity'];
            }
            $pr->update(['estimated_total' => $total]);

            return $pr;
        };

        // 1. PR selesai -> PO -> penerimaan lengkap
        $pr1 = $createPr([
            'pr_number' => 'PR-20261101-A001',
            'reason' => 'Pengadaan perlengkapan IT dan ATK triwulan IV.',
            'needed_date' => $now->copy()->addDays(10)->toDateString(),
            'status' => 'selesai',
            'submitted_at' => $now->copy()->subDays(9),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(8),
            'approval_note' => 'Disetujui sesuai kebutuhan operasional.',
            'created_at' => $now->copy()->subDays(10),
        ], [
            ['item' => $items['ITM-001'], 'quantity' => 40],
            ['item' => $items['ITM-002'], 'quantity' => 12],
            ['item' => $items['ITM-003'], 'quantity' => 3],
        ]);
        ApprovalHistory::create(['purchase_request_id' => $pr1->id, 'user_id' => $users['staff']->id, 'action' => 'submit', 'note' => 'Pengajuan dikirim.', 'created_at' => $now->copy()->subDays(9)]);
        ApprovalHistory::create(['purchase_request_id' => $pr1->id, 'user_id' => $users['approver']->id, 'action' => 'approve', 'note' => 'Disetujui.', 'created_at' => $now->copy()->subDays(8)]);

        $po1 = PurchaseOrder::create([
            'po_number' => 'PO-20261103-A001',
            'purchase_request_id' => $pr1->id,
            'vendor_id' => $vendors['VND-001']->id,
            'created_by' => $users['procurement']->id,
            'delivery_address' => 'Gedung Utama, Lantai 3, IT Support',
            'delivery_note' => 'Kirim pada jam kerja.',
            'expected_date' => $now->copy()->subDays(4)->toDateString(),
            'total_amount' => 48750000,
            'status' => 'selesai',
            'confirmed_at' => $now->copy()->subDays(6),
            'created_at' => $now->copy()->subDays(7),
        ]);
        $po1Lines = [
            ['item' => $items['ITM-001'], 'quantity' => 40, 'price' => 55000],
            ['item' => $items['ITM-002'], 'quantity' => 12, 'price' => 125000],
            ['item' => $items['ITM-003'], 'quantity' => 3, 'price' => 15025000],
        ];
        foreach ($po1Lines as $line) {
            $po1->items()->create([
                'item_id' => $line['item']->id,
                'quantity' => $line['quantity'],
                'price' => $line['price'],
                'subtotal' => $line['price'] * $line['quantity'],
            ]);
        }
        VendorDeliveryConfirmation::create(['purchase_order_id' => $po1->id, 'vendor_id' => $po1->vendor_id, 'user_id' => $users['vendor']->id, 'status' => 'dikonfirmasi', 'estimated_delivery_date' => $now->copy()->subDays(5)->toDateString(), 'note' => 'Pesanan dikonfirmasi.']);
        VendorDeliveryConfirmation::create(['purchase_order_id' => $po1->id, 'vendor_id' => $po1->vendor_id, 'user_id' => $users['vendor']->id, 'status' => 'dikirim', 'note' => 'Barang dikirim lengkap.']);

        $gr1 = GoodsReceipt::create([
            'gr_number' => 'GR-20261104-A001',
            'purchase_order_id' => $po1->id,
            'received_by' => $users['procurement']->id,
            'received_date' => $now->copy()->subDays(4)->toDateString(),
            'status' => 'lengkap',
            'note' => 'Barang diterima lengkap.',
            'inspection_note' => 'Semua barang sesuai PO dan kondisi baik.',
        ]);
        foreach ($po1->items as $poItem) {
            $gr1->items()->create([
                'purchase_order_item_id' => $poItem->id,
                'quantity_received' => $poItem->quantity,
                'quantity_rejected' => 0,
                'condition' => 'baik',
                'matches_po' => true,
                'note' => 'Kondisi baik',
            ]);
        }

        // 2. PR perlu retur
        $pr2 = $createPr([
            'pr_number' => 'PR-20261102-A002',
            'reason' => 'Pengadaan laptop untuk tim analis data.',
            'needed_date' => $now->copy()->addDays(5)->toDateString(),
            'status' => 'perlu_retur',
            'submitted_at' => $now->copy()->subDays(7),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(6),
            'approval_note' => 'Disetujui.',
            'created_at' => $now->copy()->subDays(8),
        ], [['item' => $items['ITM-003'], 'quantity' => 2]]);
        $po2 = PurchaseOrder::create([
            'po_number' => 'PO-20261105-A002',
            'purchase_request_id' => $pr2->id,
            'vendor_id' => $vendors['VND-002']->id,
            'created_by' => $users['procurement']->id,
            'delivery_address' => 'Gedung Utama, Lantai 3',
            'expected_date' => $now->copy()->subDays(2)->toDateString(),
            'total_amount' => 30050000,
            'status' => 'perlu_retur',
            'confirmed_at' => $now->copy()->subDays(5),
            'created_at' => $now->copy()->subDays(6),
        ]);
        $po2Item = $po2->items()->create(['item_id' => $items['ITM-003']->id, 'quantity' => 2, 'price' => 15025000, 'subtotal' => 30050000]);
        VendorDeliveryConfirmation::create(['purchase_order_id' => $po2->id, 'vendor_id' => $po2->vendor_id, 'user_id' => $users['vendor2']->id, 'status' => 'dikirim', 'note' => 'Dikirim.']);
        $gr2 = GoodsReceipt::create([
            'gr_number' => 'GR-20261106-A002',
            'purchase_order_id' => $po2->id,
            'received_by' => $users['procurement']->id,
            'received_date' => $now->copy()->subDays(2)->toDateString(),
            'status' => 'sebagian',
            'note' => 'Satu unit rusak saat diterima.',
            'inspection_note' => 'Unit kedua layar retak.',
        ]);
        $gr2->items()->create(['purchase_order_item_id' => $po2Item->id, 'quantity_received' => 2, 'quantity_rejected' => 1, 'condition' => 'rusak', 'matches_po' => false, 'note' => 'Layar retak']);
        ReturnRecord::create([
            'return_number' => 'RET-20261107-A001',
            'purchase_order_id' => $po2->id,
            'goods_receipt_id' => $gr2->id,
            'requested_by' => $users['procurement']->id,
            'vendor_id' => $po2->vendor_id,
            'reason' => 'Satu unit laptop rusak dan perlu diganti.',
            'status' => 'diminta',
            'expected_date' => $now->copy()->addDays(5)->toDateString(),
        ]);

        // 3. PR menunggu persetujuan
        $createPr([
            'pr_number' => 'PR-20261108-A003',
            'reason' => 'Pengadaan hard disk eksternal untuk backup data unit.',
            'needed_date' => $now->copy()->addDays(7)->toDateString(),
            'status' => 'menunggu_persetujuan',
            'submitted_at' => $now->copy()->subHours(5),
            'created_at' => $now->copy()->subHours(6),
        ], [
            ['item' => $items['ITM-006'], 'quantity' => 4],
            ['item' => $items['ITM-008'], 'quantity' => 6],
        ]);

        // 4. PR ditolak
        $pr4 = $createPr([
            'pr_number' => 'PR-20261103-A004',
            'reason' => 'Pengadaan proyektor tambahan untuk ruang rapat.',
            'status' => 'ditolak',
            'submitted_at' => $now->copy()->subDays(6),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(5),
            'approval_note' => 'Anggaran perangkat rapat sudah terpakai pada kuartal ini.',
            'created_at' => $now->copy()->subDays(7),
        ], [['item' => $items['ITM-005'], 'quantity' => 1]]);
        ApprovalHistory::create(['purchase_request_id' => $pr4->id, 'user_id' => $users['approver']->id, 'action' => 'reject', 'note' => 'Anggaran perangkat rapat sudah terpakai pada kuartal ini.', 'created_at' => $now->copy()->subDays(5)]);

        // 5. PR draft
        $createPr([
            'pr_number' => 'PR-20261109-A005',
            'reason' => 'Rencana pengadaan kursi kerja untuk ruang baru.',
            'status' => 'draft',
            'created_at' => $now->copy()->subDay(),
        ], [['item' => $items['ITM-004'], 'quantity' => 5]]);

        // 6. PR disetujui, siap dibuat PO
        $createPr([
            'pr_number' => 'PR-20261109-A006',
            'reason' => 'Pengadaan map arsip untuk penataan dokumen.',
            'status' => 'disetujui',
            'submitted_at' => $now->copy()->subDays(2),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDay(),
            'approval_note' => 'Disetujui, silakan proses pengadaan.',
            'created_at' => $now->copy()->subDays(3),
        ], [['item' => $items['ITM-007'], 'quantity' => 20]]);

        // 7. PR PO dibuat, menunggu konfirmasi vendor
        $pr7 = $createPr([
            'pr_number' => 'PR-20261107-A007',
            'reason' => 'Pengadaan tinta printer untuk seluruh unit kerja.',
            'status' => 'po_dibuat',
            'submitted_at' => $now->copy()->subDays(4),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(3),
            'approval_note' => 'Disetujui.',
            'created_at' => $now->copy()->subDays(5),
        ], [['item' => $items['ITM-002'], 'quantity' => 8]]);
        $po7 = PurchaseOrder::create([
            'po_number' => 'PO-20261109-A007',
            'purchase_request_id' => $pr7->id,
            'vendor_id' => $vendors['VND-001']->id,
            'created_by' => $users['procurement']->id,
            'delivery_address' => 'Gedung Utama, Lantai 2',
            'expected_date' => $now->copy()->addDays(4)->toDateString(),
            'total_amount' => 1000000,
            'status' => 'menunggu_konfirmasi_vendor',
            'created_at' => $now->copy()->subDay(),
        ]);
        $po7->items()->create(['item_id' => $items['ITM-002']->id, 'quantity' => 8, 'price' => 125000, 'subtotal' => 1000000]);

        // 8. PR dalam pengiriman
        $pr8 = $createPr([
            'pr_number' => 'PR-20261105-A008',
            'reason' => 'Pengadaan kabel HDMI untuk ruang presentasi.',
            'status' => 'dalam_pengiriman',
            'submitted_at' => $now->copy()->subDays(5),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(4),
            'approval_note' => 'Disetujui.',
            'created_at' => $now->copy()->subDays(6),
        ], [['item' => $items['ITM-008'], 'quantity' => 4]]);
        $po8 = PurchaseOrder::create([
            'po_number' => 'PO-20261108-A008',
            'purchase_request_id' => $pr8->id,
            'vendor_id' => $vendors['VND-002']->id,
            'created_by' => $users['procurement']->id,
            'delivery_address' => 'Gedung Utama, Lantai 1',
            'expected_date' => $now->copy()->addDays(2)->toDateString(),
            'total_amount' => 380000,
            'status' => 'dalam_pengiriman',
            'confirmed_at' => $now->copy()->subDays(2),
            'created_at' => $now->copy()->subDays(3),
        ]);
        $po8->items()->create(['item_id' => $items['ITM-008']->id, 'quantity' => 4, 'price' => 95000, 'subtotal' => 380000]);
        VendorDeliveryConfirmation::create(['purchase_order_id' => $po8->id, 'vendor_id' => $po8->vendor_id, 'user_id' => $users['vendor2']->id, 'status' => 'dikirim', 'note' => 'Dalam perjalanan.']);

        // 9. PR diterima sebagian
        $pr9 = $createPr([
            'pr_number' => 'PR-20261104-A009',
            'reason' => 'Pengadaan kertas HVS untuk kebutuhan cetak bulanan.',
            'status' => 'diterima_sebagian',
            'submitted_at' => $now->copy()->subDays(8),
            'approved_by' => $users['approver']->id,
            'approved_at' => $now->copy()->subDays(7),
            'approval_note' => 'Disetujui.',
            'created_at' => $now->copy()->subDays(9),
        ], [['item' => $items['ITM-001'], 'quantity' => 30]]);
        $po9 = PurchaseOrder::create([
            'po_number' => 'PO-20261106-A009',
            'purchase_request_id' => $pr9->id,
            'vendor_id' => $vendors['VND-001']->id,
            'created_by' => $users['procurement']->id,
            'delivery_address' => 'Gudang Umum',
            'expected_date' => $now->copy()->subDay()->toDateString(),
            'total_amount' => 1650000,
            'status' => 'diterima_sebagian',
            'confirmed_at' => $now->copy()->subDays(4),
            'created_at' => $now->copy()->subDays(5),
        ]);
        $po9Item = $po9->items()->create(['item_id' => $items['ITM-001']->id, 'quantity' => 30, 'price' => 55000, 'subtotal' => 1650000]);
        $gr9 = GoodsReceipt::create([
            'gr_number' => 'GR-20261108-A003',
            'purchase_order_id' => $po9->id,
            'received_by' => $users['procurement']->id,
            'received_date' => $now->copy()->subDay()->toDateString(),
            'status' => 'sebagian',
            'note' => 'Diterima 20 dari 30 rim.',
        ]);
        $gr9->items()->create(['purchase_order_item_id' => $po9Item->id, 'quantity_received' => 20, 'quantity_rejected' => 0, 'condition' => 'baik', 'matches_po' => true]);

        // Aktivitas & notifikasi awal
        Recorder::log('seed', 'Data contoh SiPBarang dimuat.', null, $users['admin']);
        Recorder::notify($users['approver'], 'Pengajuan menunggu persetujuan', 'PR-20261108-A003 menunggu keputusan Anda.', route('approver.purchase-requests.index'));
        Recorder::notify($users['procurement'], 'PO menunggu konfirmasi vendor', 'PO-20261109-A007 belum dikonfirmasi vendor.', route('procurement.purchase-orders.show', $po7->id));
        Recorder::notify($users['vendor'], 'Purchase Order baru', 'PO-20261109-A007 menunggu konfirmasi Anda.', route('vendor.purchase-orders.show', $po7->id));
    }
}
