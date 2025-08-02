<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Notification\CreateRequest;
use App\Http\Requests\Notification\DeleteRequest;
use App\Http\Requests\Notification\EditRequest;
use App\Http\Requests\Notification\IndexRequest;
use App\Http\Requests\Notification\StoreRequest;
use App\Http\Requests\Notification\UpdateRequest;
use App\Models\Notification;
use App\Services\Notification\NotificationService;
use Websockets;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService
    )
    {
    }

    public function index(IndexRequest $request)
    {
        $notifications = Notification::whereIn('type', [
            'news',
            'academy',
            'general',
            'auth',
        ])->latest()->paginate(10);

        return view('notification.index', ['notifications' => $notifications]);
    }

    public function create(CreateRequest $request)
    {
        return view('notification.create');
    }

    public function store(StoreRequest $request)
    {
        $notification = new Notification($request->validated());
        $notification->save();

        // Фильтруем пустые значения из заголовков
        foreach ($request->title as $title) {
            if (!empty($title['text'])) {
                $notification->title()->create([
                    'language' => $title['language'],
                    'field' => $title['field'],
                    'text' => $title['text']
                ]);
            }
        }

        // Фильтруем пустые значения из содержимого
        foreach ($request->input('content') as $content) {
            if (!empty($content['text'])) {
                $notification->content()->create([
                    'language' => $content['language'],
                    'field' => $content['field'],
                    'text' => $content['text']
                ]);
            }
        }

//        Websockets::event('notification-notify-create')
//            ->setData($this->buildData($notification, $request))
//            ->send('Notification create');

        return redirect()->route('notification.index')->with('success', 'Уведомление успешно создано!');
    }

    public function edit(EditRequest $request, Notification $notification)
    {
        return view('notification.edit', compact('notification'));
    }

    public function update(UpdateRequest $request, Notification $notification)
    {
        $this->notificationService->update($notification, $request);
        return redirect()->route('notification.index')
            ->with('success', 'Уведомление было успешно изменено!');
    }

    public function destroy(DeleteRequest $request, Notification $notification)
    {
        $notification->delete();

        return redirect()->back()->with('success', 'Уведомление было успешно удалено');
    }

    private function buildData($notification, $request)
    {
        $titleEn = $request->title[0]['text'];
        $titleRu = $request->title[1]['text'];
        $titleCn = $request->title[2]['text'];
        $titleHi = $request->title[3]['text'];
        $titleVi = $request->title[4]['text'];
        $titleEs = $request->title[5]['text'];
        $titleId = $request->title[6]['text'];
        $titleFr = $request->title[7]['text'];
        $titleKo = $request->title[8]['text'];
        $titleAr = $request->title[9]['text'];
        $titleUr = $request->title[10]['text'];

        $contentEn = $request->content[0]['text'];
        $contentRu = $request->content[1]['text'];
        $contentCn = $request->content[2]['text'];
        $contentHi = $request->content[3]['text'];
        $contentVi = $request->content[4]['text'];
        $contentEs = $request->content[5]['text'];
        $contentId = $request->content[6]['text'];
        $contentFr = $request->content[7]['text'];
        $contentKo = $request->content[8]['text'];
        $contentAr = $request->content[9]['text'];
        $contentUr = $request->content[10]['text'];

        return [
            'id' => $notification->id,
            'title' => [
                'en' => $titleEn,
                'ru' => $titleRu,
                'cn' => $titleCn,
                'hi' => $titleHi,
                'vi' => $titleVi,
                'es' => $titleEs,
                'id' => $titleId,
                'fr' => $titleFr,
                'ko' => $titleKo,
                'ar' => $titleAr,
                'ur' => $titleUr,
            ],
            'content' => [
                'en' => $contentEn,
                'ru' => $contentRu,
                'cn' => $contentCn,
                'hi' => $contentHi,
                'vi' => $contentVi,
                'es' => $contentEs,
                'id' => $contentId,
                'fr' => $contentFr,
                'ko' => $contentKo,
                'ar' => $contentAr,
                'ur' => $contentUr,
            ],
            'type' => $request->type,
            'status' => [
                'id' => null,
                'notification_id' => $notification->id,
                'user_id' => null,
                'is_read' => false,
                'read_at' => null,
            ],
            'created_at' => now(),
        ];
    }
}
