<?php

namespace Tests\Feature\TextTestimonial;

use App\Models\Admin;
use App\Models\TestimonialText;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\TextTestimonialSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class GetTextTestimonialTest extends TestCase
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
        $this->seed(TextTestimonialSeeder::class);
    }

    public function test_get_all_text_testimonial()
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('testimonials-text')
            ->assertViewIs('testimonial.text.index')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_create_text_testimonial(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->get('testimonials-text/create')
            ->assertViewIs('testimonial.text.create')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_show_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->get('testimonials-text/'.$testimonialText->id)
            ->assertViewIs('testimonial.text.show')
            ->assertStatus(200)
            ->assertOk();
    }

    public function test_get_edit_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->get('testimonials-text/'.$testimonialText->id.'/edit')
            ->assertViewIs('testimonial.text.edit')
            ->assertViewHas('testimonial', $testimonialText)
            ->assertStatus(200)
            ->assertOk();
    }
}
