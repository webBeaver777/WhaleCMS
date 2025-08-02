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

class GetVideoTestimonialTest extends TestCase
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

    public function test_get_all_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonials = VideoTestimonial::all();

        $this
            ->actingAs($user)
            ->get('testimonial-video')
            ->assertViewIs('testimonial.video.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_search_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::first();

        $this
            ->actingAs($user)
            ->get('testimonial-video?search='.$videoTestimonial->person_name)
            ->assertViewIs('testimonial.video.index')
            ->assertViewHas('search', $videoTestimonial->person_name)
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_priority_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonialsTrue = VideoTestimonial
            ::where('priority', true)
            ->get();

        $this
            ->actingAs($user)
            ->get('/testimonial-video/priority')
            ->assertViewIs('testimonial.video.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_by_id_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::first();

        $this
            ->actingAs($user)
            ->get('/testimonial-video/'.$videoTestimonial->id)
            ->assertViewIs('testimonial.video.show')
            ->assertViewHas('videoTestimonial', $videoTestimonial)
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_create_view_video_testimonial()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('/testimonial-video/create')
            ->assertViewIs('testimonial.video.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_edit_view_video_testimonial()
    {
        $user = Admin::first();
        $videoTestimonial = VideoTestimonial::first();

        $this
            ->actingAs($user)
            ->get('/testimonial-video/'.$videoTestimonial->id .'/edit')
            ->assertViewIs('testimonial.video.edit')
            ->assertViewHas('testimonial_video', $videoTestimonial)
            ->assertStatus(200)
            ->assertOk();
    }
}
