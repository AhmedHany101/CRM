<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeUpdate extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id'=>'required|exists:employees,id',
            'name' => 'required',
            'phone1' => 'required|string|regex:/^\+?[0-9]+$/',
            'phone2' => 'nullable|string|regex:/^\+?[0-9]+$/',
            'phone3' => 'nullable|string|regex:/^\+?[0-9]+$/',
            'address1' => 'nullable',
            'address2' => 'nullable',
            'address3' => 'nullable',
            'email' => 'nullable',
            'city' => 'nullable',
            'country' => 'nullable',
            'birth' => 'nullable',
            'age' => 'nullable',
            'job_title' => 'nullable',
            'gender' => 'nullable',
            'job_date' => 'nullable',
            'marital_status' => 'nullable',
            'no_children' => 'nullable',
            'qualification' => 'nullable',
            'specialization_id' => 'nullable',
            'user_id' => 'nullable',           
            'files' => 'nullable|array',
            'filename' => 'nullable|array',
            'files.*' => 'nullable|file|mimes:pdf,xls,xlsx,doc,png,jpg,jpeg,docx,csv|max:307200',
            'salary' => 'nullable|numeric',
            'cost_per_day' => 'nullable|numeric',
            'cost_per_hour' => 'nullable|numeric',
            'bons_hour' => 'nullable|numeric',
            'discount_hour' => 'nullable|numeric',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'phone1.required' => 'حقل الهاتف الأول مطلوب.',
            'phone1.string' => 'يجب أن يكون الهاتف الأول نصًا.',
            'phone1.regex' => 'يجب أن يكون الهاتف الأول رقمًا صحيحًا ويمكن أن يبدأ بعلامة +.',
            'phone2.string' => 'يجب أن يكون الهاتف الثاني نصًا.',
            'phone2.regex' => 'يجب أن يكون الهاتف الثاني رقمًا صحيحًا ويمكن أن يبدأ بعلامة +.',
            'phone3.string' => 'يجب أن يكون الهاتف الثالث نصًا.',
            'phone3.regex' => 'يجب أن يكون الهاتف الثالث رقمًا صحيحًا ويمكن أن يبدأ بعلامة +.',
    
            'files.array' => 'يجب أن تكون الملفات في شكل مصفوفة.',
            'filename.array' => 'يجب أن تكون أسماء الملفات في شكل مصفوفة.',
            'files.*.file' => 'يجب أن يكون كل ملف مرفق صالحًا.',
            'files.*.mimes' => 'يجب أن يكون نوع الملف أحد الأنواع التالية: pdf, xls, xlsx, doc, png, jpg, jpeg, docx, csv.',
            'files.*.max' => 'يجب ألا يتجاوز حجم الملف 300 ميجابايت.',
    
            'salary.numeric' => 'يجب أن يكون الراتب رقمًا.',
            'cost_per_day.numeric' => 'يجب أن تكون تكلفة اليوم رقمًا.',
            'cost_per_hour.numeric' => 'يجب أن تكون تكلفة الساعة رقمًا.',
            'bons_hour.numeric' => 'يجب أن يكون المكافأة لكل ساعة رقمًا.',
            'discount_hour.numeric' => 'يجب أن يكون الخصم لكل ساعة رقمًا.',
        ];
    }
}
