<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_routes(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/profile/edit')->assertRedirect('/login');
        $this->put('/profile', [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_update_profile_fields(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '1234567890',
            'bio' => 'Updated bio',
        ]);

        $response->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('1234567890', $user->phone);
        $this->assertSame('Updated bio', $user->bio);
        $this->assertDatabaseHas('user_activity_logs', [
            'user_id' => $user->id,
            'action' => 'profile_updated',
        ]);
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/profile/edit')->post('/profile', [
            '_method' => 'PUT',
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'bio' => $user->bio,
            'profile_photo' => UploadedFile::fake()->create('not-an-image.pdf', 50, 'application/pdf'),
        ]);

        $response->assertRedirect('/profile/edit');
        $response->assertSessionHasErrors('profile_photo');
    }

    public function test_valid_image_upload_stores_profile_photo_path(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgQotM9sAAAAASUVORK5CYII=');

        $response = $this->actingAs($user)->post('/profile', [
            '_method' => 'PUT',
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'bio' => $user->bio,
            'profile_photo' => UploadedFile::fake()->createWithContent('avatar.png', $pngContent),
        ]);

        $response->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->profile_photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);
    }

    public function test_changing_email_requires_reverification(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->put('/profile', [
            'name' => $user->name,
            'email' => 'new-address@example.com',
            'phone' => $user->phone,
            'bio' => $user->bio,
        ])->assertRedirect('/profile');

        $updatedUser = $user->fresh();

        $this->assertSame('new-address@example.com', $updatedUser->email);
        $this->assertNull($updatedUser->email_verified_at);
        Notification::assertSentTo($updatedUser, VerifyEmail::class);
    }

    public function test_authenticated_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($user)->put('/user/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
