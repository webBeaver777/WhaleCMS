<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Integrations\Metaforce\Requests\Post\PostDeleteRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostEditRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostIndexRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostStoreRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostUpdateRequest;
use App\Http\Requests\Post\CreateRequest;
use App\Http\Requests\Post\DeleteRequest;
use App\Http\Requests\Post\EditRequest;
use App\Http\Requests\Post\IndexRequest;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\Post;
use App\Models\PostComment;
use App\Repositories\CategoryRepository;
use App\Services\Post\PostService;
use App\Support\Api\Collection as ApiCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Facades\MFApi;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $postService,
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    public function index(IndexRequest $request): View
    {
        /**
         * experimental MFApi server client
         */
        /*
        $response = MFApi::withToken()
            ->send(new PostIndexRequest($request));

        $posts = ApiCollection::paginator($request, $response, 'posts', url('/post'));

        return view('post.index', $posts);
        */
        $posts = $this->postService->getRepository()->getAll();

        return view('post.index', compact('posts') );
    }

    public function create(CreateRequest $request): View
    {
        $categories = $this->categoryRepository->getAll();

        return view('post.create', compact('categories'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        /**
         * experimental MFApi server client
         */
        /*
        $response = MFApi::withToken()
            ->send(new PostStoreRequest($request));

        if ($response->status() === 200) {
            return redirect('/post')->with('success', 'Пост успешно доставлен');
        }

        return redirect()->back()->with('failed', 'Произошла ошибка получения данных!');
        */

        $this->postService->store($request);

        return redirect('/post')->with('success', 'Посту успешно доставлен');
    }

    public function show(Post $post)
    {
        //
    }

    public function edit(EditRequest $request, Post $post /* int $id */): View
    {
        $categories = $this->categoryRepository->getAll();

        /**
         * experimental MFApi server client
         */
        /*
        $response = MFApi::withToken()
            ->send(new PostEditRequest($id));

        return view('post.edit', [
            'post' => $response->object()->data,
            'categories' => $categories,
        ]);
        */

        return view('post.edit', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    public function update(UpdateRequest $request, Post $post /* int $id*/): RedirectResponse
    {
        /**
         * experimental MFApi server client
         */
        /*
        $response = MFApi::withToken()
            ->send(new PostUpdateRequest($request, $id));

        if ($response->status() === 200) {
            return redirect('/post')->with('success', 'Пост изменен!');
        }

        return redirect()->back()->with('failed', 'Произошла ошибка получения данных!');
        */

        $this->postService->update($post, $request);

        return redirect('/post')->with('success', 'Пост изменен!');
    }

    public function destroy(DeleteRequest $request, Post $post /* int $id*/): RedirectResponse
    {
        /**
         * experimental MFApi server client
         */
        /*
        $response = MFApi::withToken()
            ->send(new PostDeleteRequest($id));

        if ($response->status() === 200) {
            return redirect()->back()->with('success', 'Пост удален!');
        }

        return redirect()->back()->with('failed', 'Произошла ошибка получения данных!');
        */

        Storage::disk('do')->deleteDirectory("posts/{$post->id}");
        $post->delete();

        return redirect()->back()->with('success', 'Пост удален!');
    }

    public function getArchive(): View
    {
        $posts = $this->postService->getArchive();

        return view('post.index', compact('posts'));
    }

    public function getFavorite(): View
    {
        $posts = $this->postService->getFavorite();

        return view('post.index', compact('posts'));
    }

    public function getNews(): View
    {
        $posts = $this->postService->getNews();

        return view('post.index', compact('posts'));
    }

    public function getEvents(): View
    {
        $posts = $this->postService->getEvents();

        return view('post.index', compact('posts'));
    }

    public function comments(Request $request, Post $post)
    {
        return view('post.comments', [
            'comments' => $post->comments()->paginate(10),
            'post' => $post,
        ]);
    }

    public function commentsAnswersDelete(Request $request, Post $post)
    {
        return $this->postService->commentsAnswersDelete($post, $request->input());
    }

    public function getAnswers(Request $request, PostComment $comment)
    {
        $total = $comment->answers->count();
        return view('post.answers', [
            'answers' => $comment->answers()->skip(2)->take($total - 2)->get(),
        ]);
    }
}
