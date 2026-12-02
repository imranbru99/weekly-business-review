<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FridayReview extends Model
{
    protected $table = 'friday_reviews';

    protected $fillable = ['week_of', 'worked', 'failed', 'change'];

    protected $casts = ['week_of' => 'date'];
}
