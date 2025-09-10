<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'is_completed',
        'status',
        'user_id',
    ];


    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date:Y-m-d',
    ];


    // relation
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    // Derived status (runtime): completed / overdue / pending
    public function getDerivedStatusAttribute(): string
    {
        if ($this->is_completed) {
            return 'completed';
        } 
        if ($this->due_date && $this->due_date->isPast()) {
            return 'overdue';
        }

        return 'pending';
    }


    // // helper to ensure DB status is in sync — used by controller / scheduled command
    public function updateStatus(): void
    {
        $derived = $this->derived_status;
    
        if ($this->status !== $derived) {
            $this->status = $derived;
            $this->save();
        }
    }
}
