<?php

namespace App\View\Components;

use Closure;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class Input extends Component
{
    public string $name;
    public string $type;
    public string $label;
    public ?string $value;
    public ?string $placeholder;

    public function __construct(
        string $name,
        string $label = '',
        string $type = 'text',
        string $value = null,
        string $placeholder = ''
    ) {
        $this->name  = $name;
        $this->label = $label ?: ucfirst($name);
        $this->type  = $type;
        $this->value = $value;
        $this->placeholder = $placeholder;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input');
    }

    public function shouldRender(): bool
    {
        return Str::length($this->value) > 0;
    }
}
