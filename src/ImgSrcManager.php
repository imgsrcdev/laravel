<?php

namespace ImgSrc\Laravel;

use SplFileInfo;

/**
 * Entry point behind the ImgSrc facade: URL building plus management API.
 */
class ImgSrcManager
{
    private ?UrlBuilder $urlBuilder = null;

    private ?ApiClient $apiClient = null;

    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(private array $config) {}

    /**
     * Build a rendering URL (signed automatically when a token is configured).
     *
     * @param  array<string, string|int|float>  $params
     */
    public function url(string $path, array $params = []): string
    {
        return $this->urls()->url($path, $params);
    }

    /**
     * Build a width-descriptor srcset attribute value.
     *
     * @param  array<string, string|int|float>  $params
     * @param  list<int>  $widths
     */
    public function srcset(string $path, array $params = [], array $widths = []): string
    {
        return $this->urls()->srcset($path, $params, $widths ?: ($this->config['srcset_widths'] ?? []));
    }

    /**
     * @return array<string, mixed>
     */
    public function upload(SplFileInfo|string $file, ?string $path = null, bool $overwrite = false): array
    {
        return $this->api()->upload($file, $path, $overwrite);
    }

    public function delete(string $path): bool
    {
        return $this->api()->delete($path);
    }

    /**
     * @return array<string, mixed>
     */
    public function assets(?string $folder = null, ?string $search = null): array
    {
        return $this->api()->assets($folder, $search);
    }

    /**
     * @return array<string, mixed>
     */
    public function asset(string $path): array
    {
        return $this->api()->asset($path);
    }

    /**
     * @return array<string, mixed>
     */
    public function sync(?string $folder = null): array
    {
        return $this->api()->sync($folder);
    }

    public function purge(?string $path = null): bool
    {
        return $this->api()->purge($path);
    }

    public function urls(): UrlBuilder
    {
        return $this->urlBuilder ??= new UrlBuilder(
            (string) ($this->config['url'] ?? ''),
            $this->config['secure_url_token'] ?? null,
            $this->config['default_params'] ?? [],
        );
    }

    public function api(): ApiClient
    {
        return $this->apiClient ??= new ApiClient(
            (string) ($this->config['api_url'] ?? ''),
            (string) ($this->config['api_key'] ?? ''),
            (string) ($this->config['source'] ?? ''),
        );
    }
}
