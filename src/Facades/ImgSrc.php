<?php

namespace ImgSrc\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use ImgSrc\Laravel\ImgSrcManager;

/**
 * @method static string url(string $path, array $params = [])
 * @method static string srcset(string $path, array $params = [], array $widths = [])
 * @method static array upload(\SplFileInfo|string $file, ?string $path = null, bool $overwrite = false)
 * @method static bool delete(string $path)
 * @method static array assets(?string $folder = null, ?string $search = null)
 * @method static array asset(string $path)
 * @method static array sync(?string $folder = null)
 * @method static bool purge(?string $path = null)
 *
 * @see ImgSrcManager
 */
class ImgSrc extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ImgSrcManager::class;
    }
}
