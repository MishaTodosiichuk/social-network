<?php

namespace App\Support;

final class RichTextSanitizer
{
    private const ALLOWED_TAGS = '<p><br><strong><em><ul><ol><li><blockquote><h2><h3><a>';

    private const ALLOWED_SCHEMES = ['http', 'https', 'mailto'];

    private const MAX_INPUT_LENGTH = 100_000;

    public function sanitize(mixed $html): string
    {
        if (! is_string($html) || $html === '') {
            return '';
        }

        if (mb_strlen($html) > self::MAX_INPUT_LENGTH) {
            $html = mb_substr($html, 0, self::MAX_INPUT_LENGTH);
        }

        $cleaned = preg_replace(
            '#<(script|style|iframe|object|embed|form|input|textarea|button)\b[^>]*>.*?</\1>#is',
            '',
            $html,
        ) ?? $html;

        $cleaned = strip_tags($cleaned, self::ALLOWED_TAGS);

        $cleaned = preg_replace_callback(
            '#<([a-z0-9]+)(\s+[^>]*)?>#i',
            fn (array $matches): string => $this->sanitizeTag($matches[1], $matches[2] ?? ''),
            $cleaned,
        ) ?? $cleaned;

        return $cleaned;
    }

    private function sanitizeTag(string $tagName, string $rawAttributes): string
    {
        $tag = strtolower($tagName);

        if ($tag !== 'a') {
            return '<'.$tag.'>';
        }

        $attributes = $this->parseAttributes($rawAttributes);
        $resultAttributes = [];

        if (isset($attributes['href']) && $this->isSafeUrl($attributes['href'])) {
            $resultAttributes['href'] = $attributes['href'];
        }

        $isBlankTarget = isset($attributes['target']) && strtolower($attributes['target']) === '_blank';
        if ($isBlankTarget) {
            $resultAttributes['target'] = '_blank';
        }

        $relTokens = [];
        if (isset($attributes['rel']) && trim($attributes['rel']) !== '') {
            $relTokens = preg_split('/\s+/', trim($attributes['rel'])) ?: [];
        }

        if ($isBlankTarget) {
            foreach (['noopener', 'noreferrer'] as $required) {
                if (! in_array($required, $relTokens, true)) {
                    $relTokens[] = $required;
                }
            }
        }

        if ($relTokens !== []) {
            $resultAttributes['rel'] = implode(' ', $relTokens);
        }

        if ($resultAttributes === []) {
            return '<a>';
        }

        $parts = [];
        foreach ($resultAttributes as $name => $value) {
            $escapedValue = htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $parts[] = $name.'="'.$escapedValue.'"';
        }

        return '<a '.implode(' ', $parts).'>';
    }

    /**
     * @return array<string, string>
     */
    private function parseAttributes(string $rawAttributes): array
    {
        $attributes = [];

        preg_match_all(
            '#([a-zA-Z0-9:-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+))#',
            $rawAttributes,
            $matches,
            PREG_SET_ORDER,
        );

        foreach ($matches as $match) {
            $name = strtolower($match[1]);
            $value = $match[2] !== ''
                ? $match[2]
                : ($match[3] !== '' ? $match[3] : ($match[4] ?? ''));

            $attributes[$name] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return $attributes;
    }

    private function isSafeUrl(string $url): bool
    {
        $trimmed = trim($url);

        if ($trimmed === '') {
            return false;
        }

        if (str_starts_with($trimmed, '/') || str_starts_with($trimmed, '#') || str_starts_with($trimmed, '?')) {
            return true;
        }

        $cleanForScheme = preg_replace('/[\x00-\x1F\x7F\s]+/', '', $trimmed) ?? $trimmed;

        if (! str_contains($cleanForScheme, ':')) {
            return true;
        }

        $scheme = strtolower((string) strtok($cleanForScheme, ':'));

        return in_array($scheme, self::ALLOWED_SCHEMES, true);
    }
}
