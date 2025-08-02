<?php

namespace App\Http\Controllers;
use App\Http\Requests\Statistic\IndexRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use App\Services\User\UserService;

class StatisticController extends Controller
{
    public function __construct(private readonly UserService $userService)
    {
    }

    public function index(User $user, IndexRequest $request): View
    {
        $period = $request->getPeriod();
        $startDate = $request->getStartDate();
        $endDate = $request->getEndDate();
        $data = $this->userService->getUserStatistic($user, $period, $startDate, $endDate);
        $data['period'] = $period;
        return view('statistics.index', $data);
    }

    public function ajax(User $user, IndexRequest $request): JsonResponse
    {
        $period = $request->getPeriod();
        $startDate = $request->getStartDate();
        $endDate = $request->getEndDate();
        $data = $this->userService->getUserStatistic($user, $period, $startDate, $endDate);
        $data['period'] = $period;
        $data['startDate'] = $startDate ? date('Y-m-d H:i:s', strtotime($startDate)) : '';
        $data['endDate'] = $endDate ? date('Y-m-d H:i:s', strtotime($endDate)) : '';
        return response()->json($data);
    }
}
