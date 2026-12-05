<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

class Narration
{
    public static function paths(): array
    {
        $paths = [];
        foreach (app('router')->getRoutes() as $route) {
            if (in_array('GET', $route->methods(), true) && $route->parameterNames() === []) {
                $paths[] = '/'.ltrim($route->uri(), '/');
            }
        }
        foreach ((new \App\Services\EventCatalog)->all() as $event) {
            $paths[] = '/programm/'.$event['id'];
        }
        $paths[] = '/programm?ansicht=archiv';
        return array_values(array_unique($paths));
    }

    public static function text(string $html): string
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($document);
        $main = $xpath->query('//main[@id="content"]')->item(0);
        if (!$main) {
            return '';
        }
        $excluded = './/script|.//style|.//form|.//button|.//nav|.//iframe|.//video|.//audio|.//svg|.//*[@hidden or @inert or @aria-hidden="true" or @data-narration or @data-carousel or @data-audio-exclude]|.//*[contains(concat(" ",normalize-space(@class)," ")," actions ") or contains(concat(" ",normalize-space(@class)," ")," external-url ")]';
        foreach (iterator_to_array($xpath->query($excluded, $main)) as $node) {
            $node->parentNode?->removeChild($node);
        }
        $blocks = $xpath->query('.//h1|.//h2|.//h3|.//h4|.//p|.//li|.//dt|.//dd|.//th|.//td|.//address|.//figcaption|.//time|.//*[contains(concat(" ",normalize-space(@class)," ")," date-block ")]', $main);
        $lines = [];
        foreach ($blocks as $block) {
            for ($parent = $block->parentNode; $parent && $parent !== $main; $parent = $parent->parentNode) {
                if ($parent instanceof DOMElement && in_array($parent->tagName, ['p', 'li', 'dt', 'dd', 'th', 'td', 'address', 'figcaption'], true)) {
                    continue 2;
                }
            }
            $parts = array_map(fn ($node) => $node->textContent, iterator_to_array($xpath->query('.//text()', $block)));
            $line = trim(preg_replace('/\s+/u', ' ', implode(' ', $parts)));
            $line = preg_replace('/\s+([,.!?;:])/u', '$1', $line);
            if ($line !== '') {
                $lines[] = preg_match('/[.!?…:]$/u', $line) ? $line : $line.'.';
            }
        }
        return implode("\n\n", $lines);
    }

    public static function recording(string $html, string $locale, string $path): ?array
    {
        $record = config('narration.pages.'.$locale)[$path] ?? null;
        if (!is_array($record) || ($record['source_sha256'] ?? '') !== hash('sha256', self::text($html))) {
            return null;
        }
        if (!preg_match('~^/assets/audio/[a-f0-9]{64}\.mp3$~', $record['src'] ?? '')
            || basename($record['src'], '.mp3') !== ($record['sha256'] ?? '')
            || !is_file(public_path(ltrim($record['src'], '/')))) {
            return null;
        }
        return $record;
    }
}
