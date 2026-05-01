<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Listing;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalCategory;

    public $totalListing;

    public function mount()
    {
        $this->totalCategory = Category::count();
        $this->totalListing = Listing::count();
    }

    public function render()
    {
        return view('admin.dashboard')->layout('layouts.admin')->layoutData(['metaTitle' => 'Dashboard - Admin']);
    }
}
