<?php

namespace App\Support;

/**
 * Tailwind classes for the API docs (resources/views/scribe, resources/views/vendor/scribe), kept here once
 * because the docs repeat them in many places. resources/css/app.css scans this file (@source).
 */
final class DocsStyle
{
    /** Long-form text from intro.md and endpoint / field descriptions (typography plugin), incl. Scribe's <aside class="notice">. */
    public const PROSE = 'prose prose-slate max-w-none dark:prose-invert'
        .' prose-headings:font-heading prose-headings:tracking-tight prose-headings:text-klever-navy dark:prose-headings:text-white'
        .' prose-h2:mt-12 prose-h2:border-t prose-h2:border-slate-200 prose-h2:pt-10 dark:prose-h2:border-white/10'
        .' prose-a:text-blue prose-a:no-underline hover:prose-a:underline dark:prose-a:text-sky-300'
        .' prose-code:rounded prose-code:bg-slate-100 prose-code:px-1.5 prose-code:py-0.5 prose-code:font-mono prose-code:text-[0.85em] prose-code:font-medium prose-code:text-klever-navy prose-code:before:content-none prose-code:after:content-none'
        .' dark:prose-code:bg-white/10 dark:prose-code:text-sky-200'
        .' prose-pre:rounded-xl prose-pre:bg-klever-dark prose-pre:text-slate-100 prose-pre:ring-1 prose-pre:ring-white/10'
        .' prose-code:wrap-anywhere max-sm:prose-table:block max-sm:prose-table:overflow-x-auto' // phones: long code breaks, a wide table scrolls inside itself
        .' prose-table:text-sm prose-th:bg-slate-50 prose-th:px-3 prose-th:py-2 prose-td:px-3 prose-td:py-2 dark:prose-th:bg-white/5'
        .' [&_aside]:my-6 [&_aside]:rounded-xl [&_aside]:border-l-4 [&_aside]:border-blue [&_aside]:bg-blue/5 [&_aside]:px-5 [&_aside]:py-4 [&_aside]:text-sm [&_aside]:text-body dark:[&_aside]:bg-sky-400/10 dark:[&_aside]:text-slate-200';
}
