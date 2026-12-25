<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    public function test_registration_handles_database_errors_during_email_validation(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => $message === 'Database operation failed during registration.'
                && isset($context['sql_state'], $context['query']));

        $this->post(route('register.post'), [
            'name' => 'Chef Test',
            'email' => 'chef@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertSessionHasErrors([
                'email' => 'Pendaftaran gagal karena skema database belum lengkap. Jalankan php artisan migrate --force, lalu coba lagi.',
            ])
            ->assertSessionHas('_old_input.name', 'Chef Test')
            ->assertSessionMissing('_old_input.password');
    }
}
