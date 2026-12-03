<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiSalonManagerRecord;
use App\Models\MultiSalonManagerParty;
use App\Models\MultiSalonManagerCash;
use App\Models\MultiSalonManagerCrew;
use App\Models\MultiSalonManagerSupply;
use App\Models\MultiSalonManagerDiary;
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
                'name' => 'Quarryfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000693',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-salon-manager.test'],
            [
                'name' => 'Amina Chowdhury Quarryfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000006931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-salon-manager.test'],
            [
                'name' => 'Yusuf Ahmed Quarryfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000006932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarryfield',
            'legal_name' => 'Quarryfield Multi Salon Manager',
            'tagline' => 'Multi Salon Manager in Karachi',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '793 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000693',
            'company_email' => 'hello@multi-salon-manager.test',
            'whatsapp' => '9200000693',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'QUAR-0693',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiSalonManagerRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Salon Manager record 1 · Amina Chowdhury Quarryfield · Quarryfield'],
            [
                'service_name' => 'Multi Salon Manager record 1 · Amina Chowdhury Quarryfield · Quarryfield',
                'stylist_name' => 'Amina Chowdhury Quarryfield',
                'retail_added' => true,
                'owner_name' => 'Amina Chowdhury Quarryfield',
                'due_on' => '2026-12-19',
                'external_ref' => 'Karachi External reference 1'
            ]
        );
        MultiSalonManagerRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Salon Manager record 2 · Yusuf Ahmed Quarryfield · Quarryfield'],
            [
                'service_name' => 'Multi Salon Manager record 2 · Yusuf Ahmed Quarryfield · Quarryfield',
                'stylist_name' => 'Yusuf Ahmed Quarryfield',
                'retail_added' => false,
                'owner_name' => 'Yusuf Ahmed Quarryfield',
                'due_on' => '2026-12-20',
                'external_ref' => 'Karachi External reference 2'
            ]
        );
        MultiSalonManagerRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Salon Manager record 3 · Noor Chowdhury Quarryfield · Quarryfield'],
            [
                'service_name' => 'Multi Salon Manager record 3 · Noor Chowdhury Quarryfield · Quarryfield',
                'stylist_name' => 'Noor Chowdhury Quarryfield',
                'retail_added' => true,
                'owner_name' => 'Noor Chowdhury Quarryfield',
                'due_on' => '2026-12-21',
                'external_ref' => 'Karachi External reference 3'
            ]
        );
        MultiSalonManagerRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Salon Manager record 4 · Farid Ahmed Quarryfield · Quarryfield'],
            [
                'service_name' => 'Multi Salon Manager record 4 · Farid Ahmed Quarryfield · Quarryfield',
                'stylist_name' => 'Farid Ahmed Quarryfield',
                'retail_added' => false,
                'owner_name' => 'Farid Ahmed Quarryfield',
                'due_on' => '2026-12-22',
                'external_ref' => 'Karachi External reference 4'
            ]
        );
        MultiSalonManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Salon Manager party 1 · Hana Chowdhury Quarryfield · Quarryfield'],
            [
                'account_name' => 'Multi Salon Manager party 1 · Hana Chowdhury Quarryfield · Quarryfield',
                'contact_name' => 'Hana Chowdhury Quarryfield',
                'opened_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'priority_band' => 'low',
                'window_start' => '2026-12-19 08:15:00'
            ]
        );
        MultiSalonManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Salon Manager party 2 · Imran Ahmed Quarryfield · Quarryfield'],
            [
                'account_name' => 'Multi Salon Manager party 2 · Imran Ahmed Quarryfield · Quarryfield',
                'contact_name' => 'Imran Ahmed Quarryfield',
                'opened_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'priority_band' => 'normal',
                'window_start' => '2026-12-20 09:15:00'
            ]
        );
        MultiSalonManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Salon Manager party 3 · Sadia Chowdhury Quarryfield · Quarryfield'],
            [
                'account_name' => 'Multi Salon Manager party 3 · Sadia Chowdhury Quarryfield · Quarryfield',
                'contact_name' => 'Sadia Chowdhury Quarryfield',
                'opened_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'priority_band' => 'high',
                'window_start' => '2026-12-21 10:15:00'
            ]
        );
        MultiSalonManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Salon Manager party 4 · Rahim Ahmed Quarryfield · Quarryfield'],
            [
                'account_name' => 'Multi Salon Manager party 4 · Rahim Ahmed Quarryfield · Quarryfield',
                'contact_name' => 'Rahim Ahmed Quarryfield',
                'opened_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'priority_band' => 'urgent',
                'window_start' => '2026-12-22 11:15:00'
            ]
        );
        MultiSalonManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Salon Manager cash 1 · Lamia Chowdhury Quarryfield · Quarryfield'],
            [
                'payer_name' => 'Multi Salon Manager cash 1 · Lamia Chowdhury Quarryfield · Quarryfield',
                'due_on' => '2026-12-19',
                'paid_amount' => 3629.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-19',
                'late_fee' => 3629.00
            ]
        );
        MultiSalonManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Salon Manager cash 2 · Kabir Ahmed Quarryfield · Quarryfield'],
            [
                'payer_name' => 'Multi Salon Manager cash 2 · Kabir Ahmed Quarryfield · Quarryfield',
                'due_on' => '2026-12-20',
                'paid_amount' => 3653.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-20',
                'late_fee' => 3653.00
            ]
        );
        MultiSalonManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Salon Manager cash 3 · Nusrat Chowdhury Quarryfield · Quarryfield'],
            [
                'payer_name' => 'Multi Salon Manager cash 3 · Nusrat Chowdhury Quarryfield · Quarryfield',
                'due_on' => '2026-12-21',
                'paid_amount' => 3677.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-21',
                'late_fee' => 3677.00
            ]
        );
        MultiSalonManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Salon Manager cash 4 · Tariq Ahmed Quarryfield · Quarryfield'],
            [
                'payer_name' => 'Multi Salon Manager cash 4 · Tariq Ahmed Quarryfield · Quarryfield',
                'due_on' => '2026-12-22',
                'paid_amount' => 3701.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-22',
                'late_fee' => 3701.00
            ]
        );
        MultiSalonManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Salon Manager crew 1 · Amina Chowdhury Quarryfield · Quarryfield'],
            [
                'role_title' => 'Multi Salon Manager crew 1 · Amina Chowdhury Quarryfield · Quarryfield',
                'hourly_rate' => 3640.00,
                'station_name' => 'Amina Chowdhury Quarryfield',
                'skill_name' => 'Amina Chowdhury Quarryfield',
                'overtime_ok' => true,
                'crew_note' => 'Multi Salon Manager crew 1 · Amina Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3640.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        MultiSalonManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Salon Manager crew 2 · Yusuf Ahmed Quarryfield · Quarryfield'],
            [
                'role_title' => 'Multi Salon Manager crew 2 · Yusuf Ahmed Quarryfield · Quarryfield',
                'hourly_rate' => 3664.00,
                'station_name' => 'Yusuf Ahmed Quarryfield',
                'skill_name' => 'Yusuf Ahmed Quarryfield',
                'overtime_ok' => false,
                'crew_note' => 'Multi Salon Manager crew 2 · Yusuf Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3664.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        MultiSalonManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Salon Manager crew 3 · Noor Chowdhury Quarryfield · Quarryfield'],
            [
                'role_title' => 'Multi Salon Manager crew 3 · Noor Chowdhury Quarryfield · Quarryfield',
                'hourly_rate' => 3688.00,
                'station_name' => 'Noor Chowdhury Quarryfield',
                'skill_name' => 'Noor Chowdhury Quarryfield',
                'overtime_ok' => true,
                'crew_note' => 'Multi Salon Manager crew 3 · Noor Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3688.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        MultiSalonManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Salon Manager crew 4 · Farid Ahmed Quarryfield · Quarryfield'],
            [
                'role_title' => 'Multi Salon Manager crew 4 · Farid Ahmed Quarryfield · Quarryfield',
                'hourly_rate' => 3712.00,
                'station_name' => 'Farid Ahmed Quarryfield',
                'skill_name' => 'Farid Ahmed Quarryfield',
                'overtime_ok' => false,
                'crew_note' => 'Multi Salon Manager crew 4 · Farid Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3712.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        MultiSalonManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Salon Manager supply 1 · Hana Chowdhury Quarryfield · Quarryfield'],
            [
                'item_name' => 'Multi Salon Manager supply 1 · Hana Chowdhury Quarryfield · Quarryfield',
                'last_cost' => 3651.00,
                'lead_days' => 65,
                'contact_name' => 'Hana Chowdhury Quarryfield',
                'min_order' => 65,
                'supply_note' => 'Multi Salon Manager supply 1 · Hana Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3651.00 PKR. It belongs on the Suppliers · Multi Salon Manager book and is not reused by another application.'
            ]
        );
        MultiSalonManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Salon Manager supply 2 · Imran Ahmed Quarryfield · Quarryfield'],
            [
                'item_name' => 'Multi Salon Manager supply 2 · Imran Ahmed Quarryfield · Quarryfield',
                'last_cost' => 3675.00,
                'lead_days' => 70,
                'contact_name' => 'Imran Ahmed Quarryfield',
                'min_order' => 70,
                'supply_note' => 'Multi Salon Manager supply 2 · Imran Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3675.00 PKR. It belongs on the Suppliers · Multi Salon Manager book and is not reused by another application.'
            ]
        );
        MultiSalonManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Salon Manager supply 3 · Sadia Chowdhury Quarryfield · Quarryfield'],
            [
                'item_name' => 'Multi Salon Manager supply 3 · Sadia Chowdhury Quarryfield · Quarryfield',
                'last_cost' => 3699.00,
                'lead_days' => 75,
                'contact_name' => 'Sadia Chowdhury Quarryfield',
                'min_order' => 75,
                'supply_note' => 'Multi Salon Manager supply 3 · Sadia Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3699.00 PKR. It belongs on the Suppliers · Multi Salon Manager book and is not reused by another application.'
            ]
        );
        MultiSalonManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Salon Manager supply 4 · Rahim Ahmed Quarryfield · Quarryfield'],
            [
                'item_name' => 'Multi Salon Manager supply 4 · Rahim Ahmed Quarryfield · Quarryfield',
                'last_cost' => 3723.00,
                'lead_days' => 80,
                'contact_name' => 'Rahim Ahmed Quarryfield',
                'min_order' => 80,
                'supply_note' => 'Multi Salon Manager supply 4 · Rahim Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3723.00 PKR. It belongs on the Suppliers · Multi Salon Manager book and is not reused by another application.'
            ]
        );
        MultiSalonManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Salon Manager diary 1 · Lamia Chowdhury Quarryfield · Quarryfield'],
            [
                'location_name' => 'Multi Salon Manager diary 1 · Lamia Chowdhury Quarryfield · Quarryfield',
                'closed_flag' => true,
                'minutes_spent' => 65,
                'public_flag' => true,
                'diary_note' => 'Multi Salon Manager diary 1 · Lamia Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3662.00 PKR. It belongs on the Diary · Quarryfield book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        MultiSalonManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Salon Manager diary 2 · Kabir Ahmed Quarryfield · Quarryfield'],
            [
                'location_name' => 'Multi Salon Manager diary 2 · Kabir Ahmed Quarryfield · Quarryfield',
                'closed_flag' => false,
                'minutes_spent' => 70,
                'public_flag' => false,
                'diary_note' => 'Multi Salon Manager diary 2 · Kabir Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3686.00 PKR. It belongs on the Diary · Quarryfield book and is not reused by another application.',
                'happened_on' => '2026-12-20'
            ]
        );
        MultiSalonManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Salon Manager diary 3 · Nusrat Chowdhury Quarryfield · Quarryfield'],
            [
                'location_name' => 'Multi Salon Manager diary 3 · Nusrat Chowdhury Quarryfield · Quarryfield',
                'closed_flag' => true,
                'minutes_spent' => 75,
                'public_flag' => true,
                'diary_note' => 'Multi Salon Manager diary 3 · Nusrat Chowdhury Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3710.00 PKR. It belongs on the Diary · Quarryfield book and is not reused by another application.',
                'happened_on' => '2026-12-21'
            ]
        );
        MultiSalonManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Salon Manager diary 4 · Tariq Ahmed Quarryfield · Quarryfield'],
            [
                'location_name' => 'Multi Salon Manager diary 4 · Tariq Ahmed Quarryfield · Quarryfield',
                'closed_flag' => false,
                'minutes_spent' => 80,
                'public_flag' => false,
                'diary_note' => 'Multi Salon Manager diary 4 · Tariq Ahmed Quarryfield · Quarryfield is a salon and wellness row for Quarryfield in Karachi, Pakistan. The amount on this row is 3734.00 PKR. It belongs on the Diary · Quarryfield book and is not reused by another application.',
                'happened_on' => '2026-12-22'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-salon-manager-open'],
            [
                'title' => 'How Quarryfield opens Multi Salon Manager',
                'excerpt' => 'Open Quarryfield when the salon in Karachi needs Multi Salon Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Quarryfield in Karachi runs Multi Salon Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-salon-manager-monday'],
            [
                'title' => 'Multi Salon Manager Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Multi Salon Manager, then Money · Quarryfield, then Diary · Quarryfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
