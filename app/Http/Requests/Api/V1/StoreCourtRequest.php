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
     * Null-safe so Scribe can read the rules while no user is logged in.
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
            $authorIdAttr => $user ? $authorRule . '|size:' . $user->id : $authorRule,
        ];

        // Only the broad ability lifts the restriction (managers)
        if ($user?->tokenCan(Abilities::CreateCourt)) {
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

    /**
     * Descriptions and examples that Scribe shows in the documentation.
     */
    public function bodyParameters(): array
    {
        $documentation = [
            'data.attributes.name' => [
                'description' => 'The court name.',
                'example' => 'Court 1',
            ],
            'data.attributes.sport' => [
                'description' => 'The sport played on the court.',
                'example' => 'badminton',
            ],
            'data.attributes.description' => [
                'description' => 'The court description.',
                'example' => 'Indoor court with wooden flooring.',
            ],
            'data.attributes.status' => [
                'description' => 'The status: available, closed or maintenance.',
                'example' => 'available',
            ],
        ];

        // The author id is in the body on /courts, and in the URL on /authors/{author}/courts
        if ($this->routeIs('courts.store')) {
            $documentation['data.relationships.author.data.id'] = [
                'description' => 'The id of the author assigned to the court.',
                'example' => 1,
            ];
        } else {
            $documentation['author'] = [
                'description' => 'The author id. It is taken from the URL, so repeat the {author} path value.',
                'example' => 1,
            ];
        }

        return $documentation;
    }
}