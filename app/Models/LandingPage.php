<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $table = 'landing_pages';

    protected $fillable = ['page', 'offer', 'visits', 'signups'];

    protected $casts = [];
}
