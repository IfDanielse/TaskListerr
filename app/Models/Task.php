<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'board_column_id',
        'title',
        'description',
        'order',
        'due_date',
        'priority',
        'completed',
    ];

    public function column()
    {
        return $this->belongsTo(BoardColumn::class, 'board_column_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function boardColumn()
    {
        return $this->belongsTo(BoardColumn::class, 'board_column_id');
    }

    public function board()
    {
        return $this->boardColumn ? $this->boardColumn->board() : null;
    }
}
