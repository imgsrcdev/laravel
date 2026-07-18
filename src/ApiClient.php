<?php

namespace ImgSrc\Laravel;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use SplFileInfo;

/**
 * Thin client for the ImgSrc management API (uploads, listing, purging).
 */
class ApiClient
{
    public function __construct(
        private string $apiUrl,
        private string $apiKey,
        private string $source,
    ) {
        if ($this->apiUrl === '' || $this->apiKey === '' || $this->source === '') {
            throw new InvalidArgumentException(
                'ImgSrc: api_url, api_key, and source are required for API calls (set IMGSRC_API_URL, IMGSRC_API_KEY, IMGSRC_SOURCE).',
            );
        }
    }

    /**
     * Upload a file to the source.
     *
     * @param  SplFileInfo|string  $file  A file instance or an absolute local path
     * @return array<string, mixed> The created asset
     */
    public function upload(SplFileInfo|string $file, ?string $path = null, bool $overwrite = false): array
    {
        $realPath = $file instanceof SplFileInfo ? $file->getRealPath() : $file;
        $name = $file instanceof SplFileInfo ? $file->getFilename() : basename($file);

        $response = $this->request()
            ->attach('file', file_get_contents($realPath) ?: '', $name)
            ->post($this->endpoint('assets'), array_filter([
                'path' => $path,
                'overwrite' => $overwrite ? '1' : null,
            ]))
            ->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    public function assets(?string $folder = null, ?string $search = null): array
    {
        return $this->request()
            ->get($this->endpoint('assets'), array_filter(['folder' => $folder, 'search' => $search]))
            ->throw()
            ->json() ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    public function asset(string $path): array
    {
        return $this->request()
            ->get($this->endpoint('assets/'.ltrim($path, '/')))
            ->throw()
            ->json('data') ?? [];
    }

    public function delete(string $path): bool
    {
        return $this->request()
            ->delete($this->endpoint('assets/'.ltrim($path, '/')))
            ->throw()
            ->successful();
    }

    /**
     * @return array<string, mixed>
     */
    public function sync(?string $folder = null): array
    {
        return $this->request()
            ->post($this->endpoint('sync').($folder !== null ? '?folder='.rawurlencode($folder) : ''))
            ->throw()
            ->json() ?? [];
    }

    public function purge(?string $path = null): bool
    {
        return $this->request()
            ->post($this->endpoint('purge'), array_filter(['path' => $path]))
            ->throw()
            ->successful();
    }

    public function response(string $method, string $uri, array $options = []): Response
    {
        return $this->request()->send($method, rtrim($this->apiUrl, '/').$uri, $options);
    }

    private function request(): PendingRequest
    {
        return Http::withToken($this->apiKey)
            ->acceptJson()
            ->timeout(30);
    }

    private function endpoint(string $suffix): string
    {
        return rtrim($this->apiUrl, '/').'/api/v1/sources/'.$this->source.'/'.$suffix;
    }
}
