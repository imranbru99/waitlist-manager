<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WaitlistManagerRecord;
use App\Models\WaitlistManagerParty;
use App\Models\WaitlistManagerCash;
use App\Models\WaitlistManagerCrew;
use App\Models\WaitlistManagerSupply;
use App\Models\WaitlistManagerDiary;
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
                'name' => 'Stonedesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000112',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@waitlist-manager.test'],
            [
                'name' => 'Elena Novak Stonedesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000001121',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@waitlist-manager.test'],
            [
                'name' => 'Jonas Vogel Stonedesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000001122',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stonedesk',
            'legal_name' => 'Stonedesk Waitlist Manager',
            'tagline' => 'Waitlist Manager in Amsterdam',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '212 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000112',
            'company_email' => 'hello@waitlist-manager.test',
            'whatsapp' => '3100000112',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'STON-0112',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WaitlistManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Waitlist Manager record 1 · Elena Novak Stonedesk · Stonedesk'],
            [
                'ticket_no' => 'Waitlist Manager record 1 · Elena Novak Stonedesk · Stonedesk',
                'table_code' => 'Amsterdam Table 1',
                'cover_count' => 24,
                'channel_name' => 'Elena Novak Stonedesk',
                'handler_name' => 'Elena Novak Stonedesk',
                'condition_note' => 'Waitlist Manager record 1 · Elena Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2168.00 EUR. It belongs on the Waitlist Manager book and is not reused by another application.'
            ]
        );
        WaitlistManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Waitlist Manager record 2 · Jonas Vogel Stonedesk · Stonedesk'],
            [
                'ticket_no' => 'Waitlist Manager record 2 · Jonas Vogel Stonedesk · Stonedesk',
                'table_code' => 'Amsterdam Table 2',
                'cover_count' => 29,
                'channel_name' => 'Jonas Vogel Stonedesk',
                'handler_name' => 'Jonas Vogel Stonedesk',
                'condition_note' => 'Waitlist Manager record 2 · Jonas Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2192.00 EUR. It belongs on the Waitlist Manager book and is not reused by another application.'
            ]
        );
        WaitlistManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Waitlist Manager record 3 · Ines Novak Stonedesk · Stonedesk'],
            [
                'ticket_no' => 'Waitlist Manager record 3 · Ines Novak Stonedesk · Stonedesk',
                'table_code' => 'Amsterdam Table 3',
                'cover_count' => 34,
                'channel_name' => 'Ines Novak Stonedesk',
                'handler_name' => 'Ines Novak Stonedesk',
                'condition_note' => 'Waitlist Manager record 3 · Ines Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2216.00 EUR. It belongs on the Waitlist Manager book and is not reused by another application.'
            ]
        );
        WaitlistManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Waitlist Manager record 4 · Hugo Vogel Stonedesk · Stonedesk'],
            [
                'ticket_no' => 'Waitlist Manager record 4 · Hugo Vogel Stonedesk · Stonedesk',
                'table_code' => 'Amsterdam Table 4',
                'cover_count' => 39,
                'channel_name' => 'Hugo Vogel Stonedesk',
                'handler_name' => 'Hugo Vogel Stonedesk',
                'condition_note' => 'Waitlist Manager record 4 · Hugo Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2240.00 EUR. It belongs on the Waitlist Manager book and is not reused by another application.'
            ]
        );
        WaitlistManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Waitlist Manager party 1 · Greta Novak Stonedesk · Stonedesk'],
            [
                'guest_name' => 'Waitlist Manager party 1 · Greta Novak Stonedesk · Stonedesk',
                'favourite_dish' => 'Amsterdam Favourite dish 1',
                'cover_count' => 24,
                'guest_note' => 'Waitlist Manager party 1 · Greta Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2179.00 EUR. It belongs on the Accounts · Waitlist Manager book and is not reused by another application.',
                'owner_name' => 'Greta Novak Stonedesk',
                'window_end' => '2026-12-05 08:15:00'
            ]
        );
        WaitlistManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Waitlist Manager party 2 · Luca Vogel Stonedesk · Stonedesk'],
            [
                'guest_name' => 'Waitlist Manager party 2 · Luca Vogel Stonedesk · Stonedesk',
                'favourite_dish' => 'Amsterdam Favourite dish 2',
                'cover_count' => 29,
                'guest_note' => 'Waitlist Manager party 2 · Luca Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2203.00 EUR. It belongs on the Accounts · Waitlist Manager book and is not reused by another application.',
                'owner_name' => 'Luca Vogel Stonedesk',
                'window_end' => '2026-12-06 09:15:00'
            ]
        );
        WaitlistManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Waitlist Manager party 3 · Freya Novak Stonedesk · Stonedesk'],
            [
                'guest_name' => 'Waitlist Manager party 3 · Freya Novak Stonedesk · Stonedesk',
                'favourite_dish' => 'Amsterdam Favourite dish 3',
                'cover_count' => 34,
                'guest_note' => 'Waitlist Manager party 3 · Freya Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2227.00 EUR. It belongs on the Accounts · Waitlist Manager book and is not reused by another application.',
                'owner_name' => 'Freya Novak Stonedesk',
                'window_end' => '2026-12-07 10:15:00'
            ]
        );
        WaitlistManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Waitlist Manager party 4 · Mateo Vogel Stonedesk · Stonedesk'],
            [
                'guest_name' => 'Waitlist Manager party 4 · Mateo Vogel Stonedesk · Stonedesk',
                'favourite_dish' => 'Amsterdam Favourite dish 4',
                'cover_count' => 39,
                'guest_note' => 'Waitlist Manager party 4 · Mateo Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2251.00 EUR. It belongs on the Accounts · Waitlist Manager book and is not reused by another application.',
                'owner_name' => 'Mateo Vogel Stonedesk',
                'window_end' => '2026-12-08 11:15:00'
            ]
        );
        WaitlistManagerCash::query()->updateOrCreate(
            ['money_title' => 'Waitlist Manager cash 1 · Clara Novak Stonedesk · Stonedesk'],
            [
                'money_title' => 'Waitlist Manager cash 1 · Clara Novak Stonedesk · Stonedesk',
                'due_on' => '2026-12-05',
                'money_state' => 'draft',
                'reference_code' => 'Amsterdam Reference 1',
                'receipt_sent' => true,
                'money_note' => 'Waitlist Manager cash 1 · Clara Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2190.00 EUR. It belongs on the Money · Stonedesk book and is not reused by another application.'
            ]
        );
        WaitlistManagerCash::query()->updateOrCreate(
            ['money_title' => 'Waitlist Manager cash 2 · Soren Vogel Stonedesk · Stonedesk'],
            [
                'money_title' => 'Waitlist Manager cash 2 · Soren Vogel Stonedesk · Stonedesk',
                'due_on' => '2026-12-06',
                'money_state' => 'sent',
                'reference_code' => 'Amsterdam Reference 2',
                'receipt_sent' => false,
                'money_note' => 'Waitlist Manager cash 2 · Soren Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2214.00 EUR. It belongs on the Money · Stonedesk book and is not reused by another application.'
            ]
        );
        WaitlistManagerCash::query()->updateOrCreate(
            ['money_title' => 'Waitlist Manager cash 3 · Petra Novak Stonedesk · Stonedesk'],
            [
                'money_title' => 'Waitlist Manager cash 3 · Petra Novak Stonedesk · Stonedesk',
                'due_on' => '2026-12-07',
                'money_state' => 'partial',
                'reference_code' => 'Amsterdam Reference 3',
                'receipt_sent' => true,
                'money_note' => 'Waitlist Manager cash 3 · Petra Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2238.00 EUR. It belongs on the Money · Stonedesk book and is not reused by another application.'
            ]
        );
        WaitlistManagerCash::query()->updateOrCreate(
            ['money_title' => 'Waitlist Manager cash 4 · Nolan Vogel Stonedesk · Stonedesk'],
            [
                'money_title' => 'Waitlist Manager cash 4 · Nolan Vogel Stonedesk · Stonedesk',
                'due_on' => '2026-12-08',
                'money_state' => 'paid',
                'reference_code' => 'Amsterdam Reference 4',
                'receipt_sent' => false,
                'money_note' => 'Waitlist Manager cash 4 · Nolan Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2262.00 EUR. It belongs on the Money · Stonedesk book and is not reused by another application.'
            ]
        );
        WaitlistManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Waitlist Manager crew 1 · Elena Novak Stonedesk · Stonedesk'],
            [
                'crew_name' => 'Waitlist Manager crew 1 · Elena Novak Stonedesk · Stonedesk',
                'phone_no' => 'Amsterdam Phone 1',
                'hired_on' => '2026-12-05',
                'station_name' => 'Elena Novak Stonedesk',
                'skill_name' => 'Elena Novak Stonedesk',
                'language_name' => 'Elena Novak Stonedesk'
            ]
        );
        WaitlistManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Waitlist Manager crew 2 · Jonas Vogel Stonedesk · Stonedesk'],
            [
                'crew_name' => 'Waitlist Manager crew 2 · Jonas Vogel Stonedesk · Stonedesk',
                'phone_no' => 'Amsterdam Phone 2',
                'hired_on' => '2026-12-06',
                'station_name' => 'Jonas Vogel Stonedesk',
                'skill_name' => 'Jonas Vogel Stonedesk',
                'language_name' => 'Jonas Vogel Stonedesk'
            ]
        );
        WaitlistManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Waitlist Manager crew 3 · Ines Novak Stonedesk · Stonedesk'],
            [
                'crew_name' => 'Waitlist Manager crew 3 · Ines Novak Stonedesk · Stonedesk',
                'phone_no' => 'Amsterdam Phone 3',
                'hired_on' => '2026-12-07',
                'station_name' => 'Ines Novak Stonedesk',
                'skill_name' => 'Ines Novak Stonedesk',
                'language_name' => 'Ines Novak Stonedesk'
            ]
        );
        WaitlistManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Waitlist Manager crew 4 · Hugo Vogel Stonedesk · Stonedesk'],
            [
                'crew_name' => 'Waitlist Manager crew 4 · Hugo Vogel Stonedesk · Stonedesk',
                'phone_no' => 'Amsterdam Phone 4',
                'hired_on' => '2026-12-08',
                'station_name' => 'Hugo Vogel Stonedesk',
                'skill_name' => 'Hugo Vogel Stonedesk',
                'language_name' => 'Hugo Vogel Stonedesk'
            ]
        );
        WaitlistManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Waitlist Manager supply 1 · Greta Novak Stonedesk · Stonedesk'],
            [
                'supplier_name' => 'Waitlist Manager supply 1 · Greta Novak Stonedesk · Stonedesk',
                'last_cost' => 2212.00,
                'next_delivery' => '2026-12-05',
                'warehouse_name' => 'Greta Novak Stonedesk',
                'supply_note' => 'Waitlist Manager supply 1 · Greta Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2212.00 EUR. It belongs on the Suppliers · Waitlist Manager book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        WaitlistManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Waitlist Manager supply 2 · Luca Vogel Stonedesk · Stonedesk'],
            [
                'supplier_name' => 'Waitlist Manager supply 2 · Luca Vogel Stonedesk · Stonedesk',
                'last_cost' => 2236.00,
                'next_delivery' => '2026-12-06',
                'warehouse_name' => 'Luca Vogel Stonedesk',
                'supply_note' => 'Waitlist Manager supply 2 · Luca Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2236.00 EUR. It belongs on the Suppliers · Waitlist Manager book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        WaitlistManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Waitlist Manager supply 3 · Freya Novak Stonedesk · Stonedesk'],
            [
                'supplier_name' => 'Waitlist Manager supply 3 · Freya Novak Stonedesk · Stonedesk',
                'last_cost' => 2260.00,
                'next_delivery' => '2026-12-07',
                'warehouse_name' => 'Freya Novak Stonedesk',
                'supply_note' => 'Waitlist Manager supply 3 · Freya Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2260.00 EUR. It belongs on the Suppliers · Waitlist Manager book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        WaitlistManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Waitlist Manager supply 4 · Mateo Vogel Stonedesk · Stonedesk'],
            [
                'supplier_name' => 'Waitlist Manager supply 4 · Mateo Vogel Stonedesk · Stonedesk',
                'last_cost' => 2284.00,
                'next_delivery' => '2026-12-08',
                'warehouse_name' => 'Mateo Vogel Stonedesk',
                'supply_note' => 'Waitlist Manager supply 4 · Mateo Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2284.00 EUR. It belongs on the Suppliers · Waitlist Manager book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        WaitlistManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Waitlist Manager diary 1 · Clara Novak Stonedesk · Stonedesk'],
            [
                'entry_title' => 'Waitlist Manager diary 1 · Clara Novak Stonedesk · Stonedesk',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'entry_body' => 'Waitlist Manager diary 1 · Clara Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2223.00 EUR. It belongs on the Diary · Stonedesk book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Amsterdam File reference 1'
            ]
        );
        WaitlistManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Waitlist Manager diary 2 · Soren Vogel Stonedesk · Stonedesk'],
            [
                'entry_title' => 'Waitlist Manager diary 2 · Soren Vogel Stonedesk · Stonedesk',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'entry_body' => 'Waitlist Manager diary 2 · Soren Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2247.00 EUR. It belongs on the Diary · Stonedesk book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Amsterdam File reference 2'
            ]
        );
        WaitlistManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Waitlist Manager diary 3 · Petra Novak Stonedesk · Stonedesk'],
            [
                'entry_title' => 'Waitlist Manager diary 3 · Petra Novak Stonedesk · Stonedesk',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'entry_body' => 'Waitlist Manager diary 3 · Petra Novak Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2271.00 EUR. It belongs on the Diary · Stonedesk book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Amsterdam File reference 3'
            ]
        );
        WaitlistManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Waitlist Manager diary 4 · Nolan Vogel Stonedesk · Stonedesk'],
            [
                'entry_title' => 'Waitlist Manager diary 4 · Nolan Vogel Stonedesk · Stonedesk',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'entry_body' => 'Waitlist Manager diary 4 · Nolan Vogel Stonedesk · Stonedesk is a restaurant row for Stonedesk in Amsterdam, Netherlands. The amount on this row is 2295.00 EUR. It belongs on the Diary · Stonedesk book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Amsterdam File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'waitlist-manager-open'],
            [
                'title' => 'How Stonedesk opens Waitlist Manager',
                'excerpt' => 'For restaurant in Amsterdam, Stonedesk uses Waitlist Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Stonedesk in Amsterdam runs Waitlist Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'waitlist-manager-monday'],
            [
                'title' => 'Waitlist Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Waitlist Manager, then Money · Stonedesk, then Diary · Stonedesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
