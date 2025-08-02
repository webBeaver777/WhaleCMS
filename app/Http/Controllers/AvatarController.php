<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\Filters\User\FilterDTO;
use App\Http\Requests\Avatar\IndexRequest;
use App\Http\Requests\Avatar\UpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use App\Repositories\User\UserRepository;

class AvatarController
{

    public function __construct(
        private readonly UserRepository $userRepository,
    ) {}

    public function index(IndexRequest $request): View
    {
       $cacheKey = 'users_avatar_' . $request->getName() . '_page_' . $request->get('page', 1);

       $users = Cache::remember($cacheKey, 3600 * 12, function () use ($request) {
           $filterDTO = new FilterDTO(
               name: $request->getName()
           );
           return $this->userRepository->getUserByFilter($filterDTO);
       });

        return view('avatar.index', [
            'users' => $users
        ]);
    }

    public function update(UpdateRequest $request, User $user): RedirectResponse
    {
        $user->updateAvatar($request->getAvatar());

        $totalPages = ceil(User::count() / 20);

        for($page = 1; $page <= $totalPages; $page++) {
            Cache::forget('users_avatar__page_' . $page);
            if($searchTerm = $request->get('search')) {
                Cache::forget('users_avatar_' . $searchTerm . '_page_' . $page);
            }
        }

        return back();
    }
}
