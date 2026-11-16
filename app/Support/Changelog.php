<?php

namespace App\Support;

/**
 * Parses Keep-a-Changelog markdown (PLAN §10.3):
 *   docs/api-changelog.md  – customers (API contract changes only)
 *   CHANGELOG.md           – internal (all system changes)
 */
class Changelog
{
    public static function api(): array
    {
        return self::parse(base_path('docs/api-changelog.md'));
    }

    public static function internal(): array
    {
        return self::parse(base_path('CHANGELOG.md'));
    }

    /** @return list<array{version: string, date: ?string, sections: array<string, list<string>>}> */
    public static function parse(string $file): array
    {
        if (! is_file($file)) {
            return [];
        }
        $out = [];
        $current = null;
        $section = null;
        foreach (preg_split('/\R/', file_get_contents($file)) as $line) {
            if (preg_match('/^##\s+\[?([^\]\s]+)\]?(?:\s+-\s+(\d{4}-\d{2}-\d{2}))?/', $line, $m)) {
                if ($current) {
                    $out[] = $current;
                }
                $current = ['version' => $m[1], 'date' => $m[2] ?? null, 'sections' => []];
                $section = null;
            } elseif ($current && preg_match('/^###\s+(.+)/', $line, $m)) {
                $section = trim($m[1]);
                $current['sections'][$section] = [];
            } elseif ($current && $section && preg_match('/^\s*[-*]\s+(.+)/', $line, $m)) {
                $current['sections'][$section][] = trim($m[1]);
            }
        }
        if ($current) {
            $out[] = $current;
        }

        return array_values(array_filter($out, fn ($v) => strtolower($v['version']) !== 'unreleased'));
    }

    /**
     * The customer changelog as Markdown for the API docs page (Scribe "append.md"):
     * one heading per version so each release gets its own entry in the docs sidebar.
     */
    public static function apiDocsMarkdown(): string
    {
        $md = "# API changelog

"
            .'Current API version **'.config('api.contract_version').'**, also sent in every response as `X-API-Version`. '
            ."Breaking changes only ship in a new major version (a new `/v2` URL); `/v1` keeps running for at least 6 months after that.
";

        $entries = self::api();
        if ($entries === []) {
            return $md."
No entries yet.
";
        }
        foreach ($entries as $entry) {
            $md .= "
## {$entry['version']}".($entry['date'] ? " ({$entry['date']})" : '')."
";
            foreach ($entry['sections'] as $section => $items) {
                $md .= "
**{$section}**

".implode('', array_map(fn ($item) => "- {$item}
", $items));
            }
        }

        return $md;
    }

    public static function latestVersion(string $scope = 'api'): ?string
    {
        return ($scope === 'api' ? self::api() : self::internal())[0]['version'] ?? null;
    }
}
