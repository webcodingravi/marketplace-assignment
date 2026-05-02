<?php

namespace App\Livewire;

use App\Models\Listing;
use Livewire\Component;

class ListingDetail extends Component
{
    public $listing;

    public function mount($slug)
    {
        $this->listing = Listing::with(['category', 'subCategory', 'listingImages', 'user'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();
    }

    public function render()
    {
        return view('listing-detail')
            ->layout('layouts.app')
            ->layoutData(['metaTitle' => 'Listing Detail - Marketplace']);
    }
}
