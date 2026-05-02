<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SubCategory;
use Livewire\Component;
use Livewire\WithPagination;

class ListingPage extends Component
{
    use WithPagination;

    public $categories = [];

    public $subCategories = [];

    public $cities = [];

    public $selectedCategories = [];

    public $selectedSubCategories = [];

    public $selectedCities = [];

    public $categorySlug;

    public $subCategorySlug;

    public $search;

    public $city;

    public function updatedSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatedSelectedSubCategories()
    {
        $this->resetPage();
    }

    public function updatedSelectedCities()
    {
        $this->resetPage();
    }

    public function clearAllFilters()
    {
        $this->reset(['selectedCategories', 'selectedSubCategories', 'selectedCities', 'selectedCities']);
        $this->resetPage();
    }

    public function mount($categorySlug = null, $subCategorySlug = null)
    {

        $this->categorySlug = $categorySlug;
        $this->subCategorySlug = $subCategorySlug;

        $this->city = request()->query('city');
        $this->search = request()->query('search');

        $this->categories = Category::where('status', 'active')->get();
        $this->subCategories = SubCategory::where('status', 'active')->get();
        $this->cities = Listing::select('city')
            ->distinct()
            ->pluck('city');
    }

    public function render()
    {
        $listingProduct = Listing::with(['category', 'subCategory', 'listingImages'])->where('status', 'active')
            ->when($this->categorySlug, function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', $this->categorySlug);
                });
            })
            ->when(! empty($this->selectedCategories), function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('id', $this->selectedCategories);
                });
            })
            ->when($this->subCategorySlug, function ($query) {
                $query->whereHas('subCategory', function ($q) {
                    $q->where('slug', $this->subCategorySlug);
                });
            })
            ->when(! empty($this->selectedSubCategories), function ($query) {
                $query->whereHas('subCategory', function ($q) {
                    $q->where('id', $this->selectedSubCategories);
                });
            })
            ->when(! empty($this->selectedCities), function ($query) {
                $query->where('name', $this->selectedCities);

            })
            ->when($this->city, function ($query) {
                $query->where('city', $this->city);
            })

            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('description', 'like', "%{$this->search}%");
                });
            })

            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('listing-page', compact('listingProduct'))->layout('layouts.app')->layoutData(['metaTitle' => 'Listings - Marketplace']);
    }
}
