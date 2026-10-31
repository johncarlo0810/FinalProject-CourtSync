<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * @group Authors
 *
 * Read the users who own courts.
 */
class AuthorsController extends APIController
{
    /**
     * List authors
     *
     * Returns a paginated list of users who own at least one court.
     *
     * @queryParam name string Filter by name. Use * as a wildcard. Example: *juan*
     * @queryParam email string Filter by email. Example: *@example.com
     * @queryParam sort string Sort by name, email, createdAt or updatedAt. Prefix with - for descending. Example: -createdAt
     * @queryParam include string Include related data. Example: courts
     * @queryParam page integer The page number. Example: 1
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::has('courts')->filter($filters)->paginate()
        );
    }

    /**
     * Show an author
     *
     * Returns one author. Use ?include=courts to also load their courts.
     */
    public function show(User $author)
    {
        if ($this->include('courts')) {
            return new UserResource($author->load('courts'));
        }

        return new UserResource($author);
    }
}