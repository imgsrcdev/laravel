<?php

namespace ImgSrc\Laravel;

use InvalidArgumentException;

/**
 * Builds (optionally signed) ImgSrc rendering URLs.
 *
 * Signatures mirror the server: s = md5(token + /encoded/path + ?sortedQuery).
 */
class UrlBuilder
{
    /**
     * @param  array<string, string|int|float>  $defaultParams
     */
    public function __construct(
        private string $baseUrl,
        private ?string $secureToken = null,
        private array $defaultParams = [],
    ) {
        if (trim($this->baseUrl) === '') {
            throw new InvalidArgumentException('ImgSrc: a serve url is required (set IMGSRC_URL).');
        }

        $this->baseUrl = rtrim($this->baseUrl, '/');
    }

    /**
     * @param  array<string, string|int|float>  $params
     */
    public function url(string $path, array $params = []): string
    {
        $path = ltrim($path, '/');
        $params = $this->mergeParams($params);

        if ($this->secureToken !== null && $this->secureToken !== '') {
            $params['s'] = $this->signature($path, $params);
        }

        $query = $this->query($params);

        return $this->baseUrl.$this->encodePath($path).($query === '' ? '' : '?'.$query);
    }

    /**
     * Generate a width-based srcset attribute value.
     *
     * @param  array<string, string|int|float>  $params
     * @param  list<int>  $widths
     */
    public function srcset(string $path, array $params = [], array $widths = []): string
    {
        $widths = $widths ?: [320, 640, 960, 1280, 1920, 2560];

        $entries = array_map(function (int $width) use ($path, $params) {
            unset($params['h']);

            return $this->url($path, [...$params, 'w' => $width]).' '.$width.'w';
        }, $widths);

        return implode(', ', $entries);
    }

    /**
     * @param  array<string, string|int|float>  $params
     */
    public function signature(string $path, array $params = []): string
    {
        unset($params['s']);

        $canonical = $this->encodePath(ltrim($path, '/'));
        $query = $this->query($params);

        return md5($this->secureToken.$canonical.($query === '' ? '' : '?'.$query));
    }

    /**
     * @param  array<string, string|int|float>  $params
     * @return array<string, string|int|float>
     */
    private function mergeParams(array $params): array
    {
        return [...$this->defaultParams, ...$params];
    }

    /**
     * @param  array<string, string|int|float>  $params
     */
    private function query(array $params): string
    {
        $signature = $params['s'] ?? null;
        unset($params['s']);

        ksort($params);

        if ($signature !== null) {
            $params['s'] = $signature;
        }

        return http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    private function encodePath(string $path): string
    {
        return '/'.implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
