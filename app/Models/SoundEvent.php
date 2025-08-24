<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoundEvent extends Model
{
    use HasFactory;
    
    protected $table = 'sound_events';
    protected $fillable = ['subject', 'occurrence']; // Only 'subject' and 'occurrence' are fillable
    public $timestamps = false; // Since you use 'timestamp' manually

    protected $appends = ['percentage', 'result']; // Ensure calculated fields are accessible
}
