<?php

namespace Tests\Feature\VideoTestimonial;

use App\Models\Admin;
use App\Models\VideoTestimonial;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VideoTestimonialSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PutVideoTestimonialTest extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(UserRolesSeeder::class);
        $this->seed(ACLSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(VideoTestimonialSeeder::class);
    }

    public function test_update_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::first();

        $this
            ->actingAs($user)
            ->put('testimonial-video/' . $videoTestimonial->id, [
                'title' => 'Test title',
                'person_name' => 'Test person name',
                'description' => 'Test description',
                'rating' => 5,
                'video_link' => 'https://www.youtube.com/watch?v=JGwWNGJdvx8',
                'priority' => true
            ])
            ->assertRedirect('/testimonial-video')
            ->assertSessionHas('success', 'Видео-отзыв изменен')
            ->assertStatus(302);

        $videoTestimonial->refresh();
        $this->assertEquals('Test title', $videoTestimonial->title);
        $this->assertEquals('Test description', $videoTestimonial->description);
        $this->assertEquals('Test person name', $videoTestimonial->person_name);
        $this->assertEquals(5, $videoTestimonial->rating);
    }

    public function test_update_invalid_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::first();

        $this
            ->actingAs($user)
            ->put('testimonial-video/' . $videoTestimonial->id, [
                'description' => 'Test invalid',
                'person_name' => 'Person',
                'rating' => 0,
                'video_link' => 'video link',
                'priority' => false,
            ])
            ->assertRedirect('/')
            ->assertStatus(302);

        $this->assertNull(VideoTestimonial::where('description', 'Test invalid')->first());
    }

    public function test_update_priority_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::where('priority', false)->first();

        $this
            ->actingAs($user)
            ->put('testimonial-video/' . $videoTestimonial->id . '/priority', [
                'priority' => true
            ])
            ->assertRedirect('/testimonial-video')
            ->assertSessionHas('success', 'Видео-отзыв изменен')
            ->assertStatus(302);

        $videoTestimonial->refresh();
        $this->assertEquals(true, $videoTestimonial->priority);
    }

    public function test_update_priority_invalid_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::where('priority', false)->first();

        $this
            ->actingAs($user)
            ->put('testimonial-video/' . $videoTestimonial->id + 20 . '/priority', [
                'priority' => true
            ])
            ->assertRedirect('/testimonial-video')
            ->assertSessionHas('error', 'Видео-отзыв не найден')
            ->assertStatus(302);

        $videoTestimonial->refresh();
    }
}
