<?php

declare(strict_types=1);

namespace App\Services\Variable;

use App\Models\Variable;
use App\Enum\Variable\Keys;
use App\DTO\Variable\VariableDTO;
use App\Repositories\VariableRepository;
use App\Repositories\User\UserRepository;
use App\Repositories\TransactionRepository;

class VariableService
{

    public function __construct(
        private readonly VariableRepository $variableRepository,
        private readonly UserRepository $userRepository,
    ) {
    }

    public function getRepository(): VariableRepository
    {
        return $this->variableRepository;
    }

    public function getAll(): array
    {
        $variables = $this->variableRepository->getAll();

        $result = [];
        foreach ($variables as $variable) {
            $result[] = new VariableDTO(
                id: $variable->id,
                key: $variable->key,
                value: $variable->value,
                toggle: Keys::isToggle($variable->key)
            );
        }

        return $result;
    }
    public function update(): void
    {
        $countUsers = $this->userRepository->getCountUsers();

        $newVariables = [
            Keys::ALL_USERS->value => $countUsers,
        ];

        foreach ($newVariables as $key => $newVariable) {
            $oldVariable = $this->variableRepository->getByKey($key);
            $oldVariable->updateDetails((string)$newVariable);
        }
    }
}
