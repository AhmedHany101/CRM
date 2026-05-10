<?php

namespace App\Http\Requests\Accounts;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccount extends FormRequest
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
            'name' => 'required',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'type' => 'required',
            // 'national_id' => 'nullable|string',
            // 'address' => 'nullable|string',
            // 'phone1' => 'nullable|string',
            // 'phone2' => 'nullable|string',
            // 'files' => 'nullable|array',
            // 'filename' => 'nullable|array',

            // 'files.*' => 'nullable|file|mimes:pdf,xls,xlsx,doc,png,jpg,jpeg,docx,csv|max:307200',
            // 'salary' => 'nullable|numeric',
            'add' => 'nullable|numeric',
            'edite' => 'nullable|numeric',
            'delete' => 'nullable|numeric',
            // 'date_of_work'=>'nullable|date',
        ];
    }
    
    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'username.required' => 'حقل اسم المستخدم مطلوب.',
            'username.string' => 'اسم المستخدم يجب أن يكون نصًا.',
            'username.max' => 'اسم المستخدم يجب ألا يتجاوز 255 حرفًا.',
            'username.unique' => 'اسم المستخدم مسجل بالفعل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.string' => 'كلمة المرور يجب أن تكون نصًا.',
            'password.min' => 'كلمة المرور يجب أن تحتوي على 6 أحرف على الأقل.',
            'type.required' => 'نوع المستخدم مطلوب.',
            // 'national_id.string' => 'الرقم القومي يجب أن يكون نصًا.',
            // 'address.string' => 'العنوان يجب أن يكون نصًا.',
            // 'phone1.string' => 'رقم الهاتف الأول يجب أن يكون نصًا.',
            // 'phone2.string' => 'رقم الهاتف الثاني يجب أن يكون نصًا.',
            // 'file.*.file' => 'يجب أن يكون الملف صالحًا.',
            // 'file.*.mimes' => 'يجب أن يكون الملف من الأنواع التالية: pdf, xls, xlsx, doc, png, jpg, jpeg, docx, csv.',
            // 'file.*.max' => 'حجم الملف يجب ألا يتجاوز 300 ميجابايت.',
            // 'salary.numeric' => 'الراتب يجب أن يكون رقمًا.',
            // 'date_of_work' => 'الحقل يجب ان يكون تاريخ',
        ];
    }
    
}
