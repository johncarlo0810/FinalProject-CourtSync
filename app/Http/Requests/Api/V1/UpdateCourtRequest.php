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
     * Validation rules for updating a court (deny by default).
     * Null-safe so Scribe can read the rules while no user is logged in.
     */
    public function rules(): array
    {
        $rules = [
            'data.attributes.name' => 'sometimes|string',
            'data.attributes.sport' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:available,closed,maintenance',
            // Default: nobody may change the author
            'data.relationships.author.data.id' => 'prohibited',
        ];

        // Only the broad ability lifts the restriction (managers)
        if ($this->user()?->tokenCan(Abilities::UpdateCourt)) {
            $rules['data.relationships.author.data.id'] = 'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}