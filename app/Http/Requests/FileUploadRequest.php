<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // You may want to add authorization logic here
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $maxSize = config('filesystems.upload_max_size', 10240); // 10MB default
        
        return [
            'file' => [
                'required',
                'file',
                'mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx,txt,csv',
                'max:' . $maxSize,
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'file.required' => 'Please select a file to upload',
            'file.file' => 'The uploaded file is not valid',
            'file.mimes' => 'The file must be a valid file type (jpeg, png, jpg, gif, webp, pdf, doc, docx, xls, xlsx, txt, csv)',
            'file.max' => 'The file may not be greater than ' . (config('filesystems.upload_max_size', 10240) / 1024) . 'MB',
        ];
    }
}
