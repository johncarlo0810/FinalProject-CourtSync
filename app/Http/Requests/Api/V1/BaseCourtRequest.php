<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared by every court request (store, replace, update).
 */
class BaseCourtRequest extends FormRequest
{
    /**
     * Converts the nested JSON:API payload into database columns.
     * Only keys that were actually sent are returned, which is what makes PATCH work.
     *
     * Example: data.attributes.name  ->  name
     */
    public function mappedAttributes(array $otherAttributes = []): array
    {
        // JSON path in the request  =>  column in the courts table
        $attributeMap = array_merge([
            'data.attributes.name' => 'name',
            'data.attributes.sport' => 'sport',
            'data.attributes.description' => 'description',
            'data.attributes.status' => 'status',
            'data.relationships.author.data.id' => 'user_id',
        ], $otherAttributes);

        $attributesToUpdate = [];

        foreach ($attributeMap as $key => $attribute) {
            // Keep the value only if the client sent that field
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }

        return $attributesToUpdate;
    }

    /**
     * Custom validation messages. The key format is "field.rule".
     */
    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'The data.attributes.status value is invalid. Please use available, closed, or maintenance.',
        ];
    }
}