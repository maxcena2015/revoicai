<?php

namespace Tests\Feature;

use App\Domain\User\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_information_can_be_updated(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->put(route('user-profile-information.update'), [
            'name' => 'Test Name',
            'email' => $user->email,
        ]);

        $this->assertEquals('Test Name', $user->fresh()->name);
    }

    public function test_changing_email_requires_new_verification(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->put(route('user-profile-information.update'), [
            'name' => $user->name,
            'email' => 'test@example.com',
        ]);

        $this->assertEquals('test@example.com', $user->fresh()->email);
        $this->assertNull($user->fresh()->email_verified_at);
    }
}
