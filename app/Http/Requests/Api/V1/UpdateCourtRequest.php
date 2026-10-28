<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of PATCH /courts/{court}: only the fields sent are checked.
 */
class UpdateCourtRequest extends BaseCourtRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a court. "sometimes" means:
     * validate the field only when it was sent.
     */
    public function rules(): array
    {
        return [
            'data.attributes.name' => 'sometimes|string',
            'data.attributes.sport' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:available,closed,maintenance',
            'data.relationships.author.data.id' => 'sometimes|integer|exists:users,id',
        ];
    }
}