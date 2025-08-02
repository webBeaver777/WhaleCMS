<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'title'
    ];

    public $timestamps = false;

    public function folderTickets()
    {
        return $this->hasMany(FolderTicket::class);
    }

    public function folderTicketsThrough()
    {
        return $this->belongsToMany(Ticket::class, FolderTicket::class);
    }
}
