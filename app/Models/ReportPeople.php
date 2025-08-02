<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ReportPeople extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'report_people';
    protected $guarded = [];
}
