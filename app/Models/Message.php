<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $fillable=['sender_id','message','meta','processed'];
    protected $casts = [
        'meta' => 'array',
        'processed' => 'boolean',
    ];
}