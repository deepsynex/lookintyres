<?php

namespace App\Feed;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Admin feed uploads with history.
 *
 * Every admin upload (or restore) first copies the CURRENT feed files into
 * storage/app/private/feed-archive/{Ymd_His}_{id}/ (with a meta.json), so old files are kept
 * and can be downloaded or restored later. New files are validated with the same rules as the
 * FTP feed and installed atomically (temp file + rename) so the builder never reads a half file.
 */
class FeedArchive
{
    public const TYPES = ['product', 'stock'];

    public function __construct(private readonly FeedBuilder $builder) {}

    public function root(): string
    {
        return storage_path('app/private/'.config('feed.archive_dir', 'feed-archive'));
    }

    public function currentPath(string $type): string
    {
        return $type === 'product' ? $this->builder->productPath() : $this->builder->stockPath();
    }

    /**
     * Copy the current files of the given types into a new archive version.
     *
     * @param  list<string>  $types
     */
    public function archiveCurrent(array $types, string $reason, ?string $by): ?string
    {
        $present = array_values(array_filter($types, fn ($t) => is_file($this->currentPath($t))));
        if ($present === []) {
            return null;
        }
        $id = now()->format('Ymd_His').'_'.Str::lower(Str::random(4));
        $dir = $this->root().DIRECTORY_SEPARATOR.$id;
        File::ensureDirectoryExists($dir);

        $files = [];
        foreach ($present as $type) {
            $src = $this->currentPath($type);
            $name = basename($src);
            copy($src, "$dir/$name");
            $files[$type] = ['name' => $name, 'size' => filesize($src), 'modified' => date(DATE_ATOM, filemtime($src))];
        }
        file_put_contents("$dir/meta.json", json_encode([
            'id' => $id,
            'archived_at' => now()->toIso8601String(),
            'reason' => $reason,
            'by' => $by,
            'files' => $files,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $id;
    }

    /**
     * Validate an uploaded file and install it as the current feed file (atomic).
     *
     * @return int rows in the new file
     */
    public function install(string $type, string $uploadedPath): int
    {
        if (! in_array($type, self::TYPES, true)) {
            throw new RuntimeException("Unknown feed type $type.");
        }
        $rows = $this->builder->validateFile($uploadedPath, $type);
        $this->guardType($type, $uploadedPath);

        $dest = $this->currentPath($type);
        File::ensureDirectoryExists(dirname($dest));
        $tmp = $dest.'.uploading';
        if (! copy($uploadedPath, $tmp) || ! @rename($tmp, $dest)) {
            @unlink($tmp);
            throw new RuntimeException("Could not write the $type file to the feed folder.");
        }

        return $rows;
    }

    /** Catch "product file uploaded into the stock slot" (and vice versa) early. */
    private function guardType(string $type, string $path): void
    {
        $head = (string) file_get_contents($path, false, null, 0, 4096);
        $looksStock = str_contains($head, '"STKLOC"') && ! str_contains($head, '"ITDESC"');
        if ($type === 'product' && $looksStock) {
            throw new InvalidFeedException('This looks like the STOCK file (it has STKLOC and no ITDESC). Upload it as the stock file.');
        }
        if ($type === 'stock' && str_contains($head, '"ITDESC"')) {
            throw new InvalidFeedException('This looks like the PRODUCT file (it has ITDESC). Upload it as the product file.');
        }
    }

    /** @return list<array{id: string, archived_at: string, reason: string, by: ?string, files: array}> newest first */
    public function versions(): array
    {
        if (! is_dir($this->root())) {
            return [];
        }
        $out = [];
        foreach (File::directories($this->root()) as $dir) {
            $meta = json_decode((string) @file_get_contents("$dir/meta.json"), true);
            if (is_array($meta) && isset($meta['id'])) {
                $out[] = $meta;
            }
        }
        usort($out, fn ($a, $b) => strcmp($b['id'], $a['id']));

        return $out;
    }

    public function versionFile(string $id, string $type): ?string
    {
        if (! preg_match('/^\d{8}_\d{6}_[a-z0-9]{4}$/', $id)) {
            return null; // never build paths from arbitrary input
        }
        $meta = json_decode((string) @file_get_contents($this->root()."/$id/meta.json"), true);
        $name = $meta['files'][$type]['name'] ?? null;
        $path = $name ? $this->root()."/$id/".basename($name) : null;

        return $path && is_file($path) ? $path : null;
    }

    /**
     * Restore an archived version: the current files are archived first, then replaced.
     *
     * @return array<string, int> rows per restored type
     */
    public function restore(string $id, ?string $by): array
    {
        $types = array_values(array_filter(self::TYPES, fn ($t) => $this->versionFile($id, $t) !== null));
        if ($types === []) {
            throw new RuntimeException('That archived version has no files.');
        }
        $this->archiveCurrent($types, "before restoring $id", $by);
        $rows = [];
        foreach ($types as $type) {
            $rows[$type] = $this->install($type, $this->versionFile($id, $type));
        }

        return $rows;
    }
}
