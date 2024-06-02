<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignee',
        'type',
        'description',
        'deadline',
        'priority',
        'completed',
        'completed_at',
        'created_by'
    ];

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


}
