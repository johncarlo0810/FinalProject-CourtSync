<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of PUT /courts/{court}: every field is required.
 */
class ReplaceCourtRequest extends BaseCourtRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * PUT replaces the whole resource, so nothing may be missing.
     */
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string',
            'data.attributes.sport' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:available,closed,maintenance',
            'data.relationships' => 'required|array',
            'data.relationships.author' => 'required|array',
            'data.relationships.author.data' => 'required|array',
            'data.relationships.author.data.id' => 'required|integer|exists:users,id',
        ];
    }
}