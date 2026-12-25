<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class RecipeDatabaseErrorsTest extends TestCase
{
    public function test_recipes_index_logs_missing_table_and_returns_an_actionable_response(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => $message === 'Recipe database operation failed.'
                && $context['operation'] === 'list recipes'
                && isset($context['sql_state'], $context['query']));

        $this->get(route('recipes.index'))
            ->assertStatus(503)
            ->assertSee('Skema database belum lengkap')
            ->assertSee('php artisan migrate --force');
    }
}
