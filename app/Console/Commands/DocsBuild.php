<?php

namespace App\Console\Commands;

use App\Models\ApiRequestLog;
use App\Models\Company;
use App\Models\FieldProfile;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

/**
 * Generate the API docs with real example responses WITHOUT a standing demo account or a key in
 * .env: a temporary company (Retail fields) exists only while Scribe makes its example calls,
 * then it is permanently deleted together with any log rows.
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
            config(['scribe.auth.use_value' => $company->generateApiKey()]);
            $code = $this->call('scribe:generate', ['--force' => true, '--no-interaction' => true]);
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            $code = self::FAILURE;
        } finally {
            ApiRequestLog::query()->where('company_id', $company->id)->delete();
            $company->forceDelete();
            $this->info('Temporary example account removed.');
        }

        return $code;
    }
}
