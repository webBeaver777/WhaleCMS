<?php

namespace App\Exports;

use App\Models\Admin;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportTroubleshooterTicketExcel implements FromArray, ShouldAutoSize, WithHeadings, WithTitle
{
    private Collection $tickets;

    public function __construct(Collection $tickets)
    {
        $this->tickets = $tickets;
    }

    public function array(): array
    {
        $resultReport = [];

        foreach ($this->tickets as $ticket) {
            $resultReport[] = [
                'adminName' => Admin::find($ticket->admin_id)->name,
                'ticketId' => $ticket->id,
                'UserName' => User::find($ticket->user_id)->name,
                'rank' => $ticket->rank,
                'date' => Carbon::parse($ticket->created_at)->toDateString(),
                'feedback' => $ticket->feedback
            ];
        }

        return $resultReport;
    }

    public function headings(): array
    {
        return ['Name', 'Ticket ID', 'Reporter Force ID', 'Rank', 'Date', 'Feedback'];
    }

    public function title(): string
    {
        return 'Troubleshooters';
    }
}
