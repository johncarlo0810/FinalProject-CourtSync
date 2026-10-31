<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * @group Users
 *
 * Manage users (managers only): list, create, show, replace, update and delete.
 */
class UserController extends APIController
{
    /**
     * List users
     *
     * Returns a paginated list of every user, not only authors.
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
            User::filter($filters)->paginate()
        );
    }

    /**
     * Create a user
     *
     * Needs the user:create ability (managers only).
     */
    public function store(StoreUserRequest $request)
    {
        if ($this->isAble('store', User::class)) {
            return new UserResource(User::create($request->mappedAttributes()));
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Show a user
     *
     * Use ?include=courts to also load the user's courts.
     */
    public function show(User $user)
    {
        if ($this->include('courts')) {
            return new UserResource($user->load('courts'));
        }

        return new UserResource($user);
    }

    /**
     * Update a user
     *
     * Updates only the fields that were sent (needs user:update).
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if ($this->isAble('update', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Replace a user
     *
     * Replaces the whole user: every field is required (needs user:replace).
     */
    public function replace(ReplaceUserRequest $request, User $user)
    {
        if ($this->isAble('replace', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Delete a user
     *
     * Needs the user:delete ability (managers only).
     */
    public function destroy(User $user)
    {
        if ($this->isAble('delete', $user)) {
            $user->delete();

            return $this->ok('User successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}