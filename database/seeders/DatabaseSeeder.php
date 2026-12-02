<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MenuManagerRecord;
use App\Models\MenuManagerParty;
use App\Models\MenuManagerCash;
use App\Models\MenuManagerCrew;
use App\Models\MenuManagerSupply;
use App\Models\MenuManagerDiary;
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
                'name' => 'Fableworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000082',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@menu-manager.test'],
            [
                'name' => 'Hana Nguyen Fableworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000000821',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@menu-manager.test'],
            [
                'name' => 'Kenji Tran Fableworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000000822',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fableworks',
            'legal_name' => 'Fableworks Menu Manager',
            'tagline' => 'Menu Manager in Busan',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '182 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000082',
            'company_email' => 'hello@menu-manager.test',
            'whatsapp' => '8200000082',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'FABL-0082',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Manager record 1 · Hana Nguyen Fableworks · Fableworks'],
            [
                'dish_name' => 'Menu Manager record 1 · Hana Nguyen Fableworks · Fableworks',
                'course_name' => 'starter',
                'menu_price' => 1598.00,
                'prep_minutes' => 84,
                'table_code' => 'Busan Table 1',
                'balance_due' => 1598.00
            ]
        );
        MenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Manager record 2 · Kenji Tran Fableworks · Fableworks'],
            [
                'dish_name' => 'Menu Manager record 2 · Kenji Tran Fableworks · Fableworks',
                'course_name' => 'main',
                'menu_price' => 1622.00,
                'prep_minutes' => 89,
                'table_code' => 'Busan Table 2',
                'balance_due' => 1622.00
            ]
        );
        MenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Manager record 3 · Mei Nguyen Fableworks · Fableworks'],
            [
                'dish_name' => 'Menu Manager record 3 · Mei Nguyen Fableworks · Fableworks',
                'course_name' => 'side',
                'menu_price' => 1646.00,
                'prep_minutes' => 4,
                'table_code' => 'Busan Table 3',
                'balance_due' => 1646.00
            ]
        );
        MenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Menu Manager record 4 · Sora Tran Fableworks · Fableworks'],
            [
                'dish_name' => 'Menu Manager record 4 · Sora Tran Fableworks · Fableworks',
                'course_name' => 'dessert',
                'menu_price' => 1670.00,
                'prep_minutes' => 9,
                'table_code' => 'Busan Table 4',
                'balance_due' => 1670.00
            ]
        );
        MenuManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Manager party 1 · Minh Nguyen Fableworks · Fableworks'],
            [
                'guest_name' => 'Menu Manager party 1 · Minh Nguyen Fableworks · Fableworks',
                'favourite_dish' => 'Busan Favourite dish 1',
                'cover_count' => 84,
                'house_account' => true,
                'city_name' => 'Minh Nguyen Fableworks',
                'opened_on' => '2026-12-02'
            ]
        );
        MenuManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Manager party 2 · Aya Tran Fableworks · Fableworks'],
            [
                'guest_name' => 'Menu Manager party 2 · Aya Tran Fableworks · Fableworks',
                'favourite_dish' => 'Busan Favourite dish 2',
                'cover_count' => 89,
                'house_account' => false,
                'city_name' => 'Aya Tran Fableworks',
                'opened_on' => '2026-12-03'
            ]
        );
        MenuManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Manager party 3 · Wei Nguyen Fableworks · Fableworks'],
            [
                'guest_name' => 'Menu Manager party 3 · Wei Nguyen Fableworks · Fableworks',
                'favourite_dish' => 'Busan Favourite dish 3',
                'cover_count' => 4,
                'house_account' => true,
                'city_name' => 'Wei Nguyen Fableworks',
                'opened_on' => '2026-12-04'
            ]
        );
        MenuManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Menu Manager party 4 · Haruto Tran Fableworks · Fableworks'],
            [
                'guest_name' => 'Menu Manager party 4 · Haruto Tran Fableworks · Fableworks',
                'favourite_dish' => 'Busan Favourite dish 4',
                'cover_count' => 9,
                'house_account' => false,
                'city_name' => 'Haruto Tran Fableworks',
                'opened_on' => '2026-12-05'
            ]
        );
        MenuManagerCash::query()->updateOrCreate(
            ['money_title' => 'Menu Manager cash 1 · Linh Nguyen Fableworks · Fableworks'],
            [
                'money_title' => 'Menu Manager cash 1 · Linh Nguyen Fableworks · Fableworks',
                'issued_on' => '2026-12-02',
                'method_name' => 'cash',
                'receipt_sent' => true,
                'late_fee' => 1620.00,
                'approved_flag' => true
            ]
        );
        MenuManagerCash::query()->updateOrCreate(
            ['money_title' => 'Menu Manager cash 2 · Jiwoo Tran Fableworks · Fableworks'],
            [
                'money_title' => 'Menu Manager cash 2 · Jiwoo Tran Fableworks · Fableworks',
                'issued_on' => '2026-12-03',
                'method_name' => 'card',
                'receipt_sent' => false,
                'late_fee' => 1644.00,
                'approved_flag' => false
            ]
        );
        MenuManagerCash::query()->updateOrCreate(
            ['money_title' => 'Menu Manager cash 3 · An Nguyen Fableworks · Fableworks'],
            [
                'money_title' => 'Menu Manager cash 3 · An Nguyen Fableworks · Fableworks',
                'issued_on' => '2026-12-04',
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'late_fee' => 1668.00,
                'approved_flag' => true
            ]
        );
        MenuManagerCash::query()->updateOrCreate(
            ['money_title' => 'Menu Manager cash 4 · Riku Tran Fableworks · Fableworks'],
            [
                'money_title' => 'Menu Manager cash 4 · Riku Tran Fableworks · Fableworks',
                'issued_on' => '2026-12-05',
                'method_name' => 'credit',
                'receipt_sent' => false,
                'late_fee' => 1692.00,
                'approved_flag' => false
            ]
        );
        MenuManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Manager crew 1 · Hana Nguyen Fableworks · Fableworks'],
            [
                'crew_name' => 'Menu Manager crew 1 · Hana Nguyen Fableworks · Fableworks',
                'hourly_rate' => 1631.00,
                'phone_no' => 'Busan Phone 1',
                'hours_week' => 84,
                'station_name' => 'Hana Nguyen Fableworks',
                'review_on' => '2026-12-02'
            ]
        );
        MenuManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Manager crew 2 · Kenji Tran Fableworks · Fableworks'],
            [
                'crew_name' => 'Menu Manager crew 2 · Kenji Tran Fableworks · Fableworks',
                'hourly_rate' => 1655.00,
                'phone_no' => 'Busan Phone 2',
                'hours_week' => 89,
                'station_name' => 'Kenji Tran Fableworks',
                'review_on' => '2026-12-03'
            ]
        );
        MenuManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Manager crew 3 · Mei Nguyen Fableworks · Fableworks'],
            [
                'crew_name' => 'Menu Manager crew 3 · Mei Nguyen Fableworks · Fableworks',
                'hourly_rate' => 1679.00,
                'phone_no' => 'Busan Phone 3',
                'hours_week' => 4,
                'station_name' => 'Mei Nguyen Fableworks',
                'review_on' => '2026-12-04'
            ]
        );
        MenuManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Menu Manager crew 4 · Sora Tran Fableworks · Fableworks'],
            [
                'crew_name' => 'Menu Manager crew 4 · Sora Tran Fableworks · Fableworks',
                'hourly_rate' => 1703.00,
                'phone_no' => 'Busan Phone 4',
                'hours_week' => 9,
                'station_name' => 'Sora Tran Fableworks',
                'review_on' => '2026-12-05'
            ]
        );
        MenuManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Manager supply 1 · Minh Nguyen Fableworks · Fableworks'],
            [
                'supplier_name' => 'Menu Manager supply 1 · Minh Nguyen Fableworks · Fableworks',
                'pack_qty' => 84,
                'lead_days' => 84,
                'next_delivery' => '2026-12-02',
                'min_order' => 84,
                'currency_code' => 'Busan Currency 1'
            ]
        );
        MenuManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Manager supply 2 · Aya Tran Fableworks · Fableworks'],
            [
                'supplier_name' => 'Menu Manager supply 2 · Aya Tran Fableworks · Fableworks',
                'pack_qty' => 89,
                'lead_days' => 89,
                'next_delivery' => '2026-12-03',
                'min_order' => 89,
                'currency_code' => 'Busan Currency 2'
            ]
        );
        MenuManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Manager supply 3 · Wei Nguyen Fableworks · Fableworks'],
            [
                'supplier_name' => 'Menu Manager supply 3 · Wei Nguyen Fableworks · Fableworks',
                'pack_qty' => 4,
                'lead_days' => 4,
                'next_delivery' => '2026-12-04',
                'min_order' => 4,
                'currency_code' => 'Busan Currency 3'
            ]
        );
        MenuManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Menu Manager supply 4 · Haruto Tran Fableworks · Fableworks'],
            [
                'supplier_name' => 'Menu Manager supply 4 · Haruto Tran Fableworks · Fableworks',
                'pack_qty' => 9,
                'lead_days' => 9,
                'next_delivery' => '2026-12-05',
                'min_order' => 9,
                'currency_code' => 'Busan Currency 4'
            ]
        );
        MenuManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Manager diary 1 · Linh Nguyen Fableworks · Fableworks'],
            [
                'entry_title' => 'Menu Manager diary 1 · Linh Nguyen Fableworks · Fableworks',
                'owner_name' => 'Linh Nguyen Fableworks',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Linh Nguyen Fableworks',
                'public_flag' => true
            ]
        );
        MenuManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Manager diary 2 · Jiwoo Tran Fableworks · Fableworks'],
            [
                'entry_title' => 'Menu Manager diary 2 · Jiwoo Tran Fableworks · Fableworks',
                'owner_name' => 'Jiwoo Tran Fableworks',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Tran Fableworks',
                'public_flag' => false
            ]
        );
        MenuManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Manager diary 3 · An Nguyen Fableworks · Fableworks'],
            [
                'entry_title' => 'Menu Manager diary 3 · An Nguyen Fableworks · Fableworks',
                'owner_name' => 'An Nguyen Fableworks',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'An Nguyen Fableworks',
                'public_flag' => true
            ]
        );
        MenuManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Menu Manager diary 4 · Riku Tran Fableworks · Fableworks'],
            [
                'entry_title' => 'Menu Manager diary 4 · Riku Tran Fableworks · Fableworks',
                'owner_name' => 'Riku Tran Fableworks',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Riku Tran Fableworks',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'menu-manager-open'],
            [
                'title' => 'How Fableworks opens Menu Manager',
                'excerpt' => 'In Busan, Fableworks runs Menu Manager as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Fableworks in Busan runs Menu Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'menu-manager-monday'],
            [
                'title' => 'Menu Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Menu Manager, then Money · Fableworks, then Diary · Fableworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
