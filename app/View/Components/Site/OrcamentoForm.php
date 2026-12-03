<?php

namespace App\View\Components\Site;

use App\Site\SiteCatalog;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OrcamentoForm extends Component
{
    /**
     * @param  array<int, string>  $interests
     */
    public function __construct(
        public string $idPrefix = 'orcamento',
        public array $interests = [],
    ) {
        if ($this->interests === []) {
            $this->interests = SiteCatalog::interestOptions();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.site.orcamento-form');
    }
}
