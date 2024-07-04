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
        'created_by',
        'department',
        'office_location',
        'class',
    ];

    public function scopeSearch($query, $searchQuery)
    {
        $query->where('type', 'like', "%{$searchQuery}%")
              ->orWhere('description', 'like', "%{$searchQuery}%")
              ->orWhereHas('assigned_to', function ($subquery) use ($searchQuery) {
                  $subquery->where('name', 'like', "%{$searchQuery}%");
              });
    }

    public function assigned_to()
    {
        return $this->belongsTo(User::class, 'assignee');
    }

    public function wordlist()
    {
        return $this->belongsTo(Wordlist::class, 'type', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


}
