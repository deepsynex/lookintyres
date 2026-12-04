<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Support\Actor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Stores from database/data/locations.csv (export of the ERP's location list: locode, loname,
 * notes, ccode, whchk). Adds new codes and sets the names of existing ones; the Enabled switch
 * is left as it is.
 */
class LocationSeeder extends Seeder
{
    public const FILE = 'data/locations.csv';

    public function run(): void
    {
        $fh = fopen(database_path(self::FILE), 'r');
        if ($fh === false) {
            throw new RuntimeException('database/'.self::FILE.' cannot be read.');
        }
        $head = array_map(fn ($h) => strtolower(trim((string) $h, " \t\n\r\0\x0B\u{FEFF}")), (array) fgetcsv($fh, escape: ''));
        $ci = array_search('locode', $head, true);
        $ni = array_search('loname', $head, true);
        if ($ci === false || $ni === false) {
            throw new RuntimeException('database/'.self::FILE.' needs the columns locode and loname.');
        }

        $now = now();
        $by = Schema::hasColumn('locations', 'created_by') ? ['created_by' => Actor::id(), 'updated_by' => Actor::id()] : [];
        $rows = [];
        while (($r = fgetcsv($fh, escape: '')) !== false) {
            $code = trim((string) ($r[$ci] ?? ''));
            $name = trim((string) ($r[$ni] ?? ''));
            if ($code !== '') {
                $rows[$code] = ['code' => mb_substr($code, 0, 20), 'name' => $name === '' ? null : mb_substr($name, 0, 100), 'created_at' => $now, 'updated_at' => $now] + $by;
            }
        }
        fclose($fh);

        DB::table('locations')->upsert(array_values($rows), ['code'], $by ? ['name', 'updated_at', 'updated_by'] : ['name', 'updated_at']);
        Location::flushMap();
    }
}
