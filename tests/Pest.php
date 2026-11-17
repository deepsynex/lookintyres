<?php

use App\Feed\FeedBuilder;
use App\Feed\FeedRepository;
use App\Models\Company;
use App\Models\FieldProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/*
| Tests run on MySQL (api_test) like production (PLAN §2). Feed tests use small fixtures
| in tests/Fixtures and their own snapshot folders, so they never touch the dev snapshot.
*/

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/** Point the feed at isolated test folders and copy the fixtures in. */
function useTestFeed(?string $product = null, ?string $stock = null): void
{
    config([
        'feed.product_path' => 'feed-test/product.json',
        'feed.stock_path' => 'feed-test/stock.json',
        'feed.work_dir' => 'feed-work-test',
        'feed.cache_dir' => 'feed-cache-test',
    ]);
    foreach (['feed-test', 'feed-work-test', 'feed-cache-test'] as $d) {
        File::deleteDirectory(storage_path("app/private/$d"));
    }
    File::ensureDirectoryExists(storage_path('app/private/feed-test'));
    file_put_contents(storage_path('app/private/feed-test/product.json'), $product ?? file_get_contents(base_path('tests/Fixtures/product.json')));
    file_put_contents(storage_path('app/private/feed-test/stock.json'), $stock ?? file_get_contents(base_path('tests/Fixtures/stock.json')));
    app(FeedRepository::class)->refresh();
}

function buildTestFeed(): array
{
    $r = app(FeedBuilder::class)->build(force: true);
    app(FeedRepository::class)->refresh();

    return $r;
}

function seedApp(): void
{
    (new DatabaseSeeder)->run();
    // test-only Super Admin (the app itself ships no default logins)
    User::query()->firstOrCreate(['email' => 'admin@klever.ae'], ['name' => 'Test Admin', 'password' => 'Test-Only#Pass1'])->syncRoles(['super_admin']);
}

function superAdmin(): User
{
    return User::query()->where('email', 'admin@klever.ae')->firstOrFail();
}

function staffUser(): User
{
    $u = User::query()->firstOrCreate(['email' => 'staff@klever.ae'], ['name' => 'Staff', 'password' => 'Password1!']);
    $u->syncRoles(['staff']);

    return $u->refresh();
}

/** Make a company with a known key; returns [company, plainKey]. */
function companyWithKey(array $attrs = [], string $profile = 'retail'): array
{
    $c = Company::query()->create(array_merge([
        'company_name' => 'Test Co '.uniqid(),
        'company_code' => 'T'.strtoupper(substr(uniqid(), -6)),
        'field_profile_id' => FieldProfile::query()->where('code', $profile)->value('id'),
    ], $attrs));
    $key = $c->generateApiKey();

    return [$c->refresh(), $key];
}

/** The client portal can be switched off (bootstrap/providers.php); its tests are skipped then. */
function portalEnabled(): bool
{
    return array_key_exists('portal', Filament::getPanels());
}

function skipWithoutPortal(): void
{
    if (! portalEnabled()) {
        test()->markTestSkipped('Client portal is switched off.');
    }
}
