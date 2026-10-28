<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Filters\V1\CourtFilter;
use App\Http\Resources\V1\CourtResource;
use App\Models\Court;
use App\Models\User;


class AuthorCourtsController extends APIController
{
    /**
     * GET /api/v1/authors/{author}/courts
     * Lists only this author's courts. All CourtFilter parameters work here too.
     */
    public function index(User $author, CourtFilter $filters)
    {
        return CourtResource::collection(
            Court::where('user_id', $author->id)->filter($filters)->paginate()
        );
    }
}
