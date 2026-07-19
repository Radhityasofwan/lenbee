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
        string $rounded = 'rounded-2xl',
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
        $border = $this->border
            ? ($this->variant === 'soft'
                ? 'border border-brand-100/70 dark:border-slate-800/70'
                : 'border border-slate-200/70 dark:border-slate-800/70')
            : '';
        $bg = match ($this->variant) {
            'soft'    => 'bg-white/85 bg-gradient-brand-soft-12 dark:bg-slate-900/60 dark:bg-gradient-brand-soft-12',
            'outline' => 'bg-white/90 dark:bg-slate-950/70',
            'minimal' => 'bg-transparent shadow-none ' . ($this->border ? 'border-0' : ''),
            default   => 'bg-white/90 dark:bg-slate-950/70',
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
