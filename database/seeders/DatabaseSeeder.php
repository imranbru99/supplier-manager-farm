<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerFarmRecord;
use App\Models\SupplierManagerFarmParty;
use App\Models\SupplierManagerFarmCash;
use App\Models\SupplierManagerFarmCrew;
use App\Models\SupplierManagerFarmSupply;
use App\Models\SupplierManagerFarmDiary;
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
                'name' => 'Copperpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000507',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-farm.test'],
            [
                'name' => 'Amina Sultana Copperpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000005071',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-farm.test'],
            [
                'name' => 'Yusuf Hossain Copperpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000005072',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperpost',
            'legal_name' => 'Copperpost Supplier Manager Farm',
            'tagline' => 'Supplier Manager Farm in Dhaka',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '607 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000507',
            'company_email' => 'hello@supplier-manager-farm.test',
            'whatsapp' => '88000000507',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'COPP-0507',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Supplier Manager Farm record 1 · Amina Sultana Copperpost · Copperpost'],
            [
                'field_code' => 'Supplier Manager Farm record 1 · Amina Sultana Copperpost · Copperpost',
                'crop_name' => 'Amina Sultana Copperpost',
                'irrigated' => true,
                'location_name' => 'Amina Sultana Copperpost',
                'quantity_count' => 59,
                'handler_name' => 'Amina Sultana Copperpost'
            ]
        );
        SupplierManagerFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Supplier Manager Farm record 2 · Yusuf Hossain Copperpost · Copperpost'],
            [
                'field_code' => 'Supplier Manager Farm record 2 · Yusuf Hossain Copperpost · Copperpost',
                'crop_name' => 'Yusuf Hossain Copperpost',
                'irrigated' => false,
                'location_name' => 'Yusuf Hossain Copperpost',
                'quantity_count' => 64,
                'handler_name' => 'Yusuf Hossain Copperpost'
            ]
        );
        SupplierManagerFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Supplier Manager Farm record 3 · Noor Sultana Copperpost · Copperpost'],
            [
                'field_code' => 'Supplier Manager Farm record 3 · Noor Sultana Copperpost · Copperpost',
                'crop_name' => 'Noor Sultana Copperpost',
                'irrigated' => true,
                'location_name' => 'Noor Sultana Copperpost',
                'quantity_count' => 69,
                'handler_name' => 'Noor Sultana Copperpost'
            ]
        );
        SupplierManagerFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Supplier Manager Farm record 4 · Farid Hossain Copperpost · Copperpost'],
            [
                'field_code' => 'Supplier Manager Farm record 4 · Farid Hossain Copperpost · Copperpost',
                'crop_name' => 'Farid Hossain Copperpost',
                'irrigated' => false,
                'location_name' => 'Farid Hossain Copperpost',
                'quantity_count' => 74,
                'handler_name' => 'Farid Hossain Copperpost'
            ]
        );
        SupplierManagerFarmParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Farm party 1 · Hana Sultana Copperpost · Copperpost'],
            [
                'account_name' => 'Supplier Manager Farm party 1 · Hana Sultana Copperpost · Copperpost',
                'contact_name' => 'Hana Sultana Copperpost',
                'credit_ok' => true,
                'quantity_count' => 59,
                'approved_flag' => true,
                'source_name' => 'Hana Sultana Copperpost'
            ]
        );
        SupplierManagerFarmParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Farm party 2 · Imran Hossain Copperpost · Copperpost'],
            [
                'account_name' => 'Supplier Manager Farm party 2 · Imran Hossain Copperpost · Copperpost',
                'contact_name' => 'Imran Hossain Copperpost',
                'credit_ok' => false,
                'quantity_count' => 64,
                'approved_flag' => false,
                'source_name' => 'Imran Hossain Copperpost'
            ]
        );
        SupplierManagerFarmParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Farm party 3 · Sadia Sultana Copperpost · Copperpost'],
            [
                'account_name' => 'Supplier Manager Farm party 3 · Sadia Sultana Copperpost · Copperpost',
                'contact_name' => 'Sadia Sultana Copperpost',
                'credit_ok' => true,
                'quantity_count' => 69,
                'approved_flag' => true,
                'source_name' => 'Sadia Sultana Copperpost'
            ]
        );
        SupplierManagerFarmParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Farm party 4 · Rahim Hossain Copperpost · Copperpost'],
            [
                'account_name' => 'Supplier Manager Farm party 4 · Rahim Hossain Copperpost · Copperpost',
                'contact_name' => 'Rahim Hossain Copperpost',
                'credit_ok' => false,
                'quantity_count' => 74,
                'approved_flag' => false,
                'source_name' => 'Rahim Hossain Copperpost'
            ]
        );
        SupplierManagerFarmCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Farm cash 1 · Lamia Sultana Copperpost · Copperpost'],
            [
                'money_title' => 'Supplier Manager Farm cash 1 · Lamia Sultana Copperpost · Copperpost',
                'payer_name' => 'Lamia Sultana Copperpost',
                'paid_amount' => 95.00,
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'late_fee' => 95.00
            ]
        );
        SupplierManagerFarmCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Farm cash 2 · Kabir Hossain Copperpost · Copperpost'],
            [
                'money_title' => 'Supplier Manager Farm cash 2 · Kabir Hossain Copperpost · Copperpost',
                'payer_name' => 'Kabir Hossain Copperpost',
                'paid_amount' => 119.00,
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'late_fee' => 119.00
            ]
        );
        SupplierManagerFarmCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Farm cash 3 · Nusrat Sultana Copperpost · Copperpost'],
            [
                'money_title' => 'Supplier Manager Farm cash 3 · Nusrat Sultana Copperpost · Copperpost',
                'payer_name' => 'Nusrat Sultana Copperpost',
                'paid_amount' => 143.00,
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'late_fee' => 143.00
            ]
        );
        SupplierManagerFarmCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Farm cash 4 · Tariq Hossain Copperpost · Copperpost'],
            [
                'money_title' => 'Supplier Manager Farm cash 4 · Tariq Hossain Copperpost · Copperpost',
                'payer_name' => 'Tariq Hossain Copperpost',
                'paid_amount' => 167.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'late_fee' => 167.00
            ]
        );
        SupplierManagerFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Farm crew 1 · Amina Sultana Copperpost · Copperpost'],
            [
                'crew_name' => 'Supplier Manager Farm crew 1 · Amina Sultana Copperpost · Copperpost',
                'role_title' => 'Dhaka Role title 1',
                'review_on' => '2026-12-22',
                'overtime_ok' => true,
                'badge_code' => 'Dhaka Badge 1',
                'emergency_name' => 'Amina Sultana Copperpost'
            ]
        );
        SupplierManagerFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Farm crew 2 · Yusuf Hossain Copperpost · Copperpost'],
            [
                'crew_name' => 'Supplier Manager Farm crew 2 · Yusuf Hossain Copperpost · Copperpost',
                'role_title' => 'Dhaka Role title 2',
                'review_on' => '2026-12-23',
                'overtime_ok' => false,
                'badge_code' => 'Dhaka Badge 2',
                'emergency_name' => 'Yusuf Hossain Copperpost'
            ]
        );
        SupplierManagerFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Farm crew 3 · Noor Sultana Copperpost · Copperpost'],
            [
                'crew_name' => 'Supplier Manager Farm crew 3 · Noor Sultana Copperpost · Copperpost',
                'role_title' => 'Dhaka Role title 3',
                'review_on' => '2026-12-24',
                'overtime_ok' => true,
                'badge_code' => 'Dhaka Badge 3',
                'emergency_name' => 'Noor Sultana Copperpost'
            ]
        );
        SupplierManagerFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Farm crew 4 · Farid Hossain Copperpost · Copperpost'],
            [
                'crew_name' => 'Supplier Manager Farm crew 4 · Farid Hossain Copperpost · Copperpost',
                'role_title' => 'Dhaka Role title 4',
                'review_on' => '2026-12-25',
                'overtime_ok' => false,
                'badge_code' => 'Dhaka Badge 4',
                'emergency_name' => 'Farid Hossain Copperpost'
            ]
        );
        SupplierManagerFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Farm supply 1 · Hana Sultana Copperpost · Copperpost'],
            [
                'supplier_name' => 'Supplier Manager Farm supply 1 · Hana Sultana Copperpost · Copperpost',
                'sku_code' => 'Dhaka Supplier SKU 1',
                'pack_qty' => 59,
                'next_delivery' => '2026-12-22',
                'min_order' => 59,
                'warehouse_name' => 'Hana Sultana Copperpost'
            ]
        );
        SupplierManagerFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Farm supply 2 · Imran Hossain Copperpost · Copperpost'],
            [
                'supplier_name' => 'Supplier Manager Farm supply 2 · Imran Hossain Copperpost · Copperpost',
                'sku_code' => 'Dhaka Supplier SKU 2',
                'pack_qty' => 64,
                'next_delivery' => '2026-12-23',
                'min_order' => 64,
                'warehouse_name' => 'Imran Hossain Copperpost'
            ]
        );
        SupplierManagerFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Farm supply 3 · Sadia Sultana Copperpost · Copperpost'],
            [
                'supplier_name' => 'Supplier Manager Farm supply 3 · Sadia Sultana Copperpost · Copperpost',
                'sku_code' => 'Dhaka Supplier SKU 3',
                'pack_qty' => 69,
                'next_delivery' => '2026-12-24',
                'min_order' => 69,
                'warehouse_name' => 'Sadia Sultana Copperpost'
            ]
        );
        SupplierManagerFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Farm supply 4 · Rahim Hossain Copperpost · Copperpost'],
            [
                'supplier_name' => 'Supplier Manager Farm supply 4 · Rahim Hossain Copperpost · Copperpost',
                'sku_code' => 'Dhaka Supplier SKU 4',
                'pack_qty' => 74,
                'next_delivery' => '2026-12-25',
                'min_order' => 74,
                'warehouse_name' => 'Rahim Hossain Copperpost'
            ]
        );
        SupplierManagerFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Farm diary 1 · Lamia Sultana Copperpost · Copperpost'],
            [
                'entry_title' => 'Supplier Manager Farm diary 1 · Lamia Sultana Copperpost · Copperpost',
                'happened_at' => '2026-12-22 08:15:00',
                'location_name' => 'Lamia Sultana Copperpost',
                'follow_up_on' => '2026-12-22',
                'witness_name' => 'Lamia Sultana Copperpost',
                'next_step' => 'Dhaka Next step 1'
            ]
        );
        SupplierManagerFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Farm diary 2 · Kabir Hossain Copperpost · Copperpost'],
            [
                'entry_title' => 'Supplier Manager Farm diary 2 · Kabir Hossain Copperpost · Copperpost',
                'happened_at' => '2026-12-23 09:15:00',
                'location_name' => 'Kabir Hossain Copperpost',
                'follow_up_on' => '2026-12-23',
                'witness_name' => 'Kabir Hossain Copperpost',
                'next_step' => 'Dhaka Next step 2'
            ]
        );
        SupplierManagerFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Farm diary 3 · Nusrat Sultana Copperpost · Copperpost'],
            [
                'entry_title' => 'Supplier Manager Farm diary 3 · Nusrat Sultana Copperpost · Copperpost',
                'happened_at' => '2026-12-24 10:15:00',
                'location_name' => 'Nusrat Sultana Copperpost',
                'follow_up_on' => '2026-12-24',
                'witness_name' => 'Nusrat Sultana Copperpost',
                'next_step' => 'Dhaka Next step 3'
            ]
        );
        SupplierManagerFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Farm diary 4 · Tariq Hossain Copperpost · Copperpost'],
            [
                'entry_title' => 'Supplier Manager Farm diary 4 · Tariq Hossain Copperpost · Copperpost',
                'happened_at' => '2026-12-25 11:15:00',
                'location_name' => 'Tariq Hossain Copperpost',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Tariq Hossain Copperpost',
                'next_step' => 'Dhaka Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-farm-open'],
            [
                'title' => 'How Copperpost opens Supplier Manager Farm',
                'excerpt' => 'Copperpost keeps Supplier Manager Farm on one screen so a agriculture team in Dhaka can see jobs, stock, and cash together.',
                'body' => 'Copperpost in Dhaka runs Supplier Manager Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-farm-monday'],
            [
                'title' => 'Supplier Manager Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Supplier Manager Farm, then Money · Copperpost, then Diary · Copperpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
