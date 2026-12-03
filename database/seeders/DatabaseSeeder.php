<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogTransportRecord;
use App\Models\AuditLogTransportParty;
use App\Models\AuditLogTransportCash;
use App\Models\AuditLogTransportCrew;
use App\Models\AuditLogTransportSupply;
use App\Models\AuditLogTransportDiary;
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
                'name' => 'Keelline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000487',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-transport.test'],
            [
                'name' => 'Omar Rahal Keelline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000004871',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-transport.test'],
            [
                'name' => 'Layla Farouk Keelline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000004872',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelline',
            'legal_name' => 'Keelline Audit Log Transport',
            'tagline' => 'Audit Log Transport in Doha',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '587 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000487',
            'company_email' => 'hello@audit-log-transport.test',
            'whatsapp' => '97400000487',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'KEEL-0487',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Audit Log Transport record 1 · Omar Rahal Keelline · Keelline'],
            [
                'unit_code' => 'Audit Log Transport record 1 · Omar Rahal Keelline · Keelline',
                'plate_no' => 'Doha Plate 1',
                'delivered' => true,
                'opened_on' => '2026-12-02',
                'tax_amount' => 4493.00,
                'source_name' => 'Omar Rahal Keelline'
            ]
        );
        AuditLogTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Audit Log Transport record 2 · Layla Farouk Keelline · Keelline'],
            [
                'unit_code' => 'Audit Log Transport record 2 · Layla Farouk Keelline · Keelline',
                'plate_no' => 'Doha Plate 2',
                'delivered' => false,
                'opened_on' => '2026-12-03',
                'tax_amount' => 4517.00,
                'source_name' => 'Layla Farouk Keelline'
            ]
        );
        AuditLogTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Audit Log Transport record 3 · Hassan Rahal Keelline · Keelline'],
            [
                'unit_code' => 'Audit Log Transport record 3 · Hassan Rahal Keelline · Keelline',
                'plate_no' => 'Doha Plate 3',
                'delivered' => true,
                'opened_on' => '2026-12-04',
                'tax_amount' => 4541.00,
                'source_name' => 'Hassan Rahal Keelline'
            ]
        );
        AuditLogTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Audit Log Transport record 4 · Yara Farouk Keelline · Keelline'],
            [
                'unit_code' => 'Audit Log Transport record 4 · Yara Farouk Keelline · Keelline',
                'plate_no' => 'Doha Plate 4',
                'delivered' => false,
                'opened_on' => '2026-12-05',
                'tax_amount' => 4565.00,
                'source_name' => 'Yara Farouk Keelline'
            ]
        );
        AuditLogTransportParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Transport party 1 · Karim Rahal Keelline · Keelline'],
            [
                'account_name' => 'Audit Log Transport party 1 · Karim Rahal Keelline · Keelline',
                'contact_name' => 'Karim Rahal Keelline',
                'credit_ok' => true,
                'due_on' => '2026-12-02',
                'approved_flag' => true,
                'source_name' => 'Karim Rahal Keelline'
            ]
        );
        AuditLogTransportParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Transport party 2 · Hiba Farouk Keelline · Keelline'],
            [
                'account_name' => 'Audit Log Transport party 2 · Hiba Farouk Keelline · Keelline',
                'contact_name' => 'Hiba Farouk Keelline',
                'credit_ok' => false,
                'due_on' => '2026-12-03',
                'approved_flag' => false,
                'source_name' => 'Hiba Farouk Keelline'
            ]
        );
        AuditLogTransportParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Transport party 3 · Samir Rahal Keelline · Keelline'],
            [
                'account_name' => 'Audit Log Transport party 3 · Samir Rahal Keelline · Keelline',
                'contact_name' => 'Samir Rahal Keelline',
                'credit_ok' => true,
                'due_on' => '2026-12-04',
                'approved_flag' => true,
                'source_name' => 'Samir Rahal Keelline'
            ]
        );
        AuditLogTransportParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Transport party 4 · Dina Farouk Keelline · Keelline'],
            [
                'account_name' => 'Audit Log Transport party 4 · Dina Farouk Keelline · Keelline',
                'contact_name' => 'Dina Farouk Keelline',
                'credit_ok' => false,
                'due_on' => '2026-12-05',
                'approved_flag' => false,
                'source_name' => 'Dina Farouk Keelline'
            ]
        );
        AuditLogTransportCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Transport cash 1 · Rashid Rahal Keelline · Keelline'],
            [
                'money_title' => 'Audit Log Transport cash 1 · Rashid Rahal Keelline · Keelline',
                'payer_name' => 'Rashid Rahal Keelline',
                'net_amount' => 4515.00,
                'tax_amount' => 4515.00,
                'method_name' => 'cash',
                'reference_code' => 'Doha Reference 1'
            ]
        );
        AuditLogTransportCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Transport cash 2 · Salma Farouk Keelline · Keelline'],
            [
                'money_title' => 'Audit Log Transport cash 2 · Salma Farouk Keelline · Keelline',
                'payer_name' => 'Salma Farouk Keelline',
                'net_amount' => 4539.00,
                'tax_amount' => 4539.00,
                'method_name' => 'card',
                'reference_code' => 'Doha Reference 2'
            ]
        );
        AuditLogTransportCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Transport cash 3 · Farid Rahal Keelline · Keelline'],
            [
                'money_title' => 'Audit Log Transport cash 3 · Farid Rahal Keelline · Keelline',
                'payer_name' => 'Farid Rahal Keelline',
                'net_amount' => 4563.00,
                'tax_amount' => 4563.00,
                'method_name' => 'transfer',
                'reference_code' => 'Doha Reference 3'
            ]
        );
        AuditLogTransportCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Transport cash 4 · Amira Farouk Keelline · Keelline'],
            [
                'money_title' => 'Audit Log Transport cash 4 · Amira Farouk Keelline · Keelline',
                'payer_name' => 'Amira Farouk Keelline',
                'net_amount' => 4587.00,
                'tax_amount' => 4587.00,
                'method_name' => 'credit',
                'reference_code' => 'Doha Reference 4'
            ]
        );
        AuditLogTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Transport crew 1 · Omar Rahal Keelline · Keelline'],
            [
                'crew_name' => 'Audit Log Transport crew 1 · Omar Rahal Keelline · Keelline',
                'role_title' => 'Doha Role title 1',
                'phone_no' => 'Doha Phone 1',
                'skill_name' => 'Omar Rahal Keelline',
                'badge_code' => 'Doha Badge 1',
                'language_name' => 'Omar Rahal Keelline'
            ]
        );
        AuditLogTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Transport crew 2 · Layla Farouk Keelline · Keelline'],
            [
                'crew_name' => 'Audit Log Transport crew 2 · Layla Farouk Keelline · Keelline',
                'role_title' => 'Doha Role title 2',
                'phone_no' => 'Doha Phone 2',
                'skill_name' => 'Layla Farouk Keelline',
                'badge_code' => 'Doha Badge 2',
                'language_name' => 'Layla Farouk Keelline'
            ]
        );
        AuditLogTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Transport crew 3 · Hassan Rahal Keelline · Keelline'],
            [
                'crew_name' => 'Audit Log Transport crew 3 · Hassan Rahal Keelline · Keelline',
                'role_title' => 'Doha Role title 3',
                'phone_no' => 'Doha Phone 3',
                'skill_name' => 'Hassan Rahal Keelline',
                'badge_code' => 'Doha Badge 3',
                'language_name' => 'Hassan Rahal Keelline'
            ]
        );
        AuditLogTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Transport crew 4 · Yara Farouk Keelline · Keelline'],
            [
                'crew_name' => 'Audit Log Transport crew 4 · Yara Farouk Keelline · Keelline',
                'role_title' => 'Doha Role title 4',
                'phone_no' => 'Doha Phone 4',
                'skill_name' => 'Yara Farouk Keelline',
                'badge_code' => 'Doha Badge 4',
                'language_name' => 'Yara Farouk Keelline'
            ]
        );
        AuditLogTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Transport supply 1 · Karim Rahal Keelline · Keelline'],
            [
                'supplier_name' => 'Audit Log Transport supply 1 · Karim Rahal Keelline · Keelline',
                'item_name' => 'Karim Rahal Keelline',
                'lead_days' => 39,
                'contract_until' => '2026-12-02',
                'supply_note' => 'Audit Log Transport supply 1 · Karim Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4537.00 QAR. It belongs on the Suppliers · Audit Log Transport book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 1'
            ]
        );
        AuditLogTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Transport supply 2 · Hiba Farouk Keelline · Keelline'],
            [
                'supplier_name' => 'Audit Log Transport supply 2 · Hiba Farouk Keelline · Keelline',
                'item_name' => 'Hiba Farouk Keelline',
                'lead_days' => 44,
                'contract_until' => '2026-12-03',
                'supply_note' => 'Audit Log Transport supply 2 · Hiba Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4561.00 QAR. It belongs on the Suppliers · Audit Log Transport book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 2'
            ]
        );
        AuditLogTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Transport supply 3 · Samir Rahal Keelline · Keelline'],
            [
                'supplier_name' => 'Audit Log Transport supply 3 · Samir Rahal Keelline · Keelline',
                'item_name' => 'Samir Rahal Keelline',
                'lead_days' => 49,
                'contract_until' => '2026-12-04',
                'supply_note' => 'Audit Log Transport supply 3 · Samir Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4585.00 QAR. It belongs on the Suppliers · Audit Log Transport book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 3'
            ]
        );
        AuditLogTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Transport supply 4 · Dina Farouk Keelline · Keelline'],
            [
                'supplier_name' => 'Audit Log Transport supply 4 · Dina Farouk Keelline · Keelline',
                'item_name' => 'Dina Farouk Keelline',
                'lead_days' => 54,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Audit Log Transport supply 4 · Dina Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4609.00 QAR. It belongs on the Suppliers · Audit Log Transport book and is not reused by another application.',
                'tax_number' => 'Doha Tax number 4'
            ]
        );
        AuditLogTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Transport diary 1 · Rashid Rahal Keelline · Keelline'],
            [
                'entry_title' => 'Audit Log Transport diary 1 · Rashid Rahal Keelline · Keelline',
                'happened_on' => '2026-12-02',
                'entry_body' => 'Audit Log Transport diary 1 · Rashid Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4548.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.',
                'witness_name' => 'Rashid Rahal Keelline',
                'public_flag' => true,
                'diary_note' => 'Audit Log Transport diary 1 · Rashid Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4548.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.'
            ]
        );
        AuditLogTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Transport diary 2 · Salma Farouk Keelline · Keelline'],
            [
                'entry_title' => 'Audit Log Transport diary 2 · Salma Farouk Keelline · Keelline',
                'happened_on' => '2026-12-03',
                'entry_body' => 'Audit Log Transport diary 2 · Salma Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4572.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.',
                'witness_name' => 'Salma Farouk Keelline',
                'public_flag' => false,
                'diary_note' => 'Audit Log Transport diary 2 · Salma Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4572.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.'
            ]
        );
        AuditLogTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Transport diary 3 · Farid Rahal Keelline · Keelline'],
            [
                'entry_title' => 'Audit Log Transport diary 3 · Farid Rahal Keelline · Keelline',
                'happened_on' => '2026-12-04',
                'entry_body' => 'Audit Log Transport diary 3 · Farid Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4596.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.',
                'witness_name' => 'Farid Rahal Keelline',
                'public_flag' => true,
                'diary_note' => 'Audit Log Transport diary 3 · Farid Rahal Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4596.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.'
            ]
        );
        AuditLogTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Transport diary 4 · Amira Farouk Keelline · Keelline'],
            [
                'entry_title' => 'Audit Log Transport diary 4 · Amira Farouk Keelline · Keelline',
                'happened_on' => '2026-12-05',
                'entry_body' => 'Audit Log Transport diary 4 · Amira Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4620.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.',
                'witness_name' => 'Amira Farouk Keelline',
                'public_flag' => false,
                'diary_note' => 'Audit Log Transport diary 4 · Amira Farouk Keelline · Keelline is a transport row for Keelline in Doha, Qatar. The amount on this row is 4620.00 QAR. It belongs on the Diary · Keelline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-transport-open'],
            [
                'title' => 'How Keelline opens Audit Log Transport',
                'excerpt' => 'Keelline\'s Audit Log Transport is the transport record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Keelline in Doha runs Audit Log Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-transport-monday'],
            [
                'title' => 'Audit Log Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Audit Log Transport, then Money · Keelline, then Diary · Keelline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
