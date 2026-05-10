<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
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
            'id' => 'required',
            'name' => 'required',
            'phone' => 'required|string|regex:/^\+?[0-9]+$/',
            'phone2' => 'nullable|string|regex:/^\+?[0-9]+$/',
            'address' => 'nullable|string',
            'country' => 'nullable|string',
            'city' => 'nullable|string',
            'subscription_type' => 'nullable|string',
            'governorate' => 'nullable|string',
            'landline_number' => 'nullable|string',
            'email' => 'nullable|string',
            'delegate' => 'nullable|string',
            'book_number' => 'nullable|string',
            'client_color' => 'nullable|string',
            'report_color' => 'nullable|string',
            'fingerprint' => 'nullable|string',
            'classification1' => 'nullable|string',
            'classification2' => 'nullable|string',
            'classification3' => 'nullable|string',
        ];
    }
    
    public function messages(): array
    {
        return [
            'id.required' => 'حقل رقم التعريف مطلوب.',
            'name.required' => 'حقل الاسم مطلوب.',
            'phone.required' => 'حقل رقم الهاتف مطلوب.',
            'phone.string' => 'يجب أن يكون رقم الهاتف نصاً.',
            'phone.regex' => 'يجب أن يحتوي رقم الهاتف على أرقام فقط.',
            'phone2.string' => 'يجب أن يكون رقم الهاتف الثاني نصاً.',
            'phone2.regex' => 'يجب أن يحتوي رقم الهاتف الثاني على أرقام فقط.',
            'address.string' => 'يجب أن يكون العنوان نصاً.',
            'country.string' => 'يجب أن يكون اسم البلد نصاً.',
            'city.string' => 'يجب أن يكون اسم المدينة نصاً.',
            'subscription_type.string' => 'يجب أن يكون نوع الاشتراك نصاً.',
            'governorate.string' => 'يجب أن يكون اسم المحافظة نصاً.',
            'landline_number.string' => 'يجب أن يكون رقم الهاتف الأرضي نصاً.',
            'email.string' => 'يجب أن يكون البريد الإلكتروني نصاً.',
            'delegate.string' => 'يجب أن يكون اسم المندوب نصاً.',
            'book_number.string' => 'يجب أن يكون رقم الدفتر نصاً.',
            'client_color.string' => 'يجب أن يكون لون العميل نصاً.',
            'report_color.string' => 'يجب أن يكون لون التقرير نصاً.',
            'fingerprint.string' => 'يجب أن تكون البصمة نصاً.',
            'classification1.string' => 'يجب أن يكون التصنيف الأول نصاً.',
            'classification2.string' => 'يجب أن يكون التصنيف الثاني نصاً.',
            'classification3.string' => 'يجب أن يكون التصنيف الثالث نصاً.',
        ];
    }
    
}