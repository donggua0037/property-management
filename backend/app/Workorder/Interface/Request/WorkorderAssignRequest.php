<?php

declare(strict_types=1);

namespace App\Workorder\Interface\Request;

use Hyperf\Validation\Request\FormRequest;

class WorkorderAssignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workorder_id' => 'required|integer|min:1',
            'assignee_id' => 'required|integer|min:1',
            'remark' => 'nullable|string|max:500',
        ];
    }
}
