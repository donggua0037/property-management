<?php

declare(strict_types=1);

namespace App\Workorder\Interface\Request;

use Hyperf\Validation\Request\FormRequest;

class WorkorderCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'nullable|string|in:repair,report',
            'priority' => 'nullable|string|in:LOW,NORMAL,HIGH,URGENT',
            'location' => 'nullable|string|max:255',
            'project_id' => 'required|integer|min:1',
        ];
    }
}
