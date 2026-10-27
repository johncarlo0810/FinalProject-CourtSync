<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AuthorsController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         if ($this->include('courts')) {
            return UserResource::collection(User::has('courts')->with('courts')->paginate());
        }

        return UserResource::collection(User::has('courts')->paginate());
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
    public function show(User $author)
    {
        //
        if ($this->include('courts')) {
            return new UserResource($author->load('courts'));
        }

        return new UserResource($author);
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
