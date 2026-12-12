<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Task;

class Tag extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
    ];

    // A tag can belong to multiple tasks.
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class);
    }
}
