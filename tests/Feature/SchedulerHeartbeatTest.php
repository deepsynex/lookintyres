<?php

/* "Scheduler last ran": proves the server's cron job runs php artisan schedule:run. */

use App\Filament\Widgets\FeedHealth;
use App\Support\SchedulerHeartbeat;
use Illuminate\Console\Scheduling\Schedule;

it('stamps the heartbeat every minute through the scheduler', function () {
    $events = collect(app(Schedule::class)->events());
    $beat = $events->first(fn ($e) => $e->description === 'scheduler:heartbeat');

    expect($beat)->not->toBeNull()->and($beat->expression)->toBe('* * * * *');
    $beat->run(app());
    expect(SchedulerHeartbeat::lastRun()?->diffInSeconds(now(), true))->toBeLessThan(5);
});

it('shows the scheduler and feed check in /health: running, or not', function () {
    SchedulerHeartbeat::beat();
    SchedulerHeartbeat::beat('feed-check');
    $this->getJson('/api/v1/health')->assertJsonPath('scheduler.running', true)
        ->assertJsonStructure(['scheduler' => ['last_run', 'running'], 'feed' => ['last_check']]);

    $this->travel(10)->minutes();
    $this->getJson('/api/v2/health')->assertJsonPath('scheduler.running', false);
});

it('shows "Scheduler last ran" on the admin dashboard', function () {
    seedApp();
    SchedulerHeartbeat::beat();
    Livewire\Livewire::actingAs(superAdmin())->test(FeedHealth::class)
        ->assertSee('Scheduler last ran')->assertSee('Cron job OK');

    $this->travel(10)->minutes();
    Livewire\Livewire::actingAs(superAdmin())->test(FeedHealth::class)
        ->assertSee('Cron job not running');
});
