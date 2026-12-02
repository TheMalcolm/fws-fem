<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCase extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}
