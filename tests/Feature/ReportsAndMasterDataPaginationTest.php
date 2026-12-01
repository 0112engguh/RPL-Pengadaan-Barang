<?php

namespace Tests\Feature;

use App\Models\ItemCategory;
use App\Models\PurchaseRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReportsAndMasterDataPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reports_page_returns_paginated_purchase_requests(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        foreach (range(1, 16) as $i) {
            PurchaseRequest::create([
                'pr_number' => 'PR-TEST-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'requested_by' => $admin->id,
                'reason' => 'Kebutuhan uji pagination',
                'needed_date' => now()->addDays($i)->toDateString(),
                'estimated_total' => 1000 * $i,
                'status' => 'draft',
            ]);
        }

        $this->actingAs($admin)->get('/admin/reports')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports/Index')
                ->has('purchaseRequests.data', 15)
                ->where('purchaseRequests.last_page', 2)
                ->where('purchaseRequests.per_page', 15)
                ->missing('purchaseOrders')
                ->missing('goodsReceipts')
            );
    }

    public function test_master_data_page_paginates_categories_and_respects_tab_query(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        foreach (range(1, 16) as $i) {
            ItemCategory::create([
                'code' => 'KAT-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'name' => 'Kategori '.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);
        }

        $this->actingAs($admin)->get('/admin/master-data')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/MasterData/Index')
                ->where('tab', 'categories')
                ->has('categories.data', 15)
                ->where('categories.last_page', 2)
                ->where('categories.per_page', 15)
            );

        $this->actingAs($admin)->get('/admin/master-data?tab=units')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/MasterData/Index')
                ->where('tab', 'units')
                ->has('units.data')
            );
    }
}
