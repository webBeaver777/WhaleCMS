<?php

namespace Tests\Unit\Notification;

use MFApi;
use Tests\TestCase;
use App\Http\Requests\Notification\StoreRequest;
use App\Http\Requests\Notification\UpdateRequest;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationIndexRequest;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationStoreRequest;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationDeleteRequest;
use App\Http\Integrations\Metaforce\Requests\Notification\NotificationUpdateRequest;

class MfApiTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_post_store_and_delete(): void
    {
        $this->markTestSkipped( 'PHPUnit will skip this test method' );

        $data = [
            'type'          => 'news',
            'title'         => [
                [
                    'language'  => 'en',
                    'text'      => 'This is en title',
                    'field'     => 'title',
                ],
                [
                    'language'  => 'ru',
                    'text'      => 'This is ru title',
                    'field'     => 'title',
                ]
            ],
            'content'       => [
                [
                    'language' => 'en',
                    'text'      => 'This is en content',
                    'field'     => 'content',
                ],
                [
                    'language' => 'ru',
                    'text'      => 'This is ru content',
                    'field'     => 'content',
                ]
            ],
        ];

        $request = new StoreRequest;
        $request->replace($data);

        $response = MFApi::withToken()
            ->send(new NotificationStoreRequest($request));

        $this->assertEquals(200, $response->status());

        $id = $response->object()->id;

        $response = MFApi::withToken()
            ->send(new NotificationDeleteRequest($id));

        $this->assertEquals(200, $response->status());
    }

    public function test_post_update(): void
    {
        $this->markTestSkipped( 'PHPUnit will skip this test method' );

        $response = MFApi::withToken()
            ->send(new NotificationIndexRequest());

        $notificationObject = $response->object()->data[0];

        $id = $notificationObject->id;

        $data = [
            'type'          => 'general',
            'title'         => [
                [
                    'language'  => 'en',
                    'text'      => 'This is en title',
                    'field'     => 'title',
                ],
                [
                    'language'  => 'ru',
                    'text'      => 'This is ru title',
                    'field'     => 'title',
                ]
            ],
            'content'       => [
                [
                    'language' => 'en',
                    'text'      => 'This is en content',
                    'field'     => 'content',
                ],
                [
                    'language' => 'ru',
                    'text'      => 'This is ru content',
                    'field'     => 'content',
                ]
            ],
        ];

        $request = new UpdateRequest;
        $request->replace($data);

        $response = MFApi::withToken()
            ->send(new NotificationUpdateRequest($request, $id));

        $this->assertEquals(200, $response->status());
    }
}
