<?php

/*
| A tyre size in the Shop keyword box, typed any way, becomes "205/55R16" (exact size); the other
| words stay as the search.
*/

use App\Feed\SizeSearch;

it('reads a tyre size however it is typed', function (string $typed) {
    expect(SizeSearch::split($typed))->toBe(['205/55R16', '']);
})->with(['205/55R16', '205/55r16', '205\55\16', '205\5516', '205 5516', '205 55 16', '205/55/16', '205-55-16', '20555R16', '2055516', '205/55 R16', '205/55ZR16', ' 205 / 55 R 16 ']);

it('keeps the other words and leaves codes and plain words alone', function () {
    expect(SizeSearch::split('michelin 205\55\16 pilot'))->toBe(['205/55R16', 'michelin pilot'])
        ->and(SizeSearch::split('265/65R17.5'))->toBe(['265/65R17.5', ''])
        ->and(SizeSearch::split('windforce'))->toBe([null, 'windforce'])
        ->and(SizeSearch::split('10043'))->toBe([null, '10043'])              // item code
        ->and(SizeSearch::split('1004321'))->toBe([null, '1004321'])          // 7 digits but no tyre size (ratio 43)
        ->and(SizeSearch::split('4908123456789'))->toBe([null, '4908123456789']) // long barcode-like code
        ->and(SizeSearch::split('R16 205'))->toBe([null, 'R16 205']);
});
