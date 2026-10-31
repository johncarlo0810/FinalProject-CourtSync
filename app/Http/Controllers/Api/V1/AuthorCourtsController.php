<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\CourtFilter;
use App\Http\Requests\Api\V1\ReplaceCourtRequest;
use App\Http\Requests\Api\V1\StoreCourtRequest;
use App\Http\Requests\Api\V1\UpdateCourtRequest;
use App\Http\Resources\V1\CourtResource;
use App\Models\Court;
use App\Models\User;

/**
 * @group Author Courts
 *
 * Read and manage the courts of one author.
 */
class AuthorCourtsController extends APIController
{
    /**
     * List an author's courts
     *
     * Lists only this author's courts. All the court filters work here too.
     *
     * @queryParam status string Filter by status. Use a comma for several. Example: available,closed
     * @queryParam sort string Sort by name, sport, status, createdAt or updatedAt. Prefix with - for descending. Example: -createdAt
     * @queryParam page integer The page number. Example: 1
     */
    public function index(User $author, CourtFilter $filters)
    {
        return CourtResource::collection(
            Court::where('user_id', $author->id)->filter($filters)->paginate()
        );
    }

    /**
     * Create a court for an author
     *
     * Creates a court for the author named in the URL.
     */
    public function store(StoreCourtRequest $request, User $author)
    {
        if ($this->isAble('store', Court::class)) {
            // ['author' => 'user_id'] turns the id taken from the URL into the user_id
            return new CourtResource(
                Court::create($request->mappedAttributes(['author' => 'user_id']))
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Replace an author's court
     *
     * Replaces the whole court (managers only).
     */
    public function replace(ReplaceCourtRequest $request, User $author, Court $court)
    {
        if ($this->isAble('replace', $court)) {
            $court->update($request->mappedAttributes());

            return new CourtResource($court);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Update an author's court
     *
     * Updates only the fields that were sent.
     */
    public function update(UpdateCourtRequest $request, User $author, Court $court)
    {
        if ($this->isAble('update', $court)) {
            $court->update($request->mappedAttributes());

            return new CourtResource($court);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Delete an author's court
     *
     * Deletes the court. The scoped binding returns 404 if it is not this author's court.
     */
    public function destroy(User $author, Court $court)
    {
        if ($this->isAble('delete', $court)) {
            $court->delete();

            return $this->ok('Court successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}
