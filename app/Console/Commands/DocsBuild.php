<?php

namespace App\Console\Commands;

use App\Models\ApiRequestLog;
use App\Models\Company;
use App\Models\FieldProfile;
use App\Support\Changelog;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Throwable;

/**
 * Generate the API docs with real example responses WITHOUT a standing demo account or a key in
 * .env: a temporary company (Retail fields) exists only while Scribe makes its example calls,
 * then it is permanently deleted together with any log rows. The customer API changelog is
 * appended to the docs page.
 */
#[Signature('docs:build')]
#[Description('Generate the Scribe API docs using a temporary example account (deleted afterwards)')]
class DocsBuild extends Command
{
    public function handle(): int
    {
        $company = Company::query()->create([
            'company_name' => 'Example Company',
            'company_code' => 'EXAMPLE-'.strtoupper(bin2hex(random_bytes(3))),
            'field_profile_id' => FieldProfile::query()->where('code', 'retail')->value('id'),
            'notes' => 'Temporary account used by `php artisan docs:build`. Deleted automatically.',
        ]);

        try {
            // API changelog (docs/api-changelog.md) is shown after the endpoints
            File::ensureDirectoryExists(base_path('.scribe'));
            File::put(base_path('.scribe/append.md'), Changelog::apiDocsMarkdown());
            config(['scribe.auth.use_value' => $company->generateApiKey()]);
            // example responses (pagination links etc.) show the live address, not the local one
            $base = rtrim((string) config('scribe.base_url'), '/');
            config(['app.url' => $base]);
            URL::forceRootUrl($base);
            URL::forceScheme((string) parse_url($base, PHP_URL_SCHEME) ?: 'https');
            $code = $this->call('scribe:generate', ['--force' => true, '--no-interaction' => true]);
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            $code = self::FAILURE;
        } finally {
            // Windows can refuse Scribe's final folder rename (file locks); finish the move by copying.
            $left = public_path('docs');
            if (is_dir($left)) {
                File::ensureDirectoryExists(public_path('vendor/scribe'));
                File::copyDirectory($left, public_path('vendor/scribe'));
                File::deleteDirectory($left);
                // ...and the link rewrite Scribe would have done after the move
                $view = resource_path('views/scribe/index.blade.php');
                if (is_file($view)) {
                    $html = File::get($view);
                    $html = preg_replace('#href="\.\./docs/css/(.+?)"#', 'href="{{ asset("/vendor/scribe/css/$1") }}"', $html);
                    $html = preg_replace('#src="\.\./docs/(js|images)/(.+?)"#', 'src="{{ asset("/vendor/scribe/$1/$2") }}"', $html);
                    $html = str_replace(['href="../docs/collection.json"', 'href="../docs/openapi.yaml"', 'url="../docs/openapi.yaml"'],
                        ['href="{{ route("scribe.postman") }}"', 'href="{{ route("scribe.openapi") }}"', 'url="{{ route("scribe.openapi") }}"'], $html);
                    File::put($view, $html);
                }
                $code = self::SUCCESS;
                $this->warn('Scribe could not move its assets (file lock); copied them to public/vendor/scribe instead.');
            }
            ApiRequestLog::query()->where('company_id', $company->id)->delete();
            $company->forceDelete();
            $this->info('Temporary example account removed.');
        }

        return $code;
    }
}
