<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteHotelRecord;
use App\Models\QuoteHotelParty;
use App\Models\QuoteHotelCash;
use App\Models\QuoteHotelCrew;
use App\Models\QuoteHotelSupply;
use App\Models\QuoteHotelDiary;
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
                'name' => 'Grovemill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000583',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-hotel.test'],
            [
                'name' => 'Amara Diallo Grovemill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000005831',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-hotel.test'],
            [
                'name' => 'Chika Bello Grovemill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000005832',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovemill',
            'legal_name' => 'Grovemill Quote Hotel',
            'tagline' => 'Quote Hotel in Lagos',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '683 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000583',
            'company_email' => 'hello@quote-hotel.test',
            'whatsapp' => '23400000583',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'GROV-0583',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Quote Hotel record 1 · Amara Diallo Grovemill · Grovemill'],
            [
                'folio_no' => 'Quote Hotel record 1 · Amara Diallo Grovemill · Grovemill',
                'room_code' => 'Lagos Room 1',
                'arrive_on' => '2026-12-17',
                'follow_up_on' => '2026-12-17',
                'condition_note' => 'Quote Hotel record 1 · Amara Diallo Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1517.00 NGN. It belongs on the Quote Hotel book and is not reused by another application.',
                'renewal_on' => '2026-12-17'
            ]
        );
        QuoteHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Quote Hotel record 2 · Chika Bello Grovemill · Grovemill'],
            [
                'folio_no' => 'Quote Hotel record 2 · Chika Bello Grovemill · Grovemill',
                'room_code' => 'Lagos Room 2',
                'arrive_on' => '2026-12-18',
                'follow_up_on' => '2026-12-18',
                'condition_note' => 'Quote Hotel record 2 · Chika Bello Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1541.00 NGN. It belongs on the Quote Hotel book and is not reused by another application.',
                'renewal_on' => '2026-12-18'
            ]
        );
        QuoteHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Quote Hotel record 3 · Kwame Diallo Grovemill · Grovemill'],
            [
                'folio_no' => 'Quote Hotel record 3 · Kwame Diallo Grovemill · Grovemill',
                'room_code' => 'Lagos Room 3',
                'arrive_on' => '2026-12-19',
                'follow_up_on' => '2026-12-19',
                'condition_note' => 'Quote Hotel record 3 · Kwame Diallo Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1565.00 NGN. It belongs on the Quote Hotel book and is not reused by another application.',
                'renewal_on' => '2026-12-19'
            ]
        );
        QuoteHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Quote Hotel record 4 · Amina Bello Grovemill · Grovemill'],
            [
                'folio_no' => 'Quote Hotel record 4 · Amina Bello Grovemill · Grovemill',
                'room_code' => 'Lagos Room 4',
                'arrive_on' => '2026-12-20',
                'follow_up_on' => '2026-12-20',
                'condition_note' => 'Quote Hotel record 4 · Amina Bello Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1589.00 NGN. It belongs on the Quote Hotel book and is not reused by another application.',
                'renewal_on' => '2026-12-20'
            ]
        );
        QuoteHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Quote Hotel party 1 · Jelani Diallo Grovemill · Grovemill'],
            [
                'guest_name' => 'Quote Hotel party 1 · Jelani Diallo Grovemill · Grovemill',
                'folio_no' => 'Lagos Folio 1',
                'nights' => 45,
                'channel_name' => 'Jelani Diallo Grovemill',
                'tax_amount' => 1528.00,
                'approved_flag' => true
            ]
        );
        QuoteHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Quote Hotel party 2 · Zuri Bello Grovemill · Grovemill'],
            [
                'guest_name' => 'Quote Hotel party 2 · Zuri Bello Grovemill · Grovemill',
                'folio_no' => 'Lagos Folio 2',
                'nights' => 50,
                'channel_name' => 'Zuri Bello Grovemill',
                'tax_amount' => 1552.00,
                'approved_flag' => false
            ]
        );
        QuoteHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Quote Hotel party 3 · Kofi Diallo Grovemill · Grovemill'],
            [
                'guest_name' => 'Quote Hotel party 3 · Kofi Diallo Grovemill · Grovemill',
                'folio_no' => 'Lagos Folio 3',
                'nights' => 55,
                'channel_name' => 'Kofi Diallo Grovemill',
                'tax_amount' => 1576.00,
                'approved_flag' => true
            ]
        );
        QuoteHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Quote Hotel party 4 · Ayo Bello Grovemill · Grovemill'],
            [
                'guest_name' => 'Quote Hotel party 4 · Ayo Bello Grovemill · Grovemill',
                'folio_no' => 'Lagos Folio 4',
                'nights' => 60,
                'channel_name' => 'Ayo Bello Grovemill',
                'tax_amount' => 1600.00,
                'approved_flag' => false
            ]
        );
        QuoteHotelCash::query()->updateOrCreate(
            ['money_title' => 'Quote Hotel cash 1 · Imani Diallo Grovemill · Grovemill'],
            [
                'money_title' => 'Quote Hotel cash 1 · Imani Diallo Grovemill · Grovemill',
                'due_on' => '2026-12-17',
                'money_state' => 'draft',
                'reference_code' => 'Lagos Reference 1',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        QuoteHotelCash::query()->updateOrCreate(
            ['money_title' => 'Quote Hotel cash 2 · Thabo Bello Grovemill · Grovemill'],
            [
                'money_title' => 'Quote Hotel cash 2 · Thabo Bello Grovemill · Grovemill',
                'due_on' => '2026-12-18',
                'money_state' => 'sent',
                'reference_code' => 'Lagos Reference 2',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        QuoteHotelCash::query()->updateOrCreate(
            ['money_title' => 'Quote Hotel cash 3 · Nia Diallo Grovemill · Grovemill'],
            [
                'money_title' => 'Quote Hotel cash 3 · Nia Diallo Grovemill · Grovemill',
                'due_on' => '2026-12-19',
                'money_state' => 'partial',
                'reference_code' => 'Lagos Reference 3',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        QuoteHotelCash::query()->updateOrCreate(
            ['money_title' => 'Quote Hotel cash 4 · Sefu Bello Grovemill · Grovemill'],
            [
                'money_title' => 'Quote Hotel cash 4 · Sefu Bello Grovemill · Grovemill',
                'due_on' => '2026-12-20',
                'money_state' => 'paid',
                'reference_code' => 'Lagos Reference 4',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        QuoteHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Quote Hotel crew 1 · Amara Diallo Grovemill · Grovemill'],
            [
                'crew_name' => 'Quote Hotel crew 1 · Amara Diallo Grovemill · Grovemill',
                'phone_no' => 'Lagos Phone 1',
                'hired_on' => '2026-12-17',
                'station_name' => 'Amara Diallo Grovemill',
                'skill_name' => 'Amara Diallo Grovemill',
                'emergency_name' => 'Amara Diallo Grovemill'
            ]
        );
        QuoteHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Quote Hotel crew 2 · Chika Bello Grovemill · Grovemill'],
            [
                'crew_name' => 'Quote Hotel crew 2 · Chika Bello Grovemill · Grovemill',
                'phone_no' => 'Lagos Phone 2',
                'hired_on' => '2026-12-18',
                'station_name' => 'Chika Bello Grovemill',
                'skill_name' => 'Chika Bello Grovemill',
                'emergency_name' => 'Chika Bello Grovemill'
            ]
        );
        QuoteHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Quote Hotel crew 3 · Kwame Diallo Grovemill · Grovemill'],
            [
                'crew_name' => 'Quote Hotel crew 3 · Kwame Diallo Grovemill · Grovemill',
                'phone_no' => 'Lagos Phone 3',
                'hired_on' => '2026-12-19',
                'station_name' => 'Kwame Diallo Grovemill',
                'skill_name' => 'Kwame Diallo Grovemill',
                'emergency_name' => 'Kwame Diallo Grovemill'
            ]
        );
        QuoteHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Quote Hotel crew 4 · Amina Bello Grovemill · Grovemill'],
            [
                'crew_name' => 'Quote Hotel crew 4 · Amina Bello Grovemill · Grovemill',
                'phone_no' => 'Lagos Phone 4',
                'hired_on' => '2026-12-20',
                'station_name' => 'Amina Bello Grovemill',
                'skill_name' => 'Amina Bello Grovemill',
                'emergency_name' => 'Amina Bello Grovemill'
            ]
        );
        QuoteHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Quote Hotel supply 1 · Jelani Diallo Grovemill · Grovemill'],
            [
                'supplier_name' => 'Quote Hotel supply 1 · Jelani Diallo Grovemill · Grovemill',
                'last_cost' => 1561.00,
                'next_delivery' => '2026-12-17',
                'quality_ok' => true,
                'tax_number' => 'Lagos Tax number 1',
                'currency_code' => 'Lagos Currency 1'
            ]
        );
        QuoteHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Quote Hotel supply 2 · Zuri Bello Grovemill · Grovemill'],
            [
                'supplier_name' => 'Quote Hotel supply 2 · Zuri Bello Grovemill · Grovemill',
                'last_cost' => 1585.00,
                'next_delivery' => '2026-12-18',
                'quality_ok' => false,
                'tax_number' => 'Lagos Tax number 2',
                'currency_code' => 'Lagos Currency 2'
            ]
        );
        QuoteHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Quote Hotel supply 3 · Kofi Diallo Grovemill · Grovemill'],
            [
                'supplier_name' => 'Quote Hotel supply 3 · Kofi Diallo Grovemill · Grovemill',
                'last_cost' => 1609.00,
                'next_delivery' => '2026-12-19',
                'quality_ok' => true,
                'tax_number' => 'Lagos Tax number 3',
                'currency_code' => 'Lagos Currency 3'
            ]
        );
        QuoteHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Quote Hotel supply 4 · Ayo Bello Grovemill · Grovemill'],
            [
                'supplier_name' => 'Quote Hotel supply 4 · Ayo Bello Grovemill · Grovemill',
                'last_cost' => 1633.00,
                'next_delivery' => '2026-12-20',
                'quality_ok' => false,
                'tax_number' => 'Lagos Tax number 4',
                'currency_code' => 'Lagos Currency 4'
            ]
        );
        QuoteHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Quote Hotel diary 1 · Imani Diallo Grovemill · Grovemill'],
            [
                'entry_title' => 'Quote Hotel diary 1 · Imani Diallo Grovemill · Grovemill',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'entry_body' => 'Quote Hotel diary 1 · Imani Diallo Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1572.00 NGN. It belongs on the Diary · Grovemill book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Imani Diallo Grovemill'
            ]
        );
        QuoteHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Quote Hotel diary 2 · Thabo Bello Grovemill · Grovemill'],
            [
                'entry_title' => 'Quote Hotel diary 2 · Thabo Bello Grovemill · Grovemill',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'entry_body' => 'Quote Hotel diary 2 · Thabo Bello Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1596.00 NGN. It belongs on the Diary · Grovemill book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Thabo Bello Grovemill'
            ]
        );
        QuoteHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Quote Hotel diary 3 · Nia Diallo Grovemill · Grovemill'],
            [
                'entry_title' => 'Quote Hotel diary 3 · Nia Diallo Grovemill · Grovemill',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'entry_body' => 'Quote Hotel diary 3 · Nia Diallo Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1620.00 NGN. It belongs on the Diary · Grovemill book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nia Diallo Grovemill'
            ]
        );
        QuoteHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Quote Hotel diary 4 · Sefu Bello Grovemill · Grovemill'],
            [
                'entry_title' => 'Quote Hotel diary 4 · Sefu Bello Grovemill · Grovemill',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'entry_body' => 'Quote Hotel diary 4 · Sefu Bello Grovemill · Grovemill is a hospitality row for Grovemill in Lagos, Nigeria. The amount on this row is 1644.00 NGN. It belongs on the Diary · Grovemill book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Sefu Bello Grovemill'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-hotel-open'],
            [
                'title' => 'How Grovemill opens Quote Hotel',
                'excerpt' => 'Grovemill\'s Quote Hotel is the hospitality record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Grovemill in Lagos runs Quote Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-hotel-monday'],
            [
                'title' => 'Quote Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Quote Hotel, then Money · Grovemill, then Diary · Grovemill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
