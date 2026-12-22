<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Parse JSON strings to arrays
        $this->parseJsonFields();

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_curriculum' => 'nullable|array',
            'features' => 'nullable|array',
            'what_you_will_learn' => 'nullable|array',
            'duration' => 'nullable|string|max:255',
            'type' => 'required|in:with_subjects,without_subjects',
            'tag' => 'nullable|string|max:255',
            'tag_color' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'show_hero_section' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
            'button_text' => 'nullable|string|max:255',
            'students' => 'nullable|integer|min:0',
            'show_price' => 'nullable|boolean',
        ];

        return $rules;
    }

    protected function parseJsonFields(): void
    {
        $data = $this->all();

        if (isset($data['features']) && is_string($data['features'])) {
            $data['features'] = json_decode($data['features'], true) ?? [];
        }

        if (isset($data['what_you_will_learn']) && is_string($data['what_you_will_learn'])) {
            $data['what_you_will_learn'] = json_decode($data['what_you_will_learn'], true) ?? [];
        }

        if (isset($data['course_curriculum']) && is_string($data['course_curriculum'])) {
            $data['course_curriculum'] = json_decode($data['course_curriculum'], true) ?? [];
        }

        $this->merge($data);
    }

    protected function prepareForValidation(): void
    {
        $this->parseJsonFields();
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required.',
            'title.max' => 'Course title cannot exceed 255 characters.',
            'type.required' => 'Please select a course type.',
            'type.in' => 'Course type must be either "with subjects" or "without subjects".',
        ];
    }
}
