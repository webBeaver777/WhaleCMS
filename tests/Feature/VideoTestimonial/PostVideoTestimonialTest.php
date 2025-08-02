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

class PostVideoTestimonialTest extends TestCase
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

    public function test_store_video_testimonial()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('testimonial-video/', [
                'title' => 'Test',
                'description' => 'Test',
                'person_name' => 'Person',
                'rating' => 0,
                'video_link' => 'video link',
                'priority' => false,
            ])
            ->assertRedirect('/testimonial-video')
            ->assertSessionHas('success', 'Видео-отзыв успешно доставлен')
            ->assertStatus(302);

        $this->assertNotNull(VideoTestimonial::where('title', 'Test')->first());
    }

    public function test_store_invalid_video_testimonial()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('testimonial-video/', [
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
}
