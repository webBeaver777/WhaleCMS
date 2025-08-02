<?php

declare(strict_types=1);

namespace App\Repositories\Post;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository
{
    public function getQuery(): Builder
    {
        return Post::query();
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->getQuery()->select()
            ->withCount('comments')
            ->withCount('answers')
            ->orderBy('posts.created_at', 'desc')->paginate(12);
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getArchive(): LengthAwarePaginator
    {
        return Post::where('is_archive', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getFavorite(): LengthAwarePaginator
    {
        return Post::where('is_favorite', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getNews(): LengthAwarePaginator
    {
        return Post::where('type', Post::NEWS_TYPE)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getEvents(): LengthAwarePaginator
    {
        return Post::where('type', Post::EVENTS_TYPE)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }
}
