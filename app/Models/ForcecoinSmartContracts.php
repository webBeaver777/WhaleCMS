<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForcecoinSmartContracts extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_smart_contracts';

    public $fillable = [
        'id',
        'contract'
    ];
}
