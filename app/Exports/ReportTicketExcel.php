<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redis;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportTicketExcel implements FromCollection, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $resultReports = [];
        $reports = Redis::get('reports');
        $reports = (str_replace('}{', '} , {', $reports));
        $reports = explode(' , ', $reports);

        foreach ($reports as $item) {
            $resultReports[] = [
                'date' => Carbon::parse(json_decode($item)->date)->toDateString(),
                'user' => json_decode($item)->user,
                'count' => json_decode($item)->count,
            ];
        }

        return collect($resultReports);
    }
}
