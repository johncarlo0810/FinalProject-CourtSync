<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A court that belongs to a user (the admin who manages it).
 * Fillable lists the columns allowed for mass assignment.
 */
#[Fillable(['name', 'sport', 'description', 'status', 'user_id'])]
class Court extends Model
{
    // Gives the model access to factories (used by seeders and tests).
    use HasFactory;
}