<?php

namespace App\Exports;

use App\Models\Admin;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportEvalutedTicketExcel implements FromArray, ShouldAutoSize, WithHeadings, WithTitle
{
    private Collection $tickets;

    public function __construct(Collection $tickets)
    {
        $this->tickets = $tickets;
    }

    public function array(): array
    {
        $resultReport = [];

        foreach ($this->tickets->groupBy('admin_id') as $key => $ticket) {
            $admin = Admin::find($key);
            $resultReport[] = [
                'admin' => $admin->name,
                'ticketCount' => $ticket->count(),
                'averageRating' => round($ticket->avg('rank'), 1)
            ];
        }

        return $resultReport;
    }

    public function headings(): array
    {
        return ['Name', 'Quantity', 'Average'];
    }

    public function title(): string
    {
        return 'EvalutedTicket';
    }
}
