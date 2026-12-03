<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LeadTrackerRealEstateRecord;
use App\Models\LeadTrackerRealEstateParty;
use App\Models\LeadTrackerRealEstateCash;
use App\Models\LeadTrackerRealEstateCrew;
use App\Models\LeadTrackerRealEstateSupply;
use App\Models\LeadTrackerRealEstateDiary;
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
                'name' => 'Brighttable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000406',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lead-tracker-real-estate.test'],
            [
                'name' => 'Hana Suzuki Brighttable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000004061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@lead-tracker-real-estate.test'],
            [
                'name' => 'Kenji Sato Brighttable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000004062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brighttable',
            'legal_name' => 'Brighttable Lead Tracker Real Estate',
            'tagline' => 'Lead Tracker Real Estate in Taipei',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '506 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000406',
            'company_email' => 'hello@lead-tracker-real-estate.test',
            'whatsapp' => '88600000406',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'BRIG-0406',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LeadTrackerRealEstateRecord::query()->updateOrCreate(
            ['property_code' => 'Lead Tracker Real Estate record 1 · Hana Suzuki Brighttable · Brighttable'],
            [
                'property_code' => 'Lead Tracker Real Estate record 1 · Hana Suzuki Brighttable · Brighttable',
                'address_line' => 'Taipei Address 1',
                'agent_name' => 'Hana Suzuki Brighttable',
                'opened_on' => '2026-12-02',
                'quantity_count' => 48,
                'condition_note' => 'Lead Tracker Real Estate record 1 · Hana Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2954.00 TWD. It belongs on the Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateRecord::query()->updateOrCreate(
            ['property_code' => 'Lead Tracker Real Estate record 2 · Kenji Sato Brighttable · Brighttable'],
            [
                'property_code' => 'Lead Tracker Real Estate record 2 · Kenji Sato Brighttable · Brighttable',
                'address_line' => 'Taipei Address 2',
                'agent_name' => 'Kenji Sato Brighttable',
                'opened_on' => '2026-12-03',
                'quantity_count' => 53,
                'condition_note' => 'Lead Tracker Real Estate record 2 · Kenji Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2978.00 TWD. It belongs on the Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateRecord::query()->updateOrCreate(
            ['property_code' => 'Lead Tracker Real Estate record 3 · Mei Suzuki Brighttable · Brighttable'],
            [
                'property_code' => 'Lead Tracker Real Estate record 3 · Mei Suzuki Brighttable · Brighttable',
                'address_line' => 'Taipei Address 3',
                'agent_name' => 'Mei Suzuki Brighttable',
                'opened_on' => '2026-12-04',
                'quantity_count' => 58,
                'condition_note' => 'Lead Tracker Real Estate record 3 · Mei Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3002.00 TWD. It belongs on the Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateRecord::query()->updateOrCreate(
            ['property_code' => 'Lead Tracker Real Estate record 4 · Sora Sato Brighttable · Brighttable'],
            [
                'property_code' => 'Lead Tracker Real Estate record 4 · Sora Sato Brighttable · Brighttable',
                'address_line' => 'Taipei Address 4',
                'agent_name' => 'Sora Sato Brighttable',
                'opened_on' => '2026-12-05',
                'quantity_count' => 63,
                'condition_note' => 'Lead Tracker Real Estate record 4 · Sora Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3026.00 TWD. It belongs on the Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateParty::query()->updateOrCreate(
            ['account_name' => 'Lead Tracker Real Estate party 1 · Minh Suzuki Brighttable · Brighttable'],
            [
                'account_name' => 'Lead Tracker Real Estate party 1 · Minh Suzuki Brighttable · Brighttable',
                'contact_name' => 'Minh Suzuki Brighttable',
                'since_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'money_amount' => 2965.00,
                'condition_note' => 'Lead Tracker Real Estate party 1 · Minh Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2965.00 TWD. It belongs on the Accounts · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateParty::query()->updateOrCreate(
            ['account_name' => 'Lead Tracker Real Estate party 2 · Aya Sato Brighttable · Brighttable'],
            [
                'account_name' => 'Lead Tracker Real Estate party 2 · Aya Sato Brighttable · Brighttable',
                'contact_name' => 'Aya Sato Brighttable',
                'since_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'money_amount' => 2989.00,
                'condition_note' => 'Lead Tracker Real Estate party 2 · Aya Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2989.00 TWD. It belongs on the Accounts · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateParty::query()->updateOrCreate(
            ['account_name' => 'Lead Tracker Real Estate party 3 · Wei Suzuki Brighttable · Brighttable'],
            [
                'account_name' => 'Lead Tracker Real Estate party 3 · Wei Suzuki Brighttable · Brighttable',
                'contact_name' => 'Wei Suzuki Brighttable',
                'since_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'money_amount' => 3013.00,
                'condition_note' => 'Lead Tracker Real Estate party 3 · Wei Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3013.00 TWD. It belongs on the Accounts · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateParty::query()->updateOrCreate(
            ['account_name' => 'Lead Tracker Real Estate party 4 · Haruto Sato Brighttable · Brighttable'],
            [
                'account_name' => 'Lead Tracker Real Estate party 4 · Haruto Sato Brighttable · Brighttable',
                'contact_name' => 'Haruto Sato Brighttable',
                'since_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'money_amount' => 3037.00,
                'condition_note' => 'Lead Tracker Real Estate party 4 · Haruto Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3037.00 TWD. It belongs on the Accounts · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateCash::query()->updateOrCreate(
            ['reference_code' => 'Lead Tracker Real Estate cash 1 · Linh Suzuki Brighttable · Brighttable'],
            [
                'reference_code' => 'Lead Tracker Real Estate cash 1 · Linh Suzuki Brighttable · Brighttable',
                'approved_flag' => true,
                'money_note' => 'Lead Tracker Real Estate cash 1 · Linh Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2976.00 TWD. It belongs on the Money · Brighttable book and is not reused by another application.',
                'net_amount' => 2976.00,
                'tax_amount' => 2976.00,
                'paid_amount' => 2976.00
            ]
        );
        LeadTrackerRealEstateCash::query()->updateOrCreate(
            ['reference_code' => 'Lead Tracker Real Estate cash 2 · Jiwoo Sato Brighttable · Brighttable'],
            [
                'reference_code' => 'Lead Tracker Real Estate cash 2 · Jiwoo Sato Brighttable · Brighttable',
                'approved_flag' => false,
                'money_note' => 'Lead Tracker Real Estate cash 2 · Jiwoo Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3000.00 TWD. It belongs on the Money · Brighttable book and is not reused by another application.',
                'net_amount' => 3000.00,
                'tax_amount' => 3000.00,
                'paid_amount' => 3000.00
            ]
        );
        LeadTrackerRealEstateCash::query()->updateOrCreate(
            ['reference_code' => 'Lead Tracker Real Estate cash 3 · An Suzuki Brighttable · Brighttable'],
            [
                'reference_code' => 'Lead Tracker Real Estate cash 3 · An Suzuki Brighttable · Brighttable',
                'approved_flag' => true,
                'money_note' => 'Lead Tracker Real Estate cash 3 · An Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3024.00 TWD. It belongs on the Money · Brighttable book and is not reused by another application.',
                'net_amount' => 3024.00,
                'tax_amount' => 3024.00,
                'paid_amount' => 3024.00
            ]
        );
        LeadTrackerRealEstateCash::query()->updateOrCreate(
            ['reference_code' => 'Lead Tracker Real Estate cash 4 · Riku Sato Brighttable · Brighttable'],
            [
                'reference_code' => 'Lead Tracker Real Estate cash 4 · Riku Sato Brighttable · Brighttable',
                'approved_flag' => false,
                'money_note' => 'Lead Tracker Real Estate cash 4 · Riku Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3048.00 TWD. It belongs on the Money · Brighttable book and is not reused by another application.',
                'net_amount' => 3048.00,
                'tax_amount' => 3048.00,
                'paid_amount' => 3048.00
            ]
        );
        LeadTrackerRealEstateCrew::query()->updateOrCreate(
            ['phone_no' => 'Lead Tracker Real Estate crew 1 · Hana Suzuki Brighttable · Brighttable'],
            [
                'phone_no' => 'Lead Tracker Real Estate crew 1 · Hana Suzuki Brighttable · Brighttable',
                'hired_on' => '2026-12-02',
                'skill_name' => 'Hana Suzuki Brighttable',
                'crew_note' => 'Lead Tracker Real Estate crew 1 · Hana Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2987.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.',
                'emergency_name' => 'Hana Suzuki Brighttable',
                'language_name' => 'Hana Suzuki Brighttable'
            ]
        );
        LeadTrackerRealEstateCrew::query()->updateOrCreate(
            ['phone_no' => 'Lead Tracker Real Estate crew 2 · Kenji Sato Brighttable · Brighttable'],
            [
                'phone_no' => 'Lead Tracker Real Estate crew 2 · Kenji Sato Brighttable · Brighttable',
                'hired_on' => '2026-12-03',
                'skill_name' => 'Kenji Sato Brighttable',
                'crew_note' => 'Lead Tracker Real Estate crew 2 · Kenji Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3011.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.',
                'emergency_name' => 'Kenji Sato Brighttable',
                'language_name' => 'Kenji Sato Brighttable'
            ]
        );
        LeadTrackerRealEstateCrew::query()->updateOrCreate(
            ['phone_no' => 'Lead Tracker Real Estate crew 3 · Mei Suzuki Brighttable · Brighttable'],
            [
                'phone_no' => 'Lead Tracker Real Estate crew 3 · Mei Suzuki Brighttable · Brighttable',
                'hired_on' => '2026-12-04',
                'skill_name' => 'Mei Suzuki Brighttable',
                'crew_note' => 'Lead Tracker Real Estate crew 3 · Mei Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3035.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.',
                'emergency_name' => 'Mei Suzuki Brighttable',
                'language_name' => 'Mei Suzuki Brighttable'
            ]
        );
        LeadTrackerRealEstateCrew::query()->updateOrCreate(
            ['phone_no' => 'Lead Tracker Real Estate crew 4 · Sora Sato Brighttable · Brighttable'],
            [
                'phone_no' => 'Lead Tracker Real Estate crew 4 · Sora Sato Brighttable · Brighttable',
                'hired_on' => '2026-12-05',
                'skill_name' => 'Sora Sato Brighttable',
                'crew_note' => 'Lead Tracker Real Estate crew 4 · Sora Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3059.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.',
                'emergency_name' => 'Sora Sato Brighttable',
                'language_name' => 'Sora Sato Brighttable'
            ]
        );
        LeadTrackerRealEstateSupply::query()->updateOrCreate(
            ['currency_code' => 'Lead Tracker Real Estate supply 1 · Minh Suzuki Brighttable · Brighttable'],
            [
                'currency_code' => 'Lead Tracker Real Estate supply 1 · Minh Suzuki Brighttable · Brighttable',
                'last_cost' => 2998.00,
                'next_delivery' => '2026-12-02',
                'contract_until' => '2026-12-02',
                'quality_ok' => true,
                'supply_note' => 'Lead Tracker Real Estate supply 1 · Minh Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 2998.00 TWD. It belongs on the Suppliers · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateSupply::query()->updateOrCreate(
            ['currency_code' => 'Lead Tracker Real Estate supply 2 · Aya Sato Brighttable · Brighttable'],
            [
                'currency_code' => 'Lead Tracker Real Estate supply 2 · Aya Sato Brighttable · Brighttable',
                'last_cost' => 3022.00,
                'next_delivery' => '2026-12-03',
                'contract_until' => '2026-12-03',
                'quality_ok' => false,
                'supply_note' => 'Lead Tracker Real Estate supply 2 · Aya Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3022.00 TWD. It belongs on the Suppliers · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateSupply::query()->updateOrCreate(
            ['currency_code' => 'Lead Tracker Real Estate supply 3 · Wei Suzuki Brighttable · Brighttable'],
            [
                'currency_code' => 'Lead Tracker Real Estate supply 3 · Wei Suzuki Brighttable · Brighttable',
                'last_cost' => 3046.00,
                'next_delivery' => '2026-12-04',
                'contract_until' => '2026-12-04',
                'quality_ok' => true,
                'supply_note' => 'Lead Tracker Real Estate supply 3 · Wei Suzuki Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3046.00 TWD. It belongs on the Suppliers · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateSupply::query()->updateOrCreate(
            ['currency_code' => 'Lead Tracker Real Estate supply 4 · Haruto Sato Brighttable · Brighttable'],
            [
                'currency_code' => 'Lead Tracker Real Estate supply 4 · Haruto Sato Brighttable · Brighttable',
                'last_cost' => 3070.00,
                'next_delivery' => '2026-12-05',
                'contract_until' => '2026-12-05',
                'quality_ok' => false,
                'supply_note' => 'Lead Tracker Real Estate supply 4 · Haruto Sato Brighttable · Brighttable is a real estate row for Brighttable in Taipei, Taiwan. The amount on this row is 3070.00 TWD. It belongs on the Suppliers · Lead Tracker Real Estate book and is not reused by another application.'
            ]
        );
        LeadTrackerRealEstateDiary::query()->updateOrCreate(
            ['location_name' => 'Lead Tracker Real Estate diary 1 · Linh Suzuki Brighttable · Brighttable'],
            [
                'location_name' => 'Lead Tracker Real Estate diary 1 · Linh Suzuki Brighttable · Brighttable',
                'attachment_ref' => 'Taipei File reference 1',
                'minutes_spent' => 48,
                'cost_impact' => 3009.00,
                'public_flag' => true,
                'next_step' => 'Taipei Next step 1'
            ]
        );
        LeadTrackerRealEstateDiary::query()->updateOrCreate(
            ['location_name' => 'Lead Tracker Real Estate diary 2 · Jiwoo Sato Brighttable · Brighttable'],
            [
                'location_name' => 'Lead Tracker Real Estate diary 2 · Jiwoo Sato Brighttable · Brighttable',
                'attachment_ref' => 'Taipei File reference 2',
                'minutes_spent' => 53,
                'cost_impact' => 3033.00,
                'public_flag' => false,
                'next_step' => 'Taipei Next step 2'
            ]
        );
        LeadTrackerRealEstateDiary::query()->updateOrCreate(
            ['location_name' => 'Lead Tracker Real Estate diary 3 · An Suzuki Brighttable · Brighttable'],
            [
                'location_name' => 'Lead Tracker Real Estate diary 3 · An Suzuki Brighttable · Brighttable',
                'attachment_ref' => 'Taipei File reference 3',
                'minutes_spent' => 58,
                'cost_impact' => 3057.00,
                'public_flag' => true,
                'next_step' => 'Taipei Next step 3'
            ]
        );
        LeadTrackerRealEstateDiary::query()->updateOrCreate(
            ['location_name' => 'Lead Tracker Real Estate diary 4 · Riku Sato Brighttable · Brighttable'],
            [
                'location_name' => 'Lead Tracker Real Estate diary 4 · Riku Sato Brighttable · Brighttable',
                'attachment_ref' => 'Taipei File reference 4',
                'minutes_spent' => 63,
                'cost_impact' => 3081.00,
                'public_flag' => false,
                'next_step' => 'Taipei Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'lead-tracker-real-estate-open'],
            [
                'title' => 'How Brighttable opens Lead Tracker Real Estate',
                'excerpt' => 'Taipei is where Brighttable put Lead Tracker Real Estate. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Brighttable in Taipei runs Lead Tracker Real Estate from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'lead-tracker-real-estate-monday'],
            [
                'title' => 'Lead Tracker Real Estate Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Lead Tracker Real Estate, then Money · Brighttable, then Diary · Brighttable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
