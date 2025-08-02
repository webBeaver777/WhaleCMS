<?php

declare(strict_types=1);

namespace Tests\Feature\Content\Footer;

use App\Models\Admin;
use App\Models\Footer;
use App\Models\Roadmap;
use App\Models\Translation;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

class PostFooterTest extends TestCase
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
    }

    public function test_footer_store_unauth(): void
    {
        $this
            ->post('content/footer/store')
            ->assertRedirect('/login');
    }

    public function test_footer_store_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('content/footer/store')
            ->assertSessionHas('errors')
            ->assertStatus(302);
    }

    public function test_footer_store_success(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post('content/footer/store', [
                'name' => 'First item',
                'type' => 'title'
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Footer block create successfully!';
            })
            ->assertStatus(302);
    }

    public function test_footer_update_notfound(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post( 'content/footer/update/9999999999', [
                'name' => 'First item',
                'type' => 'content'
            ] )
            ->assertStatus(404);
    }

    public function test_footer_update_success(): void
    {
        $user = Admin::first();

        $footer = Footer::create([
            'name' => 'First item',
            'type' => 'title'
        ]);

        $this
            ->actingAs($user)
            ->post( sprintf('content/footer/update/%s', $footer->id), [
                'name' => 'First item',
                'type' => 'content'
            ])
            ->assertStatus(200)
            ->assertJson([
                'name' => 'First item',
                'type' => 'content',
            ])
            ->assertOk();
    }

    public function test_footer_store_language_without_data(): void
    {
        $user = Admin::first();

        $this
            ->actingAs($user)
            ->post( 'content/footer/store-languages', [
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is new text',
            ])
            ->assertSessionHas('errors')
            ->assertStatus(302);
    }

    public function test_footer_store_language_success(): void
    {
        $user = Admin::first();

        $footer = Footer::create([
            'name' => 'First item',
            'type' => 'title'
        ]);

        $this
            ->actingAs($user)
            ->post( 'content/footer/store-languages', [
                'translatable_type' => 'footer',
                'translatable_id' => $footer->id,
                'field' => 'title',
                'language' => 'en',
                'text' => 'This is new text',
            ])
            ->assertSessionHas('success', function ($value) {
                return $value === 'Language update store successfully!';
            })
            ->assertStatus(302);
    }
}
