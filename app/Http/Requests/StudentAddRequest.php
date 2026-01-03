<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentAddRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // default false, turn back to true
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // form validation
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1|max:120',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:m,f',
            'score' => 'required|integer|min:0|max:100',
            'image' => 'nullable|image|mimes:png,jpg,gif|max:2048',
        ];
    }

    public function messages()
    {
        return [
            // add custom error messages
            // Custom messages for 'name'
            'name.required' => 'Please enter the student\'s full name.',

            // Custom messages for 'email'
            'email.required' => 'An email address is required to register.',
            'email.email' => 'The email address must be a valid format (e.g., user@example.com).',
            'email.unique' => 'This email is already registered in our system.',

            // Custom messages for 'age'
            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be a whole number.',
            'age.min' => 'The student must be at least 1 year old.',

            // Custom messages for 'gender'
            'gender.required' => 'Please select a gender.',
            'gender.in' => 'The selected gender is invalid.',

            // Custom messages for 'score'
            'score.required' => 'A score is required.',
            'score.integer' => 'The score must be a whole number.',
            'score.min' => 'Score cannot be less than 0.',
            'score.max' => 'Score cannot exceed 100.',

            // Custom message for 'date_of_birth'
            'date_of_birth.required' => 'Please provide a date of birth.',
            'date_of_birth.date' => 'The date of birth provided is not a valid date.',

            // Custom message for 'image'
            'image.image' => 'The file uploaded must be an actual image.',
            'image.mimes' => 'We only accept PNG, JPG, and GIF images.',
            'image.max' => 'The image is too large! Please upload a file smaller than 2MB.',

        ];
    }
}
