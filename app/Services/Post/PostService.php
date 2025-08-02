<?php

declare(strict_types=1);

namespace App\Services\Post;

use App\DTO\Post\StoreDTOInterface;
use App\DTO\Post\UpdateDTOInterface;
use App\Models\Post;
use App\Repositories\Post\PostRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    public function getRepository(): PostRepository
    {
        return $this->postRepository;
    }

    public function store(StoreDTOInterface $dto): Post
    {
        return Post::store($dto);
    }

    public function update(Post $post, UpdateDTOInterface $dto): Post
    {
        return $post->updateDetails($post, $dto);
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getArchive(): LengthAwarePaginator
    {
        return $this->postRepository->getArchive();
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getFavorite(): LengthAwarePaginator
    {
        return $this->postRepository->getFavorite();
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getNews(): LengthAwarePaginator
    {
        return $this->postRepository->getNews();
    }
    /**
     * @return LengthAwarePaginator
     */
    public function getEvents(): LengthAwarePaginator
    {
        return $this->postRepository->getEvents();
    }

    public function commentsAnswersDelete(Post $post, array $data)
    {
        if(isset($data['answers_ids']) && $data['answers_ids']) {
            $post->answers()->whereIn('id', $data['answers_ids'])->delete();
        }

        if(isset($data['comments_ids']) && $data['comments_ids']) {
            $post->comments()->whereIn('id', $data['comments_ids'])->delete();
        }

    }
}
