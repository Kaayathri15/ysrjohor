<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Volunteer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VolunteersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Volunteer::with('preference')
            ->get()
            ->map(function (Volunteer $v): array {
                return [
                    // ===== BASIC INFO =====
                    'Name' => $v->name,
                    'Email' => $v->email,
                    'Gender' => $v->gender,
                    'Phone' => $v->phone_no,
                    'Availability' => $v->availability,

                    // ===== ADDRESS =====
                    'Address' => $v->address_1,

                    'Postcode' => $v->postcode,
                    'District' => $v->district,

                    // ===== HEALTH =====
                    'Has Disability' => $v->has_physical_disability ? 'Yes' : 'No',
                    'Disability Details' => $v->disability_details ?? '',

                    // ===== EMPLOYMENT =====
                    'Employment Status' => $v->employment_status,
                    'Other Employment' => $v->other_employment_status ?? '',
                    'Job Title' => $v->job_title ?? '',
                    'Company' => $v->company ?? '',

                    // ===== EMERGENCY =====
                    'Emergency Name' => $v->emergency_name,
                    'Emergency Phone' => $v->emergency_phone,
                    'Emergency Relationship' => $v->emergency_relationship,

                    // ===== PREFERENCES =====
                    'Areas of Interest' => isset($v->preference?->areas_of_interest)
                        ? implode(', ', $v->preference->areas_of_interest)
                        : '',

                    'Other Interests' => $v->preference->other_interests ?? '',

                    'Skills' => isset($v->preference?->skills)
                        ? implode(', ', $v->preference->skills)
                        : '',

                    'Other Skills' => $v->preference->other_skills ?? '',

                    // ===== STATUS =====
                    'Status' => $v->status,

                    // ===== TIMESTAMP =====
                    'Created At' => $v->created_at?->format('Y-m-d H:i:s'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Gender',
            'Phone',
            'Availability',
            'Address',

            'Postcode',
            'District',
            'Has Disability',
            'Disability Details',
            'Employment Status',
            'Other Employment',
            'Job Title',
            'Company',
            'Emergency Name',
            'Emergency Phone',
            'Emergency Relationship',
            'Areas of Interest',
            'Other Interests',
            'Skills',
            'Other Skills',
            'Status',
            'Created At',
        ];
    }
}