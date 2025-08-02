<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


/**
 * @property int $id
 * @property string $key
 * @property float $value
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Variable extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public function updateDetails(string $value): self
    {
        $this->value = $value;
        $this->save();

        return $this;
    }
}
