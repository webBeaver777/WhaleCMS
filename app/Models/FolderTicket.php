<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FolderTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'folder_id'
    ];

    public $timestamps = false;
}
