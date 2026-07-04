<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['client_name', 'client_photo', 'client_company', 'review_text', 'rating'];
}
