<?php

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

test('supabase progress checks the named connection with a read-only query', function () {
    config(['database.connections.supabase_progress.url' => 'postgresql://example.test/postgres']);
    $connection = Mockery::mock(Connection::class);
    $connection->shouldReceive('getConfig')->with('sslmode')->once()->andReturn('require');
    $connection->shouldReceive('selectOne')->with('SELECT 1')->once()->andReturn((object) [1]);
    DB::partialMock()->shouldReceive('connection')->with('supabase_progress')->once()->andReturn($connection);

    $this->artisan('practice:check-database')
        ->expectsOutput('Supabase progress database connection verified.')
        ->assertSuccessful();
});

test('supabase progress handles an absent URL without opening a connection', function () {
    config(['database.connections.supabase_progress.url' => null]);
    DB::partialMock()->shouldReceive('connection')->with('supabase_progress')->never();

    $this->artisan('practice:check-database')
        ->expectsOutput('Supabase progress database URL is missing.')
        ->assertFailed();
});

test('supabase progress hides sensitive database errors', function () {
    config(['database.connections.supabase_progress.url' => 'postgresql://example.test/postgres']);
    $connection = Mockery::mock(Connection::class);
    $connection->shouldReceive('getConfig')->with('sslmode')->once()->andReturn('require');
    $connection->shouldReceive('selectOne')->with('SELECT 1')->once()->andThrow(new RuntimeException('private database details'));
    DB::partialMock()->shouldReceive('connection')->with('supabase_progress')->once()->andReturn($connection);

    $this->artisan('practice:check-database')
        ->expectsOutput('Supabase progress database connection failed.')
        ->doesntExpectOutputToContain('private database details')
        ->assertFailed();
});

test('supabase progress rejects an unencrypted connection', function () {
    config(['database.connections.supabase_progress.url' => 'postgresql://example.test/postgres?sslmode=disable']);

    $this->artisan('practice:check-database')
        ->expectsOutput('Supabase progress database requires SSL.')
        ->assertFailed();
});
