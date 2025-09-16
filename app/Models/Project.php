<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'due_date',
        'status',
        'user_id',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function boards()
    {
        return $this->hasMany(Board::class);
    }

    public function boardColumns()
    {
        return $this->hasMany(BoardColumn::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }


}
