<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DatabaseSize
{
    /** @return array{bytes: int, quota: int, percent: float, log_rows: int, log_bytes: int} */
    public static function measure(): array
    {
        return Cache::remember('db-size', 600, function () {
            $db = DB::getDatabaseName();
            $rows = DB::select('SELECT table_name AS t, data_length + index_length AS b, table_rows AS r FROM information_schema.tables WHERE table_schema = ?', [$db]);
            $total = 0;
            $log = ['b' => 0, 'r' => 0];
            foreach ($rows as $row) {
                $total += (int) $row->b;
                if ($row->t === 'api_request_logs') {
                    $log = ['b' => (int) $row->b, 'r' => (int) $row->r];
                }
            }
            $quota = (int) Settings::get('db_quota_mb', 1024) * 1048576;

            return [
                'bytes' => $total,
                'quota' => $quota,
                'percent' => $quota ? round(100 * $total / $quota, 1) : 0.0,
                'log_rows' => $log['r'],
                'log_bytes' => $log['b'],
            ];
        });
    }
}
