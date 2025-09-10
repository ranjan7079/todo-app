<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class TaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() :bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'status' => 'in:pending,completed,overdue',
            'user_id' => 'exists:users,id',

        ];

    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a task title.',
            'title.max' => 'Task title should not exceed 255 characters.',
            'due_date.required' => 'Please provide a due date.',
            'due_date.date' => 'Please provide a valid date for due date.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.',
        ];
    }
}
