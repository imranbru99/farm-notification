<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmNotificationRecord;
use App\Models\FarmNotificationParty;
use App\Models\FarmNotificationCash;
use App\Models\FarmNotificationCrew;
use App\Models\FarmNotificationSupply;
use App\Models\FarmNotificationDiary;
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
                'name' => 'Metropost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000519',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-notification.test'],
            [
                'name' => 'Elena Costa Metropost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000005191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-notification.test'],
            [
                'name' => 'Jonas Moreau Metropost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000005192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metropost',
            'legal_name' => 'Metropost Farm Notification',
            'tagline' => 'Farm Notification in London',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '619 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000519',
            'company_email' => 'hello@farm-notification.test',
            'whatsapp' => '4400000519',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'METR-0519',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmNotificationRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Notification record 1 · Elena Costa Metropost · Metropost'],
            [
                'field_code' => 'Farm Notification record 1 · Elena Costa Metropost · Metropost',
                'crop_name' => 'Elena Costa Metropost',
                'irrigated' => true,
                'handler_name' => 'Elena Costa Metropost',
                'window_start' => '2026-12-07 08:15:00',
                'renewal_on' => '2026-12-07'
            ]
        );
        FarmNotificationRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Notification record 2 · Jonas Moreau Metropost · Metropost'],
            [
                'field_code' => 'Farm Notification record 2 · Jonas Moreau Metropost · Metropost',
                'crop_name' => 'Jonas Moreau Metropost',
                'irrigated' => false,
                'handler_name' => 'Jonas Moreau Metropost',
                'window_start' => '2026-12-08 09:15:00',
                'renewal_on' => '2026-12-08'
            ]
        );
        FarmNotificationRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Notification record 3 · Ines Costa Metropost · Metropost'],
            [
                'field_code' => 'Farm Notification record 3 · Ines Costa Metropost · Metropost',
                'crop_name' => 'Ines Costa Metropost',
                'irrigated' => true,
                'handler_name' => 'Ines Costa Metropost',
                'window_start' => '2026-12-09 10:15:00',
                'renewal_on' => '2026-12-09'
            ]
        );
        FarmNotificationRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Notification record 4 · Hugo Moreau Metropost · Metropost'],
            [
                'field_code' => 'Farm Notification record 4 · Hugo Moreau Metropost · Metropost',
                'crop_name' => 'Hugo Moreau Metropost',
                'irrigated' => false,
                'handler_name' => 'Hugo Moreau Metropost',
                'window_start' => '2026-12-10 11:15:00',
                'renewal_on' => '2026-12-10'
            ]
        );
        FarmNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Farm Notification party 1 · Greta Costa Metropost · Metropost'],
            [
                'account_name' => 'Farm Notification party 1 · Greta Costa Metropost · Metropost',
                'contact_name' => 'Greta Costa Metropost',
                'credit_ok' => true,
                'balance_due' => 312.00,
                'external_ref' => 'London External reference 1',
                'source_name' => 'Greta Costa Metropost'
            ]
        );
        FarmNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Farm Notification party 2 · Luca Moreau Metropost · Metropost'],
            [
                'account_name' => 'Farm Notification party 2 · Luca Moreau Metropost · Metropost',
                'contact_name' => 'Luca Moreau Metropost',
                'credit_ok' => false,
                'balance_due' => 336.00,
                'external_ref' => 'London External reference 2',
                'source_name' => 'Luca Moreau Metropost'
            ]
        );
        FarmNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Farm Notification party 3 · Freya Costa Metropost · Metropost'],
            [
                'account_name' => 'Farm Notification party 3 · Freya Costa Metropost · Metropost',
                'contact_name' => 'Freya Costa Metropost',
                'credit_ok' => true,
                'balance_due' => 360.00,
                'external_ref' => 'London External reference 3',
                'source_name' => 'Freya Costa Metropost'
            ]
        );
        FarmNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Farm Notification party 4 · Mateo Moreau Metropost · Metropost'],
            [
                'account_name' => 'Farm Notification party 4 · Mateo Moreau Metropost · Metropost',
                'contact_name' => 'Mateo Moreau Metropost',
                'credit_ok' => false,
                'balance_due' => 384.00,
                'external_ref' => 'London External reference 4',
                'source_name' => 'Mateo Moreau Metropost'
            ]
        );
        FarmNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Farm Notification cash 1 · Clara Costa Metropost · Metropost'],
            [
                'money_title' => 'Farm Notification cash 1 · Clara Costa Metropost · Metropost',
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'tax_amount' => 323.00,
                'paid_amount' => 323.00,
                'receipt_sent' => true
            ]
        );
        FarmNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Farm Notification cash 2 · Soren Moreau Metropost · Metropost'],
            [
                'money_title' => 'Farm Notification cash 2 · Soren Moreau Metropost · Metropost',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'tax_amount' => 347.00,
                'paid_amount' => 347.00,
                'receipt_sent' => false
            ]
        );
        FarmNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Farm Notification cash 3 · Petra Costa Metropost · Metropost'],
            [
                'money_title' => 'Farm Notification cash 3 · Petra Costa Metropost · Metropost',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'tax_amount' => 371.00,
                'paid_amount' => 371.00,
                'receipt_sent' => true
            ]
        );
        FarmNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Farm Notification cash 4 · Nolan Moreau Metropost · Metropost'],
            [
                'money_title' => 'Farm Notification cash 4 · Nolan Moreau Metropost · Metropost',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'tax_amount' => 395.00,
                'paid_amount' => 395.00,
                'receipt_sent' => false
            ]
        );
        FarmNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Notification crew 1 · Elena Costa Metropost · Metropost'],
            [
                'crew_name' => 'Farm Notification crew 1 · Elena Costa Metropost · Metropost',
                'shift_name' => 'open',
                'hourly_rate' => 334.00,
                'skill_name' => 'Elena Costa Metropost',
                'overtime_ok' => true,
                'badge_code' => 'London Badge 1'
            ]
        );
        FarmNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Notification crew 2 · Jonas Moreau Metropost · Metropost'],
            [
                'crew_name' => 'Farm Notification crew 2 · Jonas Moreau Metropost · Metropost',
                'shift_name' => 'mid',
                'hourly_rate' => 358.00,
                'skill_name' => 'Jonas Moreau Metropost',
                'overtime_ok' => false,
                'badge_code' => 'London Badge 2'
            ]
        );
        FarmNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Notification crew 3 · Ines Costa Metropost · Metropost'],
            [
                'crew_name' => 'Farm Notification crew 3 · Ines Costa Metropost · Metropost',
                'shift_name' => 'close',
                'hourly_rate' => 382.00,
                'skill_name' => 'Ines Costa Metropost',
                'overtime_ok' => true,
                'badge_code' => 'London Badge 3'
            ]
        );
        FarmNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Notification crew 4 · Hugo Moreau Metropost · Metropost'],
            [
                'crew_name' => 'Farm Notification crew 4 · Hugo Moreau Metropost · Metropost',
                'shift_name' => 'night',
                'hourly_rate' => 406.00,
                'skill_name' => 'Hugo Moreau Metropost',
                'overtime_ok' => false,
                'badge_code' => 'London Badge 4'
            ]
        );
        FarmNotificationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Notification supply 1 · Greta Costa Metropost · Metropost'],
            [
                'supplier_name' => 'Farm Notification supply 1 · Greta Costa Metropost · Metropost',
                'sku_code' => 'London Supplier SKU 1',
                'last_cost' => 345.00,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'London Tax number 1'
            ]
        );
        FarmNotificationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Notification supply 2 · Luca Moreau Metropost · Metropost'],
            [
                'supplier_name' => 'Farm Notification supply 2 · Luca Moreau Metropost · Metropost',
                'sku_code' => 'London Supplier SKU 2',
                'last_cost' => 369.00,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'London Tax number 2'
            ]
        );
        FarmNotificationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Notification supply 3 · Freya Costa Metropost · Metropost'],
            [
                'supplier_name' => 'Farm Notification supply 3 · Freya Costa Metropost · Metropost',
                'sku_code' => 'London Supplier SKU 3',
                'last_cost' => 393.00,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'London Tax number 3'
            ]
        );
        FarmNotificationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Notification supply 4 · Mateo Moreau Metropost · Metropost'],
            [
                'supplier_name' => 'Farm Notification supply 4 · Mateo Moreau Metropost · Metropost',
                'sku_code' => 'London Supplier SKU 4',
                'last_cost' => 417.00,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'London Tax number 4'
            ]
        );
        FarmNotificationDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Notification diary 1 · Clara Costa Metropost · Metropost'],
            [
                'entry_title' => 'Farm Notification diary 1 · Clara Costa Metropost · Metropost',
                'happened_at' => '2026-12-07 08:15:00',
                'follow_up_on' => '2026-12-07',
                'severity' => 'info',
                'witness_name' => 'Clara Costa Metropost',
                'public_flag' => true
            ]
        );
        FarmNotificationDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Notification diary 2 · Soren Moreau Metropost · Metropost'],
            [
                'entry_title' => 'Farm Notification diary 2 · Soren Moreau Metropost · Metropost',
                'happened_at' => '2026-12-08 09:15:00',
                'follow_up_on' => '2026-12-08',
                'severity' => 'watch',
                'witness_name' => 'Soren Moreau Metropost',
                'public_flag' => false
            ]
        );
        FarmNotificationDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Notification diary 3 · Petra Costa Metropost · Metropost'],
            [
                'entry_title' => 'Farm Notification diary 3 · Petra Costa Metropost · Metropost',
                'happened_at' => '2026-12-09 10:15:00',
                'follow_up_on' => '2026-12-09',
                'severity' => 'act',
                'witness_name' => 'Petra Costa Metropost',
                'public_flag' => true
            ]
        );
        FarmNotificationDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Notification diary 4 · Nolan Moreau Metropost · Metropost'],
            [
                'entry_title' => 'Farm Notification diary 4 · Nolan Moreau Metropost · Metropost',
                'happened_at' => '2026-12-10 11:15:00',
                'follow_up_on' => '2026-12-10',
                'severity' => 'stop',
                'witness_name' => 'Nolan Moreau Metropost',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-notification-open'],
            [
                'title' => 'How Metropost opens Farm Notification',
                'excerpt' => 'Metropost\'s Farm Notification is the agriculture record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Metropost in London runs Farm Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-notification-monday'],
            [
                'title' => 'Farm Notification Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Notification, then Money · Metropost, then Diary · Metropost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
