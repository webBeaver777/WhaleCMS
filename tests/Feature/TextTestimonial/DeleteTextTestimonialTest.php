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

class DeleteTextTestimonialTest extends TestCase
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

    public function test_post_destroy_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->delete('testimonials-text/'.$testimonialText->id)
            ->assertSessionHas('flash_message', 'Review deleted !')
            ->assertStatus(302);

        $this->assertNull(TestimonialText::where('id', $testimonialText->id)->first());
    }

    public function test_delete_invalid_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->delete('testimonials-text/'.$testimonialText->id + 20)
            ->assertStatus(500);
    }
}
