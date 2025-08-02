<?php

namespace Tests\Unit\Post;

use MFApi;
use Tests\TestCase;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostIndexRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostStoreRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostDeleteRequest;
use App\Http\Integrations\Metaforce\Requests\Post\PostUpdateRequest;

class MfApiTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_post_store_and_delete(): void
    {
        $this->markTestSkipped( 'PHPUnit will skip this test method' );

        $data = [
            'img'           => 'files/image.jpg',
            'img_ru'        => 'files/image_ru.jpg',
            'name'          => 'Test post',
            'name_ru'       => 'Test post ru',
            'body'          => 'Test body html',
            'body_ru'       => 'Test body ru html',
            'is_favorite'   => 0,
            'views'         => 12,
            'is_archive'    => 0,
            'type'          => 'events',
        ];

        $request = new StoreRequest;
        $request->replace($data);

        $response = MFApi::withToken()
            ->send(new PostStoreRequest($request));

        $this->assertEquals(200, $response->status());

        $id = $response->object()->id;

        $response = MFApi::withToken()
            ->send(new PostDeleteRequest($id));

        $this->assertEquals(200, $response->status());
    }

    public function test_post_update(): void
    {
        $this->markTestSkipped( 'PHPUnit will skip this test method' );

        $response = MFApi::withToken()
            ->send(new PostIndexRequest());

        $postObject = $response->object()->data[0];

        $id = $postObject->id;

        $data = [
            'img'           => 'files/image.jpg',
            'img_ru'        => 'files/image_ru.jpg',
            'name'          => 'Test post',
            'name_ru'       => 'Test post ru',
            'body'          => 'Test body html',
            'body_ru'       => 'Test body ru html',
            'views'         => 12,
            'is_favorite'   => 0,
            'is_archive'    => 0,
            'type'          => 'news',
        ];

        $request = new UpdateRequest;
        $request->replace($data);

        $response = MFApi::withToken()
            ->send(new PostUpdateRequest($request, $id));

        $this->assertEquals(200, $response->status());
    }
}
