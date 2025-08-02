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
use Illuminate\Support\Str;
use Tests\TestCase;

class PostTextTestimonialTest extends TestCase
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

    public function test_post_store_text_testimonial(): void
    {
        $user = Admin::first();

        $data = [
            'user_id' => $user->id,
            'name' => $user->name,
            'wallet_address' => (string) Str::uuid(),
            'estimation' => '5',
            'status' => 'in_review',
            'description' => Str::random(40),
        ];

        $this
            ->actingAs($user)
            ->post('testimonials-text', $data)
            ->assertStatus(200)
            ->assertSessionHas('flash_message', 'Review create !')
            ->assertOk();

        $this->assertNotNull(TestimonialText::where('status', 'in_review')->first());
    }

    public function test_store_invalid_text_testimonial(): void
    {
        $user = Admin::first();

        $data = [
            'name' => $user->name,
            'wallet_address' => (string) Str::uuid(),
            'estimation' => '5',
            'status' => 'in_review',
            'description' => Str::random(40),
        ];

        $this
            ->actingAs($user)
            ->post('testimonials-text', $data)
            ->assertStatus(302);

        $this->assertNull(TestimonialText::where('name', $user->name)->first());
    }

    public function test_post_update_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $data = [
            'user_id' => $user->id,
            'name' => $user->name,
            'wallet_address' => (string) Str::uuid(),
            'estimation' => '5',
            'status' => 'in_review',
            'description' => Str::random(40),
        ];

        $this
            ->actingAs($user)
            ->post('testimonials-text/'.$testimonialText->id, $data)
            ->assertSessionHas('flash_message', 'Review update !')
            ->assertStatus(200)
            ->assertOk();

        $this->assertNotNull(TestimonialText::where('name', $user->name)->first());
    }

    public function test_update_invalid_text_testimonial(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $data = [
            'user_id' => $user->id,
            'wallet_address' => (string) Str::uuid(),
            'estimation' => '5',
            'status' => 'in_review',
            'description' => Str::random(40),
        ];

        $this
            ->actingAs($user)
            ->post('testimonials-text/'.$testimonialText->id, $data)
            ->assertStatus(200);

        $this->assertNull(TestimonialText::where('name', $user->name)->first());
    }

    public function test_post_accepted_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/accepted/'.$testimonialText->id)
            ->assertStatus(200)
            ->assertSessionHas('flash_message', 'Review accepted !');

        $testimonialText->refresh();

        $this->assertEquals('accepted', $testimonialText->status);
    }

    public function test_update_invalid_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/accepted/')
            ->assertStatus(500);

        $testimonialText->refresh();

        $this->assertNull(TestimonialText::where('status', 'accepted')->first());
    }

    public function test_post_declined_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/declined/'.$testimonialText->id)
            ->assertStatus(200)
            ->assertSessionHas('flash_message', 'Review declined !');

        $testimonialText->refresh();

        $this->assertEquals('declined', $testimonialText->status);
    }

    public function test_update_declined_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/declined/')
            ->assertStatus(500);

        $testimonialText->refresh();

        $this->assertNull(TestimonialText::where('status', 'declined')->first());
    }

    public function test_post_favorite_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/favorite/'.$testimonialText->id, ['favorite' => 1])
            ->assertStatus(200)
            ->assertSessionHas('flash_message', 'Review favorite update !');

        $testimonialText->refresh();

        $this->assertEquals(1, $testimonialText->favorite);
    }

    public function test_update_favorite_text_testimonials(): void
    {
        $user = Admin::first();
        $testimonialText = TestimonialText::first();

        $this
            ->actingAs($user)
            ->post('testimonials-text/favorite/')
            ->assertStatus(500);

        $testimonialText->refresh();

        $this->assertNull(TestimonialText::where('favorite', 0)->first());
    }
}
