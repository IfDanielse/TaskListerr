<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardColumn extends Model
{
    protected $fillable = [
        'project_id',
        'board_id',
        'name',
        'position',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class)->orderBy('priority');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }


}
