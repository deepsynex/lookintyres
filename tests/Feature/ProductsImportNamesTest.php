<?php

/*
| php artisan products:import-names <file>: proposed product names from a mapped Excel file
| ("TC Disc" column next to ITCODE), the same field as Feed → Products → Edit.
*/

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

beforeEach(function () {
    seedApp();
    useTestFeed();
    buildTestFeed(); // products A1 … A5
    DB::table('products')->insert(['code' => '0036', 'description' => 'LAUFEN 245/60R18', 'data' => '{"ITCODE":"0036"}', 'created_at' => now(), 'updated_at' => now()]);
    Product::query()->where('code', 'A2')->update(['proposed_name' => 'Old name A2']);
    Product::query()->where('code', 'A3')->update(['proposed_name' => 'Kept A3']);
});

/** An .xlsx like the "all products" export, with the mapped names in "TC Disc". */
function namesSheet(array $rows, array $head = ['ITCODE', 'TC Disc', 'ITDESC', 'PROPOSED_NAME']): string
{
    $file = storage_path('app/private/names-test.xlsx');
    $w = new Writer;
    $w->openToFile($file);
    $w->addRow(Row::fromValues($head));
    foreach ($rows as $r) {
        $w->addRow(Row::fromValues($r));
    }
    $w->close();

    return $file;
}

it('saves the TC Disc names, matches codes Excel turned into numbers, and leaves empty rows alone', function () {
    $file = namesSheet([
        ['A1', '  Michelin   Primacy 4 ', 'MICH 205', ''],
        ['A2', 'New name A2', 'X', 'Old name A2'],
        ['A3', '', 'X', 'Kept A3'],      // no mapped name: keeps its name
        [36, 'Laufen 245/60 R18 105T', 'X', ''], // "0036" in the feed
        ['NOPE', 'Unknown item', 'X', ''],
    ]);

    $this->artisan('products:import-names', ['file' => $file, '--dry-run' => true])
        ->expectsOutputToContain('Column "TC Disc": 4 rows with a name. New names: 2, changed: 1, already the same: 0.')
        ->expectsOutputToContain('1 skipped, not found in the products table: NOPE')
        ->expectsOutputToContain('Dry run: nothing saved.')
        ->assertSuccessful();
    expect(Product::query()->where('code', 'A1')->value('proposed_name'))->toBeNull();

    $this->artisan('products:import-names', ['file' => $file])->expectsOutputToContain('Saved 3 proposed names.')->assertSuccessful();

    $names = Product::query()->whereIn('code', ['A1', 'A2', 'A3', '0036'])->pluck('proposed_name', 'code');
    expect($names['A1'])->toBe('Michelin Primacy 4')
        ->and($names['A2'])->toBe('New name A2')
        ->and($names['A3'])->toBe('Kept A3')
        ->and($names['0036'])->toBe('Laufen 245/60 R18 105T')
        ->and(Product::proposedNames()['A1'])->toBe('Michelin Primacy 4');

    $this->artisan('products:import-names', ['file' => $file])
        ->expectsOutputToContain('New names: 0, changed: 0, already the same: 3.')->assertSuccessful();
});

it('skips a number that fits more than one item code', function () {
    DB::table('products')->insert(['code' => '036', 'description' => 'Other', 'data' => '{"ITCODE":"036"}', 'created_at' => now(), 'updated_at' => now()]);

    $this->artisan('products:import-names', ['file' => namesSheet([[36, 'Which one?', 'X', '']])])
        ->expectsOutputToContain('1 skipped, matching more than one item code: 36 (')->assertSuccessful();
    expect(Product::query()->whereIn('code', ['0036', '036'])->whereNotNull('proposed_name')->count())->toBe(0);
});

it('uses another column when asked, and says which headers are missing', function () {
    $file = namesSheet([['A1', 'From TC', 'X', 'From proposed']]);
    $this->artisan('products:import-names', ['file' => $file, '--column' => 'PROPOSED_NAME'])->assertSuccessful();
    expect(Product::query()->where('code', 'A1')->value('proposed_name'))->toBe('From proposed');

    $this->artisan('products:import-names', ['file' => namesSheet([['A1', 'x']], ['CODE', 'NAME'])])
        ->expectsOutputToContain('The first row needs the headers ITCODE and "PROPOSED_NAME"')->assertFailed();
});
