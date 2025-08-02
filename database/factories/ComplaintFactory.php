<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Complaint;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplaintFactory extends Factory
{
    protected $model = Complaint::class;

    public function definition(): array
    {
        return [
            'reason_for_complaint' => $this->faker->sentence(),
            'sender_id' => 400,
            'defendant_id' => 401,
            'status' => 'new',
        ];
    }
}
