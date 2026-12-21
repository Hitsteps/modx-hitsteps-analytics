<?php
/** Shared, dependency-free policy for the MODX plugin and local acceptance checks. */
final class HitstepsAnalyticsPolicy
{
    public const SCRIPT_HOST = 'edgecdnplus.com';

    public static function normalizeCode($input): ?string
    {
        $input = (string) $input;
        if ($input === '') {
            return null;
        }
        if (preg_match('/\A([a-f0-9]{32})[a-z0-9]{0,5}\z/i', $input, $match)) {
            return strtolower($match[1]);
        }

        $parts = parse_url($input);
        if (!is_array($parts)
            || strcasecmp((string) ($parts['scheme'] ?? ''), 'https') !== 0
            || strcasecmp((string) ($parts['host'] ?? ''), self::SCRIPT_HOST) !== 0
            || ($parts['path'] ?? '') !== '/code'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port']) || isset($parts['fragment'])) {
            return null;
        }

        $query = str_replace('&amp;', '&', (string) ($parts['query'] ?? ''));
        $codeValues = [];
        $spaValues = [];
        foreach (explode('&', $query) as $pair) {
            if ($pair === '') {
                return null;
            }
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, '');
            $key = urldecode($key);
            if ($key === 'code') {
                $codeValues[] = urldecode($value);
            } elseif ($key === 'spa' && urldecode($value) === '1') {
                $spaValues[] = '1';
            } else {
                return null;
            }
        }
        if (count($codeValues) !== 1 || count($spaValues) > 1
            || !preg_match('/\A([a-f0-9]{32})[a-z0-9]{0,5}\z/i', $codeValues[0], $match)) {
            return null;
        }
        return strtolower($match[1]);
    }

    public static function scriptTag(string $code): string
    {
        return '<script src="https://' . self::SCRIPT_HOST . '/code?code=' . $code . '" async></script>';
    }

    public static function isHtml(string $output): bool
    {
        return preg_match('/<!doctype\s+html\b|<html\b/i', $output) === 1
            && stripos($output, '</head>') !== false;
    }

    public static function isHtmlContentType(string $contentType): bool
    {
        $mediaType = trim(explode(';', $contentType, 2)[0]);
        return strcasecmp($mediaType, 'text/html') === 0;
    }

    public static function isExcludedPath(string $path, string $prefixes): bool
    {
        foreach (preg_split('/[\r\n,]+/', $prefixes) ?: [] as $prefix) {
            $prefix = trim($prefix);
            if ($prefix !== '' && strncmp($path, $prefix, strlen($prefix)) === 0) {
                return true;
            }
        }
        return false;
    }

    public static function hasMatchingLoader(string $html, string $code): bool
    {
        foreach (self::scriptTags($html) as $script) {
            $attributes = $script['attributes'];
            if (!array_key_exists('src', $attributes)) {
                if (preg_match('/document\s*\.\s*createElement\s*\(\s*["\']script["\']\s*\)/i', $script['body'])
                    && preg_match('/\.\s*src\s*=/i', $script['body'])
                    && str_contains($script['body'], self::SCRIPT_HOST . '/code?code=' . $code)) {
                    return true;
                }
                continue;
            }
            $src = html_entity_decode($attributes['src'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $parts = parse_url($src);
            if (!is_array($parts)
                || strcasecmp((string) ($parts['scheme'] ?? ''), 'https') !== 0
                || strcasecmp((string) ($parts['host'] ?? ''), self::SCRIPT_HOST) !== 0
                || ($parts['path'] ?? '') !== '/code') {
                continue;
            }
            if (preg_match('/(?:^|&)code=([^&]*)/', (string) ($parts['query'] ?? ''), $match)
                && self::normalizeCode($match[1]) === $code) {
                return true;
            }
        }
        return false;
    }

    public static function inject(string $html, string $code): string
    {
        if (self::hasMatchingLoader($html, $code)) {
            return $html;
        }
        $tag = self::scriptTag($code);
        $headClose = self::findHeadClose($html);
        if ($headClose === null) {
            return $html;
        }
        return substr($html, 0, $headClose) . $tag . "\n" . substr($html, $headClose);
    }

    /** Return active parsed script tags, skipping inert/raw-text markup and script bodies. */
    private static function scriptTags(string $html): array
    {
        $found = [];
        $length = strlen($html);
        $templateDepth = 0;
        for ($offset = 0; $offset < $length;) {
            $start = strpos($html, '<', $offset);
            if ($start === false) {
                break;
            }
            if (substr($html, $start, 4) === '<!--') {
                $end = strpos($html, '-->', $start + 4);
                if ($end === false) {
                    break;
                }
                $offset = $end + 3;
                continue;
            }
            $tagEnd = self::tagEnd($html, $start);
            if ($tagEnd === null) {
                $offset = $start + 1;
                continue;
            }
            $tag = substr($html, $start, $tagEnd - $start + 1);
            if (preg_match('/^<\s*(\/?)\s*([a-z][a-z0-9:-]*)\b/i', $tag, $tagMatch)) {
                $closing = $tagMatch[1] === '/';
                $tagName = strtolower($tagMatch[2]);
                if (!$closing && in_array($tagName, ['script', 'noscript', 'title', 'textarea', 'style', 'xmp', 'iframe', 'noembed', 'noframes', 'plaintext'], true)) {
                    $isActiveScript = $tagName === 'script' && $templateDepth === 0;
                    $rawEnd = self::rawTextEnd($html, $tagName, $tagEnd + 1, $tagName === 'script');
                    if ($tagName === 'script') {
                        if ($rawEnd === null) {
                            if ($isActiveScript) {
                                $found[] = ['attributes' => self::parseAttributes(substr($tag, 7, -1)), 'body' => substr($html, $tagEnd + 1)];
                            }
                            break;
                        }
                        [$closeStart, $closeEnd] = $rawEnd;
                        if ($isActiveScript) {
                            $found[] = ['attributes' => self::parseAttributes(substr($tag, 7, -1)), 'body' => substr($html, $tagEnd + 1, $closeStart - $tagEnd - 1)];
                        }
                        $offset = $closeEnd;
                        continue;
                    }
                    if ($rawEnd === null) {
                        break;
                    }
                    $offset = $rawEnd;
                    continue;
                }
                if ($tagName === 'template') {
                    $templateDepth = max(0, $templateDepth + ($closing ? -1 : 1));
                    $offset = $tagEnd + 1;
                    continue;
                }
                if ($templateDepth > 0) {
                    $offset = $tagEnd + 1;
                    continue;
                }
            }
            $offset = $tagEnd + 1;
        }
        return $found;
    }

    /** Return a raw-text close offset, optionally including its start. */
    private static function rawTextEnd(string $html, string $tagName, int $offset, bool $withStart = false)
    {
        if (!preg_match('~</' . preg_quote($tagName, '~') . '\\s*>~i', $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            return null;
        }
        $start = $match[0][1];
        $end = $start + strlen($match[0][0]);
        return $withStart ? [$start, $end] : $end;
    }

    /** Find a tag's closing > without treating quoted attribute text as the end. */
    private static function tagEnd(string $html, int $start): ?int
    {
        $quote = null;
        $length = strlen($html);
        for ($i = $start + 1; $i < $length; ++$i) {
            $char = $html[$i];
            if ($quote !== null) {
                if ($char === $quote) {
                    $quote = null;
                }
            } elseif ($char === '"' || $char === "'") {
                $quote = $char;
            } elseif ($char === '>') {
                return $i;
            }
        }
        return null;
    }

    /** Parse actual attribute names; data-src can never masquerade as src. */
    private static function parseAttributes(string $source): array
    {
        $attributes = [];
        if (preg_match_all('/(?:^|\s)([a-z_:][a-z0-9:_.-]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'<>`]+)))?/i', $source, $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL)) {
            foreach ($matches as $match) {
                $name = strtolower($match[1]);
                $attributes[$name] = $match[2] ?? ($match[3] ?? ($match[4] ?? ''));
            }
        }
        return $attributes;
    }

    /** Locate the first real closing head tag, ignoring comments and script text. */
    private static function findHeadClose(string $html): ?int
    {
        $length = strlen($html);
        $templateDepth = 0;
        for ($offset = 0; $offset < $length;) {
            $start = strpos($html, '<', $offset);
            if ($start === false) {
                return null;
            }
            if (substr($html, $start, 4) === '<!--') {
                $end = strpos($html, '-->', $start + 4);
                if ($end === false) {
                    return null;
                }
                $offset = $end + 3;
                continue;
            }
            $tagEnd = self::tagEnd($html, $start);
            if ($tagEnd === null) {
                return null;
            }
            $tag = substr($html, $start, $tagEnd - $start + 1);
            if (preg_match('/^<\s*(\/?)\s*([a-z][a-z0-9:-]*)\b/i', $tag, $tagMatch)) {
                $closing = $tagMatch[1] === '/';
                $tagName = strtolower($tagMatch[2]);
                if (!$closing && in_array($tagName, ['script', 'noscript', 'title', 'textarea', 'style', 'xmp', 'iframe', 'noembed', 'noframes', 'plaintext'], true)) {
                    $rawEnd = self::rawTextEnd($html, $tagName, $tagEnd + 1);
                    if ($rawEnd === null) {
                        return null;
                    }
                    $offset = $rawEnd;
                    continue;
                }
                if ($tagName === 'template') {
                    $templateDepth = max(0, $templateDepth + ($closing ? -1 : 1));
                    $offset = $tagEnd + 1;
                    continue;
                }
                if ($templateDepth > 0) {
                    $offset = $tagEnd + 1;
                    continue;
                }
                if ($closing && $tagName === 'head') {
                    return $start;
                }
            }
            $offset = $tagEnd + 1;
        }
        return null;
    }

    public static function shouldInject(array $options): bool
    {
        return filter_var($options['tracking_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)
            && self::normalizeCode($options['site_code'] ?? '') !== null
            && in_array(strtoupper((string) ($options['method'] ?? 'GET')), ['GET', 'HEAD'], true)
            && ($options['context_key'] ?? '') !== 'mgr'
            && self::isHtmlContentType((string) ($options['content_type'] ?? ''))
            && !self::isExcludedPath((string) ($options['path'] ?? '/'), (string) ($options['excluded_paths'] ?? ''))
            && self::isHtml((string) ($options['output'] ?? ''));
    }
}
