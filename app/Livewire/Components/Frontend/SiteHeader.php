<?php

namespace App\Livewire\Components\Frontend;

use App\Models\Category;
use Livewire\Component;

class SiteHeader extends Component
{
    public $categories = [];

    public function mount()
    {
        $this->categories = Category::has('listings')->with('subCategory')
            ->where('status', 'active')
            ->get();
    }

    public function render()
    {
        return view('components.frontend.site-header');
    }
}
