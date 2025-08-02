<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideoTestimonial\CreateRequest;
use App\Http\Requests\VideoTestimonial\DeleteRequest;
use App\Http\Requests\VideoTestimonial\EditRequest;
use App\Http\Requests\VideoTestimonial\IndexRequest;
use App\Http\Requests\VideoTestimonial\StoreRequest;
use App\Http\Requests\VideoTestimonial\UpdateRequest;
use App\Models\VideoTestimonial;
use App\Services\VideoTestimonial\VideoTestimonialService;
use GuzzleHttp\Client;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoTestimonialController extends Controller
{
    private VideoTestimonialService $videoTestimonialService;

    public function __construct(
        VideoTestimonialService $videoTestimonialService
    ) {
        $this->videoTestimonialService = $videoTestimonialService;
    }

    /**
     * @param IndexRequest $request
     * @return View|Application|Factory|\Illuminate\Contracts\Foundation\Application
     */
    public function index(IndexRequest $request): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $videoTestimonials = VideoTestimonial::sorted($request);
        if ($request->has('search'))
        {
            $search = $request->get('search');
            $videoTestimonials->whereHas('creator', function ($query) use($search) {
                $query->where('name', 'like', '%'. $search .'%');
            })->orWhere('id', 'like', '%'.$search.'%')
                ->orWhere('title', 'like', '%'. $search .'%')
                ->orWhere('person_name', 'like', '%'. $search .'%');
        }
        $videoTestimonials = $videoTestimonials->get();
        return view('testimonial.video.index', [
            'videoTestimonials' => $videoTestimonials,
            'search' => $search ?? ''
        ]);
    }

    /**2
     * @param IndexRequest $request
     * @return View|Application|Factory|\Illuminate\Contracts\Foundation\Application
     */
    public function getPriority(IndexRequest $request): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $videoTestimonials = VideoTestimonial::sorted($request)->where('priority', true)->get();
        return view('testimonial.video.index', [
            'videoTestimonials' => $videoTestimonials,
            'search' => $search ?? ''
        ]);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
     */
    public function putPriority(Request $request, int $id): Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        $priority = $request->get('priority');
        $item = $this->videoTestimonialService->findById($id);
        if (!isset($item)) {
            return redirect('/testimonial-video')->with('error', 'Видео-отзыв не найден');
        }
        $item->priority = $priority;
        $item->save();
        return redirect('/testimonial-video')->with('success', 'Видео-отзыв изменен');
    }

    /**
     * @param CreateRequest $request
     * @return View|Application|Factory|\Illuminate\Contracts\Foundation\Application
     */
    public function create(CreateRequest $request): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('testimonial.video.create');
    }

    /**
     * @param StoreRequest $request
     * @return Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
     */
    public function store(StoreRequest $request): Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                // Генерируем уникальное имя файла с оригинальным расширением
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

                // Сохраняем файл, явно указывая путь
                $path = Storage::disk('do')->putFileAs(
                    'video_testimonials', // директория для сохранения
                    $file,
                    $fileName,
                    'public' // публичный доступ
                );

                if (!$path) {
                    throw new \Exception('Failed to upload file');
                }

                // Добавляем пути к изображениям в запрос
                $request->merge([
                    'image_desktop' => $path,
                    'image_mobile' => $path  // можно сделать отдельную обработку для мобильной версии
                ]);
            }

            $this->videoTestimonialService->store($request);

            return redirect()->route('testimonial-video.index')
                ->with('success', 'Видео-отзыв успешно создан');

        } catch (\Exception $e) {
            \Log::error('Error creating video testimonial: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Произошла ошибка при создании видео-отзыва: ' . $e->getMessage());
        }
    }

    /**
     * @param int $id
     * @return View|Application|Factory|\Illuminate\Contracts\Foundation\Application
     */
    public function show(int $id): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $item = $this->videoTestimonialService->findById($id);
        return view('testimonial.video.show', [
            'videoTestimonial' => $item
        ]);
    }

    /**
     * @param EditRequest $request
     * @param int $id
     * @return Application|Factory|\Illuminate\Contracts\Foundation\Application|View
     */
    public function edit(EditRequest $request, int $id): View|Factory|Application|\Illuminate\Contracts\Foundation\Application
    {
        $item = $this->videoTestimonialService->findById($id);
        return view('testimonial.video.edit', [
            'testimonial_video' => $item,
        ]);
    }

    /**
     * @param UpdateRequest $request
     * @param int $id
     * @return Application|\Illuminate\Contracts\Foundation\Application|Redirector|RedirectResponse
     */
    public function update(UpdateRequest $request, int $id): Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        if ($request->has('image')) {
            $file = $request->file('image');

            $client = new Client();
            $fileName = $file->getClientOriginalName();
            $response = $client->request('post', config('app.image_url') . '/api/v1/image/create', [
                'multipart' => [
                    [
                        'name' => 'image',
                        'contents' => $file->getContent(),
                        'filename' => $fileName,
                    ],
                ]
            ]);
            $data = json_decode($response->getBody()->getContents());
            $request->merge(array('image_desktop' => $data[0]->desktop));
            $request->merge(array('image_mobile' => $data[0]->mobile));
        }
        $videoTestimonial = $this->videoTestimonialService->findById($id);
        $this->videoTestimonialService->update($videoTestimonial, $request);

        return redirect('/testimonial-video')->with('success', 'Видео-отзыв изменен');
    }

    /**
     * @param DeleteRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(DeleteRequest $request, int $id): RedirectResponse
    {
        $message = $this->videoTestimonialService->delete($id);
        if ($message === 'The video testimonial has been deleted') {
            return redirect()->back()->with('success', 'Пост удален!');
        } else {
            return redirect()->back()->with('error', $message);
        }
    }
}
