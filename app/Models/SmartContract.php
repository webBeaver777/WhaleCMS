<?php

namespace App\Models;

use App\DTO\SmartContract\StoreDTO;
use App\DTO\SmartContract\UpdateDTO;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $contract_code
 * @property string $label
 */
class SmartContract extends Model
{
    use HasFactory;

    public $table = 'smart_contracts';

    protected $fillable = [
        'contract_code',
        'label',
        'title',
    ];

    public static function store(StoreDTO $dto): self
    {
        $instance = new self();
        $instance->title = $dto->getTitle();
        $instance->contract_code = $dto->getContractCode();
        $instance->label = $dto->getLabel();
        $instance->save();

        return $instance;
    }
}
