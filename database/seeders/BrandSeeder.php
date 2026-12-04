<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Loads the brand list (code => name) from database/data/brands.json into the brands table.
 * Safe to run again after the file changes: existing codes get the new name, new codes are added,
 * nothing is deleted.  php artisan db:seed --class=BrandSeeder
 */
class BrandSeeder extends Seeder
{
    public const FILE = 'data/brands.json';

    public function run(): void
    {
        $list = json_decode((string) file_get_contents(database_path(self::FILE)), true);
        if (! is_array($list)) {
            throw new RuntimeException('database/'.self::FILE.' is not a valid {"CODE": "Name"} JSON object.');
        }

        $now = now();
        $rows = [];
        foreach ($list as $code => $name) {
            $code = trim((string) $code);
            $name = trim((string) $name);
            if ($code !== '' && $name !== '') {
                $rows[] = ['code' => $code, 'name' => $name, 'created_at' => $now, 'updated_at' => $now];
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('brands')->upsert($chunk, ['code'], ['name', 'updated_at']);
        }
        Brand::flushMap();
    }
}
