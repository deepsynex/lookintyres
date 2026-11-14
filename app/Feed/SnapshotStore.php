<?php

namespace App\Feed;

use App\Support\Settings;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Reads/writes built snapshots under storage/app/private/feed-cache/ (PLAN §3.1 steps 5–6).
 *
 * Layout:
 *   feed-cache/current.json            pointer {"id": "...", "hash": "..."} (switched atomically)
 *   feed-cache/{id}/meta.json          counts, hash, file info, built_at
 *   feed-cache/{id}/products.{php|ser} products keyed by ITCODE (normalised, with stock attached)
 *   feed-cache/{id}/stock.{php|ser}    raw stock rows (incl. orphans)
 *   feed-cache/{id}/facets.json        distinct values + counts per facet key
 *   feed-cache/{id}/full-{fieldsHash}.json.gz  pre-built full catalogue downloads
 *
 * Two formats behind one interface (§3.1 step 5):
 *   php       – var_export()ed array; compiled once and shared by OPcache (option A)
 *   serialize – igbinary when available, else PHP serialize (option B)
 */
class SnapshotStore
{
    public function root(): string
    {
        return storage_path('app/private/'.config('feed.cache_dir'));
    }

    public function dir(string $id): string
    {
        return $this->root().DIRECTORY_SEPARATOR.$id;
    }

    public function format(): string
    {
        return Settings::get('snapshot_format', config('feed.snapshot_format')) === 'serialize' ? 'serialize' : 'php';
    }

    /** @return array{id: string, hash: string}|null */
    public function currentPointer(): ?array
    {
        $file = $this->root().DIRECTORY_SEPARATOR.'current.json';
        if (! is_file($file)) {
            return null;
        }
        $data = json_decode((string) @file_get_contents($file), true);

        return is_array($data) && isset($data['id']) && is_dir($this->dir($data['id'])) ? $data : null;
    }

    /** Atomic switch: write temp file, then rename over the pointer. */
    public function switchTo(string $id, string $hash): void
    {
        File::ensureDirectoryExists($this->root());
        $tmp = $this->root().DIRECTORY_SEPARATOR.'current.json.'.getmypid().'.tmp';
        file_put_contents($tmp, json_encode(['id' => $id, 'hash' => $hash, 'switched_at' => now()->toIso8601String()]));
        if (! @rename($tmp, $this->root().DIRECTORY_SEPARATOR.'current.json')) {
            @unlink($tmp);
            throw new RuntimeException('Could not switch the current snapshot pointer.');
        }
        if (function_exists('opcache_invalidate')) {
            // New snapshot dir => new file paths, so OPcache never serves a stale array.
            @opcache_invalidate($this->root().DIRECTORY_SEPARATOR.'current.json', true);
        }
    }

    /** @return list<string> snapshot ids, newest first */
    public function list(): array
    {
        if (! is_dir($this->root())) {
            return [];
        }
        $ids = array_map('basename', File::directories($this->root()));
        $ids = array_values(array_filter($ids, fn ($id) => is_file($this->dir($id).'/meta.json')));
        rsort($ids);

        return $ids;
    }

    public function writeArray(string $id, string $name, array $data): void
    {
        $dir = $this->dir($id);
        File::ensureDirectoryExists($dir);

        if ($this->format() === 'php') {
            $path = "$dir/$name.php";
            file_put_contents($path, '<?php return '.var_export($data, true).';', LOCK_EX);
        } else {
            $path = "$dir/$name.ser";
            file_put_contents($path, function_exists('igbinary_serialize') ? 'IGB'.igbinary_serialize($data) : 'PHP'.serialize($data), LOCK_EX);
        }
    }

    public function readArray(string $id, string $name): array
    {
        $dir = $this->dir($id);
        if (is_file("$dir/$name.php")) {
            return require "$dir/$name.php";
        }
        if (is_file("$dir/$name.ser")) {
            $raw = file_get_contents("$dir/$name.ser");
            $igb = str_starts_with($raw, 'IGB');
            $raw = substr($raw, 3);
            $data = $igb ? igbinary_unserialize($raw) : unserialize($raw, ['allowed_classes' => false]);
            unset($raw); // free the read buffer before the request continues

            return is_array($data) ? $data : [];
        }

        throw new RuntimeException("Snapshot file $name missing in $id.");
    }

    public function writeJson(string $id, string $name, array $data): void
    {
        File::ensureDirectoryExists($this->dir($id));
        file_put_contents($this->dir($id)."/$name.json", json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    public function readJson(string $id, string $name): array
    {
        $file = $this->dir($id)."/$name.json";

        return is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
    }

    /** Keep the newest $keep snapshots (always keeping the current one). */
    public function prune(int $keep): void
    {
        $current = $this->currentPointer()['id'] ?? null;
        foreach (array_slice($this->list(), $keep) as $id) {
            if ($id !== $current) {
                File::deleteDirectory($this->dir($id));
            }
        }
    }
}
