<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hospital_number' => ['required', 'string', 'min:1'],
            'case_number' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
            'first_name' => ['nullable', 'string'],
            'middle_name' => ['nullable', 'string'],
            'suffix' => ['nullable', 'string'],
            'age' => ['nullable', 'string'],
            'sex' => ['nullable', 'string'],
            'civil_status' => ['nullable', 'string'],
            'ward_room' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'string'],
            'birth_date_card' => ['nullable', 'string'],
            'birth_place' => ['nullable', 'string'],
            'nationality' => ['nullable', 'string'],
            'religion' => ['nullable', 'string'],
            'spouse_name' => ['nullable', 'string'],
            'father_name' => ['nullable', 'string'],
            'father_address' => ['nullable', 'string'],
            'father_occupation' => ['nullable', 'string'],
            'mother_name' => ['nullable', 'string'],
            'mother_address' => ['nullable', 'string'],
            'mother_occupation' => ['nullable', 'string'],
            'address_street' => ['nullable', 'string'],
            'address_barangay' => ['nullable', 'string'],
            'address_city' => ['nullable', 'string'],
            'address_province' => ['nullable', 'string'],
            'permanent_address' => ['nullable', 'string'],
            'contact_number' => ['nullable', 'string'],
            'id_presented' => ['nullable', 'string'],
            'occupation' => ['nullable', 'string'],
            'employer_name' => ['nullable', 'string'],
            'employer_address' => ['nullable', 'string'],
            'employer_contact' => ['nullable', 'string'],
            'health_insurance' => ['nullable', 'string'],
            'informant_name' => ['nullable', 'string'],
            'informant_relation' => ['nullable', 'string'],
            'informant_address' => ['nullable', 'string'],
            'for_admission_date' => ['nullable', 'string'],
            'for_admission_time' => ['nullable', 'string'],
            'for_admission_ward' => ['nullable', 'string'],
            'for_admission_remarks' => ['nullable', 'string'],
            'for_admission_diagnosis' => ['nullable', 'string'],
            'for_admission_rod' => ['nullable', 'string'],
            'for_admission_consultant' => ['nullable', 'string'],
            'for_admission_er_nurse' => ['nullable', 'string'],
            'admitting_staff' => ['nullable', 'string'],
            'admission_date' => ['nullable', 'string'],
            'stretcher_location' => ['nullable', 'string'],
            'hospital_address' => ['nullable', 'string'],
            'guardian' => ['nullable', 'string'],
        ];
    }
}
