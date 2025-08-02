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

class DeleteVideoTestimonialTest extends TestCase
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

    public function test_delete_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::orderBy('id', 'desc')->first();

        $this
            ->actingAs($user)
            ->delete('testimonial-video/' . $videoTestimonial->id)
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Пост удален!')
            ->assertStatus(302);

        $this->assertNull(VideoTestimonial::where('id', $videoTestimonial->id)->first());
    }

    public function test_delete_invalid_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::orderBy('id', 'desc')->first();

        $this
            ->actingAs($user)
            ->delete('testimonial-video/' . $videoTestimonial->id + 20)
            ->assertRedirect('/')
            ->assertSessionHas('error', 'The video testimonial does not exist')
            ->assertStatus(302);

    }
}
