<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Listing;
use Livewire\Component;

class Home extends Component
{
    public $categories;

    public $trendingListings;

    public $cities = [];

    public $city;

    public $search;

    public function mount()
    {
        $this->categories = Category::has('listings')->where('status', 'active')->get();

        $this->trendingListings = Listing::where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        $this->cities = Listing::select('city')->distinct()->pluck('city');

    }

    public function searchListing()
    {
        if (! $this->city && ! $this->search) {
            session()->flash('error', 'Please select city or enter search');

            return;
        }

        return redirect('/listing/'.'?city='.$this->city.'&search='.$this->search);
    }

    public function render()
    {
        return view('home')->layout('layouts.app')->layoutData(['metaTitle' => 'Home - Marketplace']);
    }
}
