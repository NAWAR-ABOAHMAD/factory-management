<?php

namespace Tests\Feature;

use App\Models\RegistrationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_registration_code(): void
    {
        $user = User::factory()->create(['is_super_admin' => true]);
        $this->actingAs($user);

        $code = RegistrationCode::create([
            'code' => 'TEST1234',
            'name' => 'Test Factory',
            'is_active' => true,
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('registration_codes', [
            'code' => 'TEST1234',
            'name' => 'Test Factory',
            'is_active' => true,
        ]);
    }

    public function test_registration_code_generation_is_unique(): void
    {
        $code1 = RegistrationCode::generate();
        $code2 = RegistrationCode::generate();

        $this->assertNotEquals($code1, $code2);
        $this->assertEquals(8, strlen($code1));
        $this->assertEquals(8, strlen($code2));
    }

    public function test_registration_code_is_valid_when_active(): void
    {
        $code = RegistrationCode::create([
            'code' => 'VALID123',
            'is_active' => true,
        ]);

        $this->assertTrue($code->isValid());
    }

    public function test_registration_code_is_invalid_when_inactive(): void
    {
        $code = RegistrationCode::create([
            'code' => 'INVALID1',
            'is_active' => false,
        ]);

        $this->assertFalse($code->isValid());
    }

    public function test_registration_code_is_invalid_when_expired(): void
    {
        $code = RegistrationCode::create([
            'code' => 'EXPIRED1',
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $this->assertFalse($code->isValid());
    }

    public function test_registration_code_is_invalid_when_max_uses_reached(): void
    {
        $code = RegistrationCode::create([
            'code' => 'MAXUSED1',
            'is_active' => true,
            'max_uses' => 2,
            'used_count' => 2,
        ]);

        $this->assertFalse($code->isValid());
    }

    public function test_can_increment_code_usage(): void
    {
        $code = RegistrationCode::create([
            'code' => 'USAGE123',
            'used_count' => 0,
        ]);

        $code->incrementUsage();

        $this->assertEquals(1, $code->fresh()->used_count);
    }
}
