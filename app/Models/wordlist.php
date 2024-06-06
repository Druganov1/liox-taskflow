<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class wordlist extends Model
{
    use HasFactory;
    protected $table = 'wordlist';
    protected $fillable = [
        'word',
        'department',
        'priority',
    ];



    public function scopeSearch($query, $searchQuery)
    {
        $query->where('word', 'like', "%{$searchQuery}%");

    }


    // relation, hasmany tasks, check if word is used in tasks
    public function tasks()
    {
        return $this->hasMany(Tasks::class, 'type', 'word');
    }
}
