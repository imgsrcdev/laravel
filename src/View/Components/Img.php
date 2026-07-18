<?php

namespace ImgSrc\Laravel\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use ImgSrc\Laravel\ImgSrcManager;

class Img extends Component
{
    /**
     * @param  array<string, string|int|float>  $params
     */
    public function __construct(
        private ImgSrcManager $manager,
        public string $path,
        public ?int $width = null,
        public ?int $height = null,
        public string $alt = '',
        public array $params = [],
        public bool $responsive = true,
        public string $sizes = '100vw',
        public string $loading = 'lazy',
        public ?string $fit = null,
    ) {}

    public function src(): string
    {
        return $this->manager->url($this->path, $this->renderParams());
    }

    public function srcset(): ?string
    {
        if (! $this->responsive) {
            return null;
        }

        return $this->manager->srcset($this->path, $this->renderParams());
    }

    /**
     * @return array<string, string|int|float>
     */
    private function renderParams(): array
    {
        return array_filter([
            'w' => $this->width,
            'h' => $this->height,
            'fit' => $this->fit ?? ($this->width && $this->height ? 'crop' : null),
            ...$this->params,
        ], fn ($value) => $value !== null && $value !== '');
    }

    public function render(): View
    {
        return $this->view('imgsrc::components.img');
    }
}
