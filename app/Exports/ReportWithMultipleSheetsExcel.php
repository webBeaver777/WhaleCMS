<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
class ReportWithMultipleSheetsExcel implements WithMultipleSheets
{
    private Collection $tickets;

    public function __construct(Collection $tickets)
    {
        $this->tickets = $tickets;
    }

    public function sheets(): array
    {
        return [
            'EvalutedTicket' => new ReportEvalutedTicketExcel($this->tickets),
            'Troubleshooters' => new ReportTroubleshooterTicketExcel($this->tickets)
        ];
    }
}
