<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CourtResource;
use Illuminate\Http\Request;
use App\Models\Court;  

class CourtController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if ($this->include('author')) {
            return CourtResource::collection(Court::with('author')->paginate());
        }

        return CourtResource::collection(Court::paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
