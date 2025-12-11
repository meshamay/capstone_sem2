<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Change this authorization logic based on your system.
        // If only logged-in users can request documents, you might check Auth::check().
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
            // Ensure you include ALL fields from your document request form here!
            'document_type' => ['required', 'string', 'max:50'],
            'purpose' => ['nullable', 'string', 'max:255'],
            
            // This is the new field rule:
            'length_of_residency' => ['required', 'string', 'max:100'], 

            // Add other fields (e.g., resident_id, contact_number, etc.) here
        ];
    }
}