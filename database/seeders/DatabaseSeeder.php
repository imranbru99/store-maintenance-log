<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StoreMaintenanceLogRecord;
use App\Models\StoreMaintenanceLogParty;
use App\Models\StoreMaintenanceLogCash;
use App\Models\StoreMaintenanceLogCrew;
use App\Models\StoreMaintenanceLogSupply;
use App\Models\StoreMaintenanceLogDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Juniperlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000036',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@store-maintenance-log.test'],
            [
                'name' => 'Hana Suzuki Juniperlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000000361',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@store-maintenance-log.test'],
            [
                'name' => 'Kenji Sato Juniperlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000000362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperlane',
            'legal_name' => 'Juniperlane Store Maintenance Log',
            'tagline' => 'Store Maintenance Log in Busan',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '136 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000036',
            'company_email' => 'hello@store-maintenance-log.test',
            'whatsapp' => '8200000036',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'JUNI-0036',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StoreMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Store Maintenance Log record 1 · Hana Suzuki · Juniperlane'],
            [
                'asset_code' => 'Store Maintenance Log record 1 · Hana Suzuki · Juniperlane',
                'fault_title' => 'Busan Fault 1',
                'reported_on' => '2026-12-10',
                'repair_cost' => 724.00,
                'counter_name' => 'Hana Suzuki',
                'channel_name' => 'Hana Suzuki'
            ]
        );
        StoreMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Store Maintenance Log record 2 · Kenji Sato · Juniperlane'],
            [
                'asset_code' => 'Store Maintenance Log record 2 · Kenji Sato · Juniperlane',
                'fault_title' => 'Busan Fault 2',
                'reported_on' => '2026-12-11',
                'repair_cost' => 748.00,
                'counter_name' => 'Kenji Sato',
                'channel_name' => 'Kenji Sato'
            ]
        );
        StoreMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Store Maintenance Log record 3 · Mei Suzuki · Juniperlane'],
            [
                'asset_code' => 'Store Maintenance Log record 3 · Mei Suzuki · Juniperlane',
                'fault_title' => 'Busan Fault 3',
                'reported_on' => '2026-12-12',
                'repair_cost' => 772.00,
                'counter_name' => 'Mei Suzuki',
                'channel_name' => 'Mei Suzuki'
            ]
        );
        StoreMaintenanceLogRecord::query()->updateOrCreate(
            ['asset_code' => 'Store Maintenance Log record 4 · Sora Sato · Juniperlane'],
            [
                'asset_code' => 'Store Maintenance Log record 4 · Sora Sato · Juniperlane',
                'fault_title' => 'Busan Fault 4',
                'reported_on' => '2026-12-13',
                'repair_cost' => 796.00,
                'counter_name' => 'Sora Sato',
                'channel_name' => 'Sora Sato'
            ]
        );
        StoreMaintenanceLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Maintenance Log party 1 · Minh Suzuki · Juniperlane'],
            [
                'shopper_name' => 'Store Maintenance Log party 1 · Minh Suzuki · Juniperlane',
                'loyalty_code' => 'Busan Loyalty code 1',
                'visit_count' => 38,
                'preferred_aisle' => 'Busan Preferred aisle 1',
                'since_on' => '2026-12-10',
                'condition_note' => 'Store Maintenance Log party 1 · Minh Suzuki · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 735.00 KRW. It belongs on the Accounts · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Maintenance Log party 2 · Aya Sato · Juniperlane'],
            [
                'shopper_name' => 'Store Maintenance Log party 2 · Aya Sato · Juniperlane',
                'loyalty_code' => 'Busan Loyalty code 2',
                'visit_count' => 43,
                'preferred_aisle' => 'Busan Preferred aisle 2',
                'since_on' => '2026-12-11',
                'condition_note' => 'Store Maintenance Log party 2 · Aya Sato · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 759.00 KRW. It belongs on the Accounts · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Maintenance Log party 3 · Wei Suzuki · Juniperlane'],
            [
                'shopper_name' => 'Store Maintenance Log party 3 · Wei Suzuki · Juniperlane',
                'loyalty_code' => 'Busan Loyalty code 3',
                'visit_count' => 48,
                'preferred_aisle' => 'Busan Preferred aisle 3',
                'since_on' => '2026-12-12',
                'condition_note' => 'Store Maintenance Log party 3 · Wei Suzuki · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 783.00 KRW. It belongs on the Accounts · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Maintenance Log party 4 · Haruto Sato · Juniperlane'],
            [
                'shopper_name' => 'Store Maintenance Log party 4 · Haruto Sato · Juniperlane',
                'loyalty_code' => 'Busan Loyalty code 4',
                'visit_count' => 53,
                'preferred_aisle' => 'Busan Preferred aisle 4',
                'since_on' => '2026-12-13',
                'condition_note' => 'Store Maintenance Log party 4 · Haruto Sato · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 807.00 KRW. It belongs on the Accounts · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Store Maintenance Log cash 1 · Linh Suzuki · Juniperlane'],
            [
                'money_title' => 'Store Maintenance Log cash 1 · Linh Suzuki · Juniperlane',
                'payer_name' => 'Linh Suzuki',
                'paid_amount' => 746.00,
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        StoreMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Store Maintenance Log cash 2 · Jiwoo Sato · Juniperlane'],
            [
                'money_title' => 'Store Maintenance Log cash 2 · Jiwoo Sato · Juniperlane',
                'payer_name' => 'Jiwoo Sato',
                'paid_amount' => 770.00,
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        StoreMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Store Maintenance Log cash 3 · An Suzuki · Juniperlane'],
            [
                'money_title' => 'Store Maintenance Log cash 3 · An Suzuki · Juniperlane',
                'payer_name' => 'An Suzuki',
                'paid_amount' => 794.00,
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        StoreMaintenanceLogCash::query()->updateOrCreate(
            ['money_title' => 'Store Maintenance Log cash 4 · Riku Sato · Juniperlane'],
            [
                'money_title' => 'Store Maintenance Log cash 4 · Riku Sato · Juniperlane',
                'payer_name' => 'Riku Sato',
                'paid_amount' => 818.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        StoreMaintenanceLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Maintenance Log crew 1 · Hana Suzuki Juniperlane · Juniperlane'],
            [
                'crew_name' => 'Store Maintenance Log crew 1 · Hana Suzuki Juniperlane · Juniperlane',
                'role_title' => 'Busan Role title 1',
                'review_on' => '2026-12-10',
                'overtime_ok' => true,
                'badge_code' => 'Busan Badge 1',
                'language_name' => 'Hana Suzuki Juniperlane'
            ]
        );
        StoreMaintenanceLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Maintenance Log crew 2 · Kenji Sato Juniperlane · Juniperlane'],
            [
                'crew_name' => 'Store Maintenance Log crew 2 · Kenji Sato Juniperlane · Juniperlane',
                'role_title' => 'Busan Role title 2',
                'review_on' => '2026-12-11',
                'overtime_ok' => false,
                'badge_code' => 'Busan Badge 2',
                'language_name' => 'Kenji Sato Juniperlane'
            ]
        );
        StoreMaintenanceLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Maintenance Log crew 3 · Mei Suzuki Juniperlane · Juniperlane'],
            [
                'crew_name' => 'Store Maintenance Log crew 3 · Mei Suzuki Juniperlane · Juniperlane',
                'role_title' => 'Busan Role title 3',
                'review_on' => '2026-12-12',
                'overtime_ok' => true,
                'badge_code' => 'Busan Badge 3',
                'language_name' => 'Mei Suzuki Juniperlane'
            ]
        );
        StoreMaintenanceLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Maintenance Log crew 4 · Sora Sato Juniperlane · Juniperlane'],
            [
                'crew_name' => 'Store Maintenance Log crew 4 · Sora Sato Juniperlane · Juniperlane',
                'role_title' => 'Busan Role title 4',
                'review_on' => '2026-12-13',
                'overtime_ok' => false,
                'badge_code' => 'Busan Badge 4',
                'language_name' => 'Sora Sato Juniperlane'
            ]
        );
        StoreMaintenanceLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Maintenance Log supply 1 · Minh Suzuki Juniperlane · Juniperlane'],
            [
                'supplier_name' => 'Store Maintenance Log supply 1 · Minh Suzuki Juniperlane · Juniperlane',
                'sku_code' => 'Busan Supplier SKU 1',
                'pack_qty' => 38,
                'next_delivery' => '2026-12-10',
                'min_order' => 38,
                'supply_note' => 'Store Maintenance Log supply 1 · Minh Suzuki Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 768.00 KRW. It belongs on the Suppliers · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Maintenance Log supply 2 · Aya Sato Juniperlane · Juniperlane'],
            [
                'supplier_name' => 'Store Maintenance Log supply 2 · Aya Sato Juniperlane · Juniperlane',
                'sku_code' => 'Busan Supplier SKU 2',
                'pack_qty' => 43,
                'next_delivery' => '2026-12-11',
                'min_order' => 43,
                'supply_note' => 'Store Maintenance Log supply 2 · Aya Sato Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 792.00 KRW. It belongs on the Suppliers · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Maintenance Log supply 3 · Wei Suzuki Juniperlane · Juniperlane'],
            [
                'supplier_name' => 'Store Maintenance Log supply 3 · Wei Suzuki Juniperlane · Juniperlane',
                'sku_code' => 'Busan Supplier SKU 3',
                'pack_qty' => 48,
                'next_delivery' => '2026-12-12',
                'min_order' => 48,
                'supply_note' => 'Store Maintenance Log supply 3 · Wei Suzuki Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 816.00 KRW. It belongs on the Suppliers · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Maintenance Log supply 4 · Haruto Sato Juniperlane · Juniperlane'],
            [
                'supplier_name' => 'Store Maintenance Log supply 4 · Haruto Sato Juniperlane · Juniperlane',
                'sku_code' => 'Busan Supplier SKU 4',
                'pack_qty' => 53,
                'next_delivery' => '2026-12-13',
                'min_order' => 53,
                'supply_note' => 'Store Maintenance Log supply 4 · Haruto Sato Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 840.00 KRW. It belongs on the Suppliers · Store Maintenance Log book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Maintenance Log diary 1 · Linh Suzuki Juniperlane · Juniperlane'],
            [
                'entry_title' => 'Store Maintenance Log diary 1 · Linh Suzuki Juniperlane · Juniperlane',
                'happened_at' => '2026-12-10 08:15:00',
                'location_name' => 'Linh Suzuki Juniperlane',
                'follow_up_on' => '2026-12-10',
                'witness_name' => 'Linh Suzuki Juniperlane',
                'diary_note' => 'Store Maintenance Log diary 1 · Linh Suzuki Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 779.00 KRW. It belongs on the Diary · Juniperlane book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Maintenance Log diary 2 · Jiwoo Sato Juniperlane · Juniperlane'],
            [
                'entry_title' => 'Store Maintenance Log diary 2 · Jiwoo Sato Juniperlane · Juniperlane',
                'happened_at' => '2026-12-11 09:15:00',
                'location_name' => 'Jiwoo Sato Juniperlane',
                'follow_up_on' => '2026-12-11',
                'witness_name' => 'Jiwoo Sato Juniperlane',
                'diary_note' => 'Store Maintenance Log diary 2 · Jiwoo Sato Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 803.00 KRW. It belongs on the Diary · Juniperlane book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Maintenance Log diary 3 · An Suzuki Juniperlane · Juniperlane'],
            [
                'entry_title' => 'Store Maintenance Log diary 3 · An Suzuki Juniperlane · Juniperlane',
                'happened_at' => '2026-12-12 10:15:00',
                'location_name' => 'An Suzuki Juniperlane',
                'follow_up_on' => '2026-12-12',
                'witness_name' => 'An Suzuki Juniperlane',
                'diary_note' => 'Store Maintenance Log diary 3 · An Suzuki Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 827.00 KRW. It belongs on the Diary · Juniperlane book and is not reused by another application.'
            ]
        );
        StoreMaintenanceLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Maintenance Log diary 4 · Riku Sato Juniperlane · Juniperlane'],
            [
                'entry_title' => 'Store Maintenance Log diary 4 · Riku Sato Juniperlane · Juniperlane',
                'happened_at' => '2026-12-13 11:15:00',
                'location_name' => 'Riku Sato Juniperlane',
                'follow_up_on' => '2026-12-13',
                'witness_name' => 'Riku Sato Juniperlane',
                'diary_note' => 'Store Maintenance Log diary 4 · Riku Sato Juniperlane · Juniperlane is a retail row for Juniperlane in Busan, South Korea. The amount on this row is 851.00 KRW. It belongs on the Diary · Juniperlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'store-maintenance-log-open'],
            [
                'title' => 'How Juniperlane opens Store Maintenance Log',
                'excerpt' => 'Store Maintenance Log at Juniperlane is how a Busan shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Juniperlane in Busan runs Store Maintenance Log from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'store-maintenance-log-monday'],
            [
                'title' => 'Store Maintenance Log Monday checklist',
                'category' => 'retail',
                'body' => 'Open Store Maintenance Log, then Money · Juniperlane, then Diary · Juniperlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
