<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'description',
        'mockup_image',
        'photo',
        'link',
        'github_link',
        'featured'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'featured' => 'boolean',
    ];

    public function tools()
    {
        return $this->belongsToMany(Tool::class);
    }
}
