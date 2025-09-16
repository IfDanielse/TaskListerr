<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'name',
        'description',
    ];

    public function columns()
    {
        return $this->hasMany(BoardColumn::class)->orderBy('position');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
