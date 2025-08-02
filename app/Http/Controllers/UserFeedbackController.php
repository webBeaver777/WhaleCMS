<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UserFeedback\IndexRequest;
use App\Http\Requests\UserFeedback\storeRequest;
use App\Http\Requests\UserFeedback\updateRequest;
use App\Models\UserFeedback;
use Illuminate\Http\JsonResponse;

class UserFeedbackController extends Controller
{
    public function index(IndexRequest $request): JsonResponse
    {
        $request->validated();

        $user_id = $request->user_id;
        $userFeedback = UserFeedback::query()
            ->with('admin')
            ->where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($userFeedback);
    }

    public function store(storeRequest $request): JsonResponse
    {
        $request->validated();

        $userFeedback = UserFeedback::query()
            ->create([
                'admin_id' => auth()->id(),
                'user_id' => $request->user_id,
                'text' => $request->text,
            ]);

        return response()->json($userFeedback);
    }

    public function edit(string $id): JsonResponse
    {
        $userFeedback = UserFeedback::query()
            ->find($id);

        return response()->json($userFeedback);
    }

    public function update(updateRequest $request): JsonResponse
    {
        $request->validated();

        $userFeedback = UserFeedback::query()
            ->find($request->id);

        $userFeedback->update([
            'text' => $request->text
        ]);

        return response()->json($userFeedback);
    }

    public function destroy(string $id): JsonResponse
    {
        $userFeedback = UserFeedback::query()
            ->find($id);

        $userFeedback->delete();

        return response()->json($userFeedback);
    }
}
