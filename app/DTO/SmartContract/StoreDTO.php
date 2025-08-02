<?php

namespace App\DTO\SmartContract;

use App\Http\Requests\SmartContract\StoreRequest;

class StoreDTO
{
    private string $title;
    private string $contract_code;
    private string $label;

    public function __construct(StoreRequest $request)
    {
        $this->setTitle($request->input('title'));
        $this->setContractCode($request->input('contract_code'));
        $this->setLabel($request->input('label'));
    }

    /**
     * @return string
     */
    public function getContractCode(): string
    {
        return $this->contract_code;
    }

    /**
     * @param string $contract_code
     */
    public function setContractCode(string $contract_code): void
    {
        $this->contract_code = $contract_code;
    }

    /**
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @param string $label
     */
    public function setLabel(string $label): void
    {
        $this->label = $label;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}
