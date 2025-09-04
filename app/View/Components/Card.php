<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public string $variant;
    public ?string $title;
    public ?string $subtitle;
    public ?string $icon;
    public ?string $href;
    public bool $clickable;
    public bool $loading;
    public string $padding;
    public string $rounded;
    public string $shadow;
    public bool $border;

    public function __construct(
        string $variant = 'default',
        string $title = null,
        string $subtitle = null,
        string $icon = null,
        string $href = null,
        bool $clickable = false,
        bool $loading = false,
        string $padding = 'p-4 md:p-5',
        string $rounded = 'rounded-xl',
        string $shadow = 'shadow-sm',
        bool $border = true
    ) {
        $this->variant   = $variant;
        $this->title     = $title;
        $this->subtitle  = $subtitle;
        $this->icon      = $icon;
        $this->href      = $href;
        $this->clickable = $clickable || filled($href);
        $this->loading   = $loading;
        $this->padding   = $padding;
        $this->rounded   = $rounded;
        $this->shadow    = $shadow;
        $this->border    = $border;
    }

    private function wrapperClasses(): string
    {
        $base   = "{$this->rounded} {$this->shadow} overflow-hidden";
        $border = $this->border ? 'border border-gray-200 dark:border-gray-800' : '';
        $bg = match ($this->variant) {
            'soft'    => 'bg-gray-50/80 dark:bg-gray-900/40',
            'outline' => 'bg-white dark:bg-gray-950',
            'minimal' => 'bg-transparent shadow-none ' . ($this->border ? 'border-0' : ''),
            default   => 'bg-white dark:bg-gray-950',
        };
        $hover = $this->clickable ? 'transition hover:shadow-md' : '';
        return trim("$base $border $bg $hover");
    }

    private function nodeTag(): string
    {
        return ($this->clickable && filled($this->href)) ? 'a' : 'div';
    }

    public function render()
    {
        // Kirim variabel turunan ke view agar TIDAK perlu memakai $component
        return view('components.card', [
            'wrapper' => $this->wrapperClasses(),
            'node'    => $this->nodeTag(),
        ]);
    }
}
