<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorApplication extends Model
{
    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'experience',
        'team_size',
        'skills',
        'message',
        'status',
        'admin_note',
    ];
}
