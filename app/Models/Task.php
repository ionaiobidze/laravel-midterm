<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'status', 'deadline'];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
    }

    public function scopeDone($q)
    {
        return $q->where('status', 'done');
    }

    public function scopeOverdue($q)
    {
        return $q->where('status', 'pending')->whereDate('deadline', '<', now());
    }
}
