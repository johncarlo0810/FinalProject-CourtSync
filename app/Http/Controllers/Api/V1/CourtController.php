<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\CourtFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CourtResource;
use App\Http\Requests\Api\V1\StoreCourtRequest;
use App\Http\Requests\Api\V1\ReplaceCourtRequest;
use App\Http\Requests\Api\V1\UpdateCourtRequest;
use Illuminate\Http\Request;
use App\Models\Court;

/**
 * @group Courts
 *
 * Create, read, update and delete courts.
 */
class CourtController extends APIController
{
    /**
     * List courts
     *
     * Returns a paginated list of courts. Supports filtering, sorting and including the author.
     *
     * @queryParam status string Filter by status. Use a comma for several. Example: available,closed
     * @queryParam name string Filter by name. Use * as a wildcard. Example: *court*
     * @queryParam sport string Filter by sport. Example: badminton
     * @queryParam createdAt string A date, or a range as from,to. Example: 2026-01-01,2026-12-31
     * @queryParam sort string Sort by name, sport, status, createdAt or updatedAt. Prefix with - for descending. Example: -createdAt
     * @queryParam include string Include related data. Example: author
     * @queryParam page integer The page number. Example: 1
     */
    public function index(CourtFilter $filters)
    {
        return CourtResource::collection(
            Court::filter($filters)->paginate()
        );
    }

    /**
     * Create a court
     *
     * Managers can assign any author. Regular users can only create courts for themselves.
     */
    public function store(StoreCourtRequest $request)
    {
        // Ask CourtPolicy::store() (checks the ability stored in the token)
        if ($this->isAble('store', Court::class)) {
            return new CourtResource(
                Court::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Court $court)
    {
        if ($this->include('author')) {
            return new CourtResource($court->load('author'));
        }

        return new CourtResource($court);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourtRequest $request, Court $court)
    {
        // Ask CourtPolicy::update() (owner, or a user holding the broad ability)
        if ($this->isAble('update', $court)) {
            $court->update($request->mappedAttributes());

            return new CourtResource($court);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Court $court)
    {
        if ($this->isAble('delete', $court)) {
            $court->delete();

            return $this->ok('Court successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }

    /**
     * PUT /api/v1/courts/{court}
     * Replaces the whole court: every field must be sent (see ReplaceCourtRequest).
     */
    public function replace(ReplaceCourtRequest $request, Court $court)
    {
        if ($this->isAble('replace', $court)) {
            $court->update($request->mappedAttributes());

            return new CourtResource($court);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }
}
