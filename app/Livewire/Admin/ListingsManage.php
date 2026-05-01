<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ListingsManage extends Component
{
    use WithFileUploads, WithPagination;

    public $name;

    public $slug;

    public $type;

    public $price;

    public $description;

    public $country = 'india';

    public $state;

    public $city;

    public $area;

    public $status = 'active';

    public $category_id;

    public $sub_category_id;

    public $isOpen = false;

    public $isEdit = false;

    public $search = '';

    public $filterStatus = '';

    public $showTrashed = false;

    public $categories = [];

    public $subCategories = [];

    public $oldImage = [];

    public $images = [];

    public $listingId = null;

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetForm();
        $this->resetValidation();

    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedFilterCategory()
    {
        $this->resetPage();
    }

    public function updatedCategoryId($value)
    {
        $this->subCategories = SubCategory::where('category_id', $value)
            ->where('status', 'active')
            ->get();
    }

    protected function rules()
    {
        return [
            'name' => 'required|string',
            'slug' => 'required|string|unique:listings,slug,'.$this->listingId,
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

        ];
    }

    public function save()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $data = $this->only(['name', 'slug', 'category_id', 'sub_category_id', 'price', 'description', 'status', 'country', 'state', 'city', 'area', 'type']);
            $data['user_id'] = Auth::id();

            $listings = Listing::create($data);

            if (! empty($this->images)) {
                foreach ($this->images as $img) {
                    $ext = $img->extension();
                    $imageName = time().'_'.$this->slug.'_'.uniqid().'.'.$ext;
                    $img->storeAs('listings', $imageName, 'public');
                    $listings->listingImages()->create([
                        'listing_id' => $listings->id,
                        'image_name' => $imageName,
                    ]);
                }
            }

            DB::commit();
            $this->resetForm();
            session()->flash('success', 'Listing Product Successfully Created');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'server error'.$e->getMessage());
        }
    }

    public function mount()
    {
        try {
            // get category
            $this->categories = Category::orderBy('name', 'asc')->get();

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $listing = Listing::findOrFail($id);
            $this->name = $listing->name;
            $this->slug = $listing->slug;
            $this->type = $listing->type;
            $this->category_id = $listing->category_id;
            $this->sub_category_id = $listing->sub_category_id;
            $this->subCategories = SubCategory::where('category_id', $this->category_id)->get();
            $this->price = $listing->price;
            $this->description = $listing->description ?? '';
            $this->status = $listing->status;
            $this->oldImage = $listing->listingImages->pluck('image_name', 'id')->toArray();
            $this->country = $listing->country;
            $this->state = $listing->state;
            $this->city = $listing->city;
            $this->area = $listing->area;
            $this->listingId = $listing->id;
            $this->openModal();
            $this->isEdit = true;

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());
        }
    }

    public function listingImageDelete($id)
    {
        try {
            $image = ListingImage::findOrFail($id);
            if (! empty($image->image_name)) {
                //   old image delete
                Storage::disk('public')->delete('listings/'.$image->image_name);

            }
            $image->delete();

            $listing = Listing::with('listingImages')->find($this->listingId);

            $this->oldImage = $listing->listingImages
                ->pluck('image_name', 'id')
                ->toArray();

            session()->flash('success', "Image Deleted Successfully'");

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());
        }
    }

    public function update()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $userId = Auth::user()->id;
            $listing = Listing::where('user_id', $userId)
                ->where('id', $this->listingId)->firstOrFail();
            $data = $this->only(['name', 'slug', 'category_id', 'sub_category_id', 'price', 'description', 'status', 'country', 'state', 'city', 'area', 'type']);

            $listing->update($data);

            if (! empty($this->images)) {
                foreach ($this->images as $img) {
                    $ext = $img->extension();
                    $imageName = time().'_'.$this->slug.'_'.uniqid().'.'.$ext;
                    $img->storeAs('listings', $imageName, 'public');
                    $listing->listingImages()->create([
                        'listing_id' => $listing->id,
                        'image_name' => $imageName,
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Listing Product Successfully Updated');
            $this->resetForm();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'server error'.$e->getMessage());

        }

    }

    public function delete($id)
    {
        try {
            Listing::findOrFail($id)->delete();

            session()->flash('success', 'Listing Successfully move to trash');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Listing::onlyTrashed()->findOrFail($id)->restore();

            session()->flash('success', 'Listing Product Successfully Restored');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());

        }
    }

    public function forceDelete($id)
    {
        try {
            $listing = Listing::onlyTrashed()->findOrFail($id);

            foreach ($listing->listingImages as $img) {
                Storage::disk('public')->delete('listings/'.$img->image_name);
            }

            $listing->forceDelete();

            session()->flash('success', 'Listing Product Successfully Permanently Deleted');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());

        }
    }

    private function resetForm()
    {
        $this->reset(['name', 'slug', 'type', 'country', 'state', 'city', 'area', 'category_id', 'sub_category_id', 'price', 'description', 'images', 'oldImage', 'status',  'isEdit', 'isOpen']);

    }

    public function render()
    {
        $listings = Listing::with(['category:id,name', 'subCategory:id,name', 'listingImages:id,listing_id,image_name'])
            ->when($this->showTrashed, function ($query) {
                $query->onlyTrashed();
            })
            ->when(! $this->showTrashed, function ($query) {
                $query->withoutTrashed();
            })
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');

            })
            ->when($this->filterStatus !== '', function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.listings-manage', compact('listings'))->layout('layouts.admin')->layoutData(['metaTitle' => 'Listings - Admin']);
    }
}
