<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * The API returns the JSON files as they are, so the field list and field profiles are no longer stored in the
 * database (the short filter names are a fixed list in App\Feed\FieldSet).
 *
 * Before dropping anything, every row is saved to storage/app/private/backups/api-fields-<time>.json and .sql.
 * `migrate:rollback` re-creates the tables and puts the rows back from the newest backup.
 */
return new class extends Migration
{
    private const TABLES = ['api_fields', 'field_profiles', 'field_profile_items'];

    public function up(): void
    {
        $this->backup();

        if (Schema::hasColumn('companies', 'field_profile_id')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropConstrainedForeignId('field_profile_id');
            });
        }
        if (Schema::hasColumn('companies', 'allowed_fields')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('allowed_fields');
            });
        }
        Schema::dropIfExists('field_profile_items');
        Schema::dropIfExists('field_profiles');
        Schema::dropIfExists('api_fields');
    }

    public function down(): void
    {
        Schema::create('api_fields', function (Blueprint $table) {
            $table->id();
            $table->string('json_key', 50)->nullable();
            $table->string('api_key', 50)->index();
            $table->string('label', 100);
            $table->string('type', 20)->default('string');
            $table->string('group', 20)->default('Basic');
            $table->boolean('is_sensitive')->default(false);
            $table->boolean('is_default')->default(true);
            $table->boolean('filterable')->default(true);
            $table->boolean('sortable')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('description')->nullable();
            $table->auditColumns();
        });
        Schema::create('field_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 50)->index();
            $table->string('description')->nullable();
            $table->auditColumns();
        });
        Schema::create('field_profile_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_field_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['field_profile_id', 'api_field_id']);
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('field_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->json('allowed_fields')->nullable();
        });

        $latest = collect(File::glob(storage_path('app/private/backups/api-fields-*.json')))->sort()->last();
        if (! $latest) {
            return;
        }
        $data = json_decode((string) File::get($latest), true);
        foreach (self::TABLES as $t) {
            foreach (array_chunk($data[$t] ?? [], 200) as $chunk) {
                DB::table($t)->insert($chunk);
            }
        }
        foreach ($data['companies'] ?? [] as $c) {
            DB::table('companies')->where('id', $c['id'])->update([
                'field_profile_id' => $c['field_profile_id'],
                'allowed_fields' => $c['allowed_fields'],
            ]);
        }
    }

    private function backup(): void
    {
        $data = [];
        foreach (self::TABLES as $t) {
            $data[$t] = Schema::hasTable($t) ? DB::table($t)->orderBy('id')->get()->map(fn ($r) => (array) $r)->all() : [];
        }
        $data['companies'] = Schema::hasColumn('companies', 'field_profile_id')
            ? DB::table('companies')->orderBy('id')->get(['id', 'field_profile_id', 'allowed_fields'])->map(fn ($r) => (array) $r)->all()
            : [];
        if (! array_filter($data)) {
            return; // nothing stored (fresh database): nothing to back up
        }

        $dir = storage_path('app/private/backups');
        File::ensureDirectoryExists($dir);
        $name = $dir.'/api-fields-'.date('Ymd_His');

        File::put($name.'.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        $pdo = DB::connection()->getPdo();
        $q = fn ($v) => $v === null ? 'NULL' : (is_int($v) || is_float($v) ? (string) $v : $pdo->quote((string) $v));
        $sql = ['-- Backup of '.implode(', ', self::TABLES).' and companies.field_profile_id / allowed_fields, '.date('c')];
        foreach (self::TABLES as $t) {
            foreach ($data[$t] as $row) {
                $sql[] = 'INSERT INTO `'.$t.'` (`'.implode('`, `', array_keys($row)).'`) VALUES ('.implode(', ', array_map($q, $row)).');';
            }
        }
        foreach ($data['companies'] as $c) {
            $sql[] = 'UPDATE `companies` SET `field_profile_id` = '.$q($c['field_profile_id']).', `allowed_fields` = '.$q($c['allowed_fields']).' WHERE `id` = '.(int) $c['id'].';';
        }
        File::put($name.'.sql', implode("\n", $sql)."\n");
    }
};
