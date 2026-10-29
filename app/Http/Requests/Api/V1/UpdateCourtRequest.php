<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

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
     * Validation rules for updating a court.
     */
    public function rules(): array
    {
        $rules = [
            'data.attributes.name' => 'sometimes|string',
            'data.attributes.sport' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:available,closed,maintenance',
            'data.relationships.author.data.id' => 'sometimes|integer|exists:users,id',
        ];

        // Users who may only update their own courts cannot change the author
        if ($this->user()->tokenCan(Abilities::UpdateOwnCourt)) {
            $rules['data.relationships.author.data.id'] = 'prohibited';
        }

        return $rules;
    }
}