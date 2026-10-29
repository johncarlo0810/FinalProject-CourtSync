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
     * Validation rules for creating a court.
     */
    public function rules(): array
    {
        // Where the author id comes from: the body on /courts,
        // or the URL (merged into "author" below) on /authors/{author}/courts
        $authorIdAttr = $this->routeIs('courts.store')
            ? 'data.relationships.author.data.id'
            : 'author';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string',
            'data.attributes.sport' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:available,closed,maintenance',
            $authorIdAttr => 'required|integer|exists:users,id',
        ];

        // A user who may only create their own courts must be the author:
        // size:5 means the id must equal 5, the logged-in user's id.
        $user = $this->user();

        if ($user->tokenCan(Abilities::CreateOwnCourt)) {
            $rules[$authorIdAttr] .= '|size:' . $user->id;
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