<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    // user_id is intentionally NOT fillable: the owner is set via
    // $request->user()->courses()->create(...), never from the browser.
    protected $fillable = ['name', 'description', 'duration', 'fee', 'difficulty', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * A course belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}