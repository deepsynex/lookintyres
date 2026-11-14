<?php

namespace App\Jobs;

use App\Feed\FeedExport;
use App\Feed\FieldSet;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\URL;

/**
 * Large feed exports (> 5,000 rows) run in the background via the cron-driven queue.
 * The user gets a panel notification with a download link, kept for 7 days (PLAN §8.1).
 */
class ExportFeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $timeout = 600;

    public function __construct(public array $fields, public array $spec, public Model $user, public string $guard) {}

    public function handle(): void
    {
        $path = FeedExport::write(new FieldSet($this->fields), $this->spec);
        $url = URL::temporarySignedRoute('exports.download', now()->addDays(7), ['file' => basename($path), 'guard' => $this->guard, 'uid' => $this->user->getKey()]);

        Notification::make()->success()->title('Your export is ready')
            ->body(basename($path).' — the link is valid for 7 days.')
            ->actions([Action::make('download')->button()->url($url, shouldOpenInNewTab: true)])
            ->sendToDatabase($this->user);
    }
}
