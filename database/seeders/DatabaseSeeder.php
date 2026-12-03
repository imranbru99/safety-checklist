<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SafetyChecklistRecord;
use App\Models\SafetyChecklistParty;
use App\Models\SafetyChecklistCash;
use App\Models\SafetyChecklistCrew;
use App\Models\SafetyChecklistSupply;
use App\Models\SafetyChecklistDiary;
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
                'name' => 'Drifthouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000180',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@safety-checklist.test'],
            [
                'name' => 'Hana Pham Drifthouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000001801',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@safety-checklist.test'],
            [
                'name' => 'Kenji Tan Drifthouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000001802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Drifthouse',
            'legal_name' => 'Drifthouse Safety Checklist',
            'tagline' => 'Safety Checklist in Bangkok',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '280 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000180',
            'company_email' => 'hello@safety-checklist.test',
            'whatsapp' => '6600000180',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'DRIF-0180',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist record 1 · Hana Pham Drifthouse · Drifthouse'],
            [
                'checklist_name' => 'Safety Checklist record 1 · Hana Pham Drifthouse · Drifthouse',
                'site_name' => 'Hana Pham Drifthouse',
                'checked_at' => '2026-12-19 08:15:00',
                'machine_code' => 'Bangkok Machine 1',
                'priority_band' => 'low',
                'tax_amount' => 3460.00
            ]
        );
        SafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist record 2 · Kenji Tan Drifthouse · Drifthouse'],
            [
                'checklist_name' => 'Safety Checklist record 2 · Kenji Tan Drifthouse · Drifthouse',
                'site_name' => 'Kenji Tan Drifthouse',
                'checked_at' => '2026-12-20 09:15:00',
                'machine_code' => 'Bangkok Machine 2',
                'priority_band' => 'normal',
                'tax_amount' => 3484.00
            ]
        );
        SafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist record 3 · Mei Pham Drifthouse · Drifthouse'],
            [
                'checklist_name' => 'Safety Checklist record 3 · Mei Pham Drifthouse · Drifthouse',
                'site_name' => 'Mei Pham Drifthouse',
                'checked_at' => '2026-12-21 10:15:00',
                'machine_code' => 'Bangkok Machine 3',
                'priority_band' => 'high',
                'tax_amount' => 3508.00
            ]
        );
        SafetyChecklistRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist record 4 · Sora Tan Drifthouse · Drifthouse'],
            [
                'checklist_name' => 'Safety Checklist record 4 · Sora Tan Drifthouse · Drifthouse',
                'site_name' => 'Sora Tan Drifthouse',
                'checked_at' => '2026-12-22 11:15:00',
                'machine_code' => 'Bangkok Machine 4',
                'priority_band' => 'urgent',
                'tax_amount' => 3532.00
            ]
        );
        SafetyChecklistParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist party 1 · Minh Pham Drifthouse · Drifthouse'],
            [
                'account_name' => 'Safety Checklist party 1 · Minh Pham Drifthouse · Drifthouse',
                'contact_name' => 'Minh Pham Drifthouse',
                'city_name' => 'Minh Pham Drifthouse',
                'account_note' => 'Safety Checklist party 1 · Minh Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3471.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.',
                'external_ref' => 'Bangkok External reference 1',
                'condition_note' => 'Safety Checklist party 1 · Minh Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3471.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.'
            ]
        );
        SafetyChecklistParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist party 2 · Aya Tan Drifthouse · Drifthouse'],
            [
                'account_name' => 'Safety Checklist party 2 · Aya Tan Drifthouse · Drifthouse',
                'contact_name' => 'Aya Tan Drifthouse',
                'city_name' => 'Aya Tan Drifthouse',
                'account_note' => 'Safety Checklist party 2 · Aya Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3495.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.',
                'external_ref' => 'Bangkok External reference 2',
                'condition_note' => 'Safety Checklist party 2 · Aya Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3495.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.'
            ]
        );
        SafetyChecklistParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist party 3 · Wei Pham Drifthouse · Drifthouse'],
            [
                'account_name' => 'Safety Checklist party 3 · Wei Pham Drifthouse · Drifthouse',
                'contact_name' => 'Wei Pham Drifthouse',
                'city_name' => 'Wei Pham Drifthouse',
                'account_note' => 'Safety Checklist party 3 · Wei Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3519.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.',
                'external_ref' => 'Bangkok External reference 3',
                'condition_note' => 'Safety Checklist party 3 · Wei Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3519.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.'
            ]
        );
        SafetyChecklistParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist party 4 · Haruto Tan Drifthouse · Drifthouse'],
            [
                'account_name' => 'Safety Checklist party 4 · Haruto Tan Drifthouse · Drifthouse',
                'contact_name' => 'Haruto Tan Drifthouse',
                'city_name' => 'Haruto Tan Drifthouse',
                'account_note' => 'Safety Checklist party 4 · Haruto Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3543.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.',
                'external_ref' => 'Bangkok External reference 4',
                'condition_note' => 'Safety Checklist party 4 · Haruto Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3543.00 THB. It belongs on the Accounts · Safety Checklist book and is not reused by another application.'
            ]
        );
        SafetyChecklistCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist cash 1 · Linh Pham Drifthouse · Drifthouse'],
            [
                'payer_name' => 'Safety Checklist cash 1 · Linh Pham Drifthouse · Drifthouse',
                'issued_on' => '2026-12-19',
                'net_amount' => 3482.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-19'
            ]
        );
        SafetyChecklistCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist cash 2 · Jiwoo Tan Drifthouse · Drifthouse'],
            [
                'payer_name' => 'Safety Checklist cash 2 · Jiwoo Tan Drifthouse · Drifthouse',
                'issued_on' => '2026-12-20',
                'net_amount' => 3506.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-20'
            ]
        );
        SafetyChecklistCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist cash 3 · An Pham Drifthouse · Drifthouse'],
            [
                'payer_name' => 'Safety Checklist cash 3 · An Pham Drifthouse · Drifthouse',
                'issued_on' => '2026-12-21',
                'net_amount' => 3530.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-21'
            ]
        );
        SafetyChecklistCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist cash 4 · Riku Tan Drifthouse · Drifthouse'],
            [
                'payer_name' => 'Safety Checklist cash 4 · Riku Tan Drifthouse · Drifthouse',
                'issued_on' => '2026-12-22',
                'net_amount' => 3554.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-22'
            ]
        );
        SafetyChecklistCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist crew 1 · Hana Pham Drifthouse · Drifthouse'],
            [
                'role_title' => 'Safety Checklist crew 1 · Hana Pham Drifthouse · Drifthouse',
                'shift_name' => 'open',
                'hired_on' => '2026-12-19',
                'active_crew' => true,
                'skill_name' => 'Hana Pham Drifthouse',
                'language_name' => 'Hana Pham Drifthouse'
            ]
        );
        SafetyChecklistCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist crew 2 · Kenji Tan Drifthouse · Drifthouse'],
            [
                'role_title' => 'Safety Checklist crew 2 · Kenji Tan Drifthouse · Drifthouse',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-20',
                'active_crew' => false,
                'skill_name' => 'Kenji Tan Drifthouse',
                'language_name' => 'Kenji Tan Drifthouse'
            ]
        );
        SafetyChecklistCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist crew 3 · Mei Pham Drifthouse · Drifthouse'],
            [
                'role_title' => 'Safety Checklist crew 3 · Mei Pham Drifthouse · Drifthouse',
                'shift_name' => 'close',
                'hired_on' => '2026-12-21',
                'active_crew' => true,
                'skill_name' => 'Mei Pham Drifthouse',
                'language_name' => 'Mei Pham Drifthouse'
            ]
        );
        SafetyChecklistCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist crew 4 · Sora Tan Drifthouse · Drifthouse'],
            [
                'role_title' => 'Safety Checklist crew 4 · Sora Tan Drifthouse · Drifthouse',
                'shift_name' => 'night',
                'hired_on' => '2026-12-22',
                'active_crew' => false,
                'skill_name' => 'Sora Tan Drifthouse',
                'language_name' => 'Sora Tan Drifthouse'
            ]
        );
        SafetyChecklistSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist supply 1 · Minh Pham Drifthouse · Drifthouse'],
            [
                'item_name' => 'Safety Checklist supply 1 · Minh Pham Drifthouse · Drifthouse',
                'sku_code' => 'Bangkok Supplier SKU 1',
                'next_delivery' => '2026-12-19',
                'min_order' => 2,
                'warehouse_name' => 'Minh Pham Drifthouse',
                'tax_number' => 'Bangkok Tax number 1'
            ]
        );
        SafetyChecklistSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist supply 2 · Aya Tan Drifthouse · Drifthouse'],
            [
                'item_name' => 'Safety Checklist supply 2 · Aya Tan Drifthouse · Drifthouse',
                'sku_code' => 'Bangkok Supplier SKU 2',
                'next_delivery' => '2026-12-20',
                'min_order' => 7,
                'warehouse_name' => 'Aya Tan Drifthouse',
                'tax_number' => 'Bangkok Tax number 2'
            ]
        );
        SafetyChecklistSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist supply 3 · Wei Pham Drifthouse · Drifthouse'],
            [
                'item_name' => 'Safety Checklist supply 3 · Wei Pham Drifthouse · Drifthouse',
                'sku_code' => 'Bangkok Supplier SKU 3',
                'next_delivery' => '2026-12-21',
                'min_order' => 12,
                'warehouse_name' => 'Wei Pham Drifthouse',
                'tax_number' => 'Bangkok Tax number 3'
            ]
        );
        SafetyChecklistSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist supply 4 · Haruto Tan Drifthouse · Drifthouse'],
            [
                'item_name' => 'Safety Checklist supply 4 · Haruto Tan Drifthouse · Drifthouse',
                'sku_code' => 'Bangkok Supplier SKU 4',
                'next_delivery' => '2026-12-22',
                'min_order' => 17,
                'warehouse_name' => 'Haruto Tan Drifthouse',
                'tax_number' => 'Bangkok Tax number 4'
            ]
        );
        SafetyChecklistDiary::query()->updateOrCreate(
            ['witness_name' => 'Safety Checklist diary 1 · Linh Pham Drifthouse · Drifthouse'],
            [
                'witness_name' => 'Safety Checklist diary 1 · Linh Pham Drifthouse · Drifthouse',
                'minutes_spent' => 2,
                'next_step' => 'Bangkok Next step 1',
                'diary_note' => 'Safety Checklist diary 1 · Linh Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3515.00 THB. It belongs on the Diary · Drifthouse book and is not reused by another application.',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 08:15:00'
            ]
        );
        SafetyChecklistDiary::query()->updateOrCreate(
            ['witness_name' => 'Safety Checklist diary 2 · Jiwoo Tan Drifthouse · Drifthouse'],
            [
                'witness_name' => 'Safety Checklist diary 2 · Jiwoo Tan Drifthouse · Drifthouse',
                'minutes_spent' => 7,
                'next_step' => 'Bangkok Next step 2',
                'diary_note' => 'Safety Checklist diary 2 · Jiwoo Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3539.00 THB. It belongs on the Diary · Drifthouse book and is not reused by another application.',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 09:15:00'
            ]
        );
        SafetyChecklistDiary::query()->updateOrCreate(
            ['witness_name' => 'Safety Checklist diary 3 · An Pham Drifthouse · Drifthouse'],
            [
                'witness_name' => 'Safety Checklist diary 3 · An Pham Drifthouse · Drifthouse',
                'minutes_spent' => 12,
                'next_step' => 'Bangkok Next step 3',
                'diary_note' => 'Safety Checklist diary 3 · An Pham Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3563.00 THB. It belongs on the Diary · Drifthouse book and is not reused by another application.',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 10:15:00'
            ]
        );
        SafetyChecklistDiary::query()->updateOrCreate(
            ['witness_name' => 'Safety Checklist diary 4 · Riku Tan Drifthouse · Drifthouse'],
            [
                'witness_name' => 'Safety Checklist diary 4 · Riku Tan Drifthouse · Drifthouse',
                'minutes_spent' => 17,
                'next_step' => 'Bangkok Next step 4',
                'diary_note' => 'Safety Checklist diary 4 · Riku Tan Drifthouse · Drifthouse is a manufacturing row for Drifthouse in Bangkok, Thailand. The amount on this row is 3587.00 THB. It belongs on the Diary · Drifthouse book and is not reused by another application.',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'safety-checklist-open'],
            [
                'title' => 'How Drifthouse opens Safety Checklist',
                'excerpt' => 'Safety Checklist at Drifthouse is how a Bangkok plant opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Drifthouse in Bangkok runs Safety Checklist from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'safety-checklist-monday'],
            [
                'title' => 'Safety Checklist Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Safety Checklist, then Money · Drifthouse, then Diary · Drifthouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
