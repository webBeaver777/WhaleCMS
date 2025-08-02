<?php

namespace App\Http\Requests\Statistic;

use App\Http\Requests\AbstractAdminRequest;

class IndexRequest extends AbstractAdminRequest
{
    public function authorize(): bool
    {
        return $this->getACL()->statistics()->isAllowStatisticView($this->getCurrentUser());
    }

    public function rules(): array
    {
        return [
        ];
    }

    public function getPeriod(): ?string
    {
        return $this->input('period', 'day');
    }

    public function getStartDate(): ?string
    {
        return $this->input('start_date');
    }

    public function getEndDate(): ?string
    {
        return $this->input('end_date');
    }
}
