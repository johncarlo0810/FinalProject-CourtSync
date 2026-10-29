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

class CourtController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index(CourtFilter $filters)
    {
        //
        return CourtResource::collection(
            Court::filter($filters)->paginate()
        );
    }

    /**
     * Store a newly created resource in storage.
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
        //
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
        // Ask CourtPolicy::update() (only the owner may, for now)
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
