<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of POST /courts and POST /authors/{author}/courts.
 */
class StoreCourtRequest extends BaseCourtRequest
{
    /**
     * Who may send this request is decided by CourtPolicy,
     * so this class always allows it.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a court (deny by default).
     */
    public function rules(): array
    {
        // Where the author id comes from: the body on /courts,
        // or the URL (merged into "author" below) on /authors/{author}/courts
        $authorIdAttr = $this->routeIs('courts.store')
            ? 'data.relationships.author.data.id'
            : 'author';

        $user = $this->user();
        $authorRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string',
            'data.attributes.sport' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:available,closed,maintenance',
            // Default: the author must be the logged-in user
            $authorIdAttr => $authorRule . '|size:' . $user->id,
        ];

        // Only the broad ability lifts the restriction (managers)
        if ($user->tokenCan(Abilities::CreateCourt)) {
            $rules[$authorIdAttr] = $authorRule;
        }

        return $rules;
    }

    /**
     * Runs before validation. On /authors/{author}/courts the author id is in the URL,
     * so we copy it into an "author" field that the rules above can validate.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('authors.courts.store')) {
            $this->merge([
                'author' => $this->route('author')->getKey(),
            ]);
        }
    }
}