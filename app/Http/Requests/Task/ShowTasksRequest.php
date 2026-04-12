<?php

namespace App\Http\Requests\Task;

use App\Enums\Order;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowTasksRequest extends FormRequest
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
            "order"            => Rule::enum(Order::class),
            "filters.status.*" => Rule::enum(TaskStatus::class),
            "query"            => Rule::string(),
        ];
    }
}
