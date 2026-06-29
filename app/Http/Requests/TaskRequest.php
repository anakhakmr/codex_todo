<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Task;

class TaskRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'category' => ['required', Rule::in(Task::categories())],
            'priority' => ['required', Rule::in(Task::priorities())],
            'due_date' => ['nullable', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => $this->input('category', 'none'),
            'priority' => $this->input('priority', 'medium'),
            'notes' => $this->filled('notes') ? $this->input('notes') : null,
            'due_date' => $this->filled('due_date') ? $this->input('due_date') : null,
        ]);
    }
}
