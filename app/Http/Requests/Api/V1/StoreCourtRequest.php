<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of POST /courts and POST /authors/{author}/courts.
 */
class StoreCourtRequest extends BaseCourtRequest
{
    /**
     * Who may send this request is decided later by CourtPolicy (Step 19),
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

        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string',
            'data.attributes.sport' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:available,closed,maintenance',
            $authorIdAttr => 'required|integer|exists:users,id',
        ];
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