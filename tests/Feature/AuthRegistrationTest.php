<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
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

        $this->post(route('register.post'), [
            'name' => 'Chef Test',
            'email' => 'chef@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertSessionHasErrors([
                'email' => 'Pendaftaran tidak dapat diproses saat ini. Silakan coba lagi nanti.',
            ])
            ->assertSessionHas('_old_input.name', 'Chef Test')
            ->assertSessionMissing('_old_input.password');
    }
}
