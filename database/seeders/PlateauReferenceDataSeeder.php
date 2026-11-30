<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkingDay;
use App\Models\SystemSetting;
use Carbon\Carbon;

class PlateauReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Plateau State LGAs in System Settings
        $lgas = [
            'Barkin Ladi', 'Bassa', 'Bokkos', 'Jos East', 'Jos North', 'Jos South',
            'Kanam', 'Kanke', 'Langtang North', 'Langtang South', 'Mangu',
            'Mikang', 'Pankshin', "Qua'an Pan", 'Riyom', 'Shendam', 'Wase'
        ];
        SystemSetting::set('plateau_lgas', json_encode($lgas), 'geography', 'List of official 17 Local Government Areas in Plateau State');

        // 2. Investment Sectors
        $sectors = [
            ['name' => 'Telecommunications & Digital Infrastructure', 'slug' => 'telecoms', 'code' => 'TEL'],
            ['name' => 'Power & Renewable Energy', 'slug' => 'power-energy', 'code' => 'PWR'],
            ['name' => 'Transportation, Roads & Logistics', 'slug' => 'transport', 'code' => 'TRN'],
            ['name' => 'Agriculture & Agro-Industrial Processing', 'slug' => 'agriculture', 'code' => 'AGR'],
            ['name' => 'Water Supply & Sanitation Infrastructure', 'slug' => 'water', 'code' => 'WTR'],
            ['name' => 'Solid Minerals & Beneficiation', 'slug' => 'mining', 'code' => 'MIN'],
            ['name' => 'Tourism, Hospitality & Heritage', 'slug' => 'tourism', 'code' => 'TRM'],
            ['name' => 'Urban Furniture & Real Estate Infrastructure', 'slug' => 'urban-dev', 'code' => 'URB'],
        ];
        SystemSetting::set('plateau_sectors', json_encode($sectors), 'economy', 'Key priority investment sectors for Plateau State');

        // 3. Operational working days and holidays calendar for 2026/2027
        $startDate = Carbon::create(2026, 1, 1);
        $endDate = Carbon::create(2027, 12, 31);

        $holidays = [
            '2026-01-01' => "New Year's Day",
            '2026-03-20' => "Eid-el-Fitr (Estimated)",
            '2026-04-03' => "Good Friday",
            '2026-04-06' => "Easter Monday",
            '2026-05-01' => "Workers' Day",
            '2026-05-27' => "Eid-el-Kabir (Estimated)",
            '2026-06-12' => "Democracy Day",
            '2026-08-25' => "Eid-el-Maulud (Estimated)",
            '2026-10-01' => "National Independence Day",
            '2026-12-25' => "Christmas Day",
            '2026-12-26' => "Boxing Day",
            '2027-01-01' => "New Year's Day",
        ];

        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            $dateStr = $current->toDateString();
            $isWeekend = $current->isWeekend();
            $isHoliday = isset($holidays[$dateStr]);
            $holidayName = $holidays[$dateStr] ?? null;

            WorkingDay::firstOrCreate(
                ['date' => $dateStr],
                [
                    'is_holiday' => $isHoliday,
                    'holiday_name' => $holidayName,
                    'is_weekend' => $isWeekend,
                    'notes' => $isHoliday ? "Official Holiday: $holidayName" : ($isWeekend ? "Weekend" : "Official Working Day"),
                ]
            );

            $current->addDay();
        }

        // 4. Default System Settings
        SystemSetting::set('sla_hours_start', '08:00', 'sla', 'Standard office inspection and intake start hour');
        SystemSetting::set('sla_hours_end', '16:00', 'sla', 'Standard office inspection and intake closing hour');
        SystemSetting::set('default_sla_working_days', '5', 'sla', 'Service Level Agreement target in working days for complete applications');
        SystemSetting::set('agency_name', 'Plateau State Infrastructure Promotion and Regulatory Agency', 'institutional', 'Official Agency Name');
        SystemSetting::set('agency_acronym', 'PIPRA', 'institutional', 'Agency Short Name');
        SystemSetting::set('contact_email', 'info@pipra.plateaustate.gov.ng', 'contact', 'Public enquiries email');
        SystemSetting::set('contact_phone', '+234 803 123 4567', 'contact', 'Public enquiries telephone line');
        SystemSetting::set('physical_address', 'PIPRA Headquarters, Governor\'s Office Complex, Little Rayfield, Jos, Plateau State, Nigeria', 'contact', 'Physical Headquarters Address');
        SystemSetting::set('payment_mode', 'sandbox_manual', 'finance', 'Current payment integration mode: sandbox_manual, bank_transfer, remita');
    }
}
