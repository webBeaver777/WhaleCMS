<?php

namespace App\Http\Requests\FAQ;

use App\Http\Requests\AbstractAdminRequest;

class UpdateFaqItemOrderRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->faq()->isAllowFaqEdit($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'exists:faq_items,id'],
            'items.*.sort_order' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'items.required' => 'No items provided for ordering',
            'items.array' => 'Invalid items format',
            'items.min' => 'At least one item must be provided',
            'items.*.id.required' => 'Item ID is required',
            'items.*.id.integer' => 'Item ID must be an integer',
            'items.*.id.exists' => 'One or more items do not exist',
            'items.*.sort_order.required' => 'Sort order is required for all items',
            'items.*.sort_order.integer' => 'Sort order must be an integer',
            'items.*.sort_order.min' => 'Sort order cannot be negative',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Убедимся, что все значения sort_order являются числами
        if ($this->has('items')) {
            $items = $this->input('items');

            foreach ($items as &$item) {
                if (isset($item['sort_order'])) {
                    $item['sort_order'] = (int)$item['sort_order'];
                }
                if (isset($item['id'])) {
                    $item['id'] = (int)$item['id'];
                }
            }

            $this->merge(['items' => $items]);
        }
    }
}
