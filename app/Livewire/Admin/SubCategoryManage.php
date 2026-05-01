<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class SubCategoryManage extends Component
{
    use WithPagination;

    public $name;

    public $slug;

    public $category_id;

    public $status = 'active';

    public $isOpen = false;

    public $SubCategoryId;

    public $showTrashed = false;

    public $isEdit = false;

    public $search = '';

    public $filterStatus = '';

    public $categories = [];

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

    protected function rules()
    {
        return [
            'name' => 'required|string',
            'slug' => 'required|unique:sub_categories,slug,'.$this->SubCategoryId,
            'category_id' => 'required',

        ];
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    // get Category
    public function mount()
    {
        try {
            $categories = Category::orderBy('name', 'asc')->get();

            $this->categories = $categories;
        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $SubCategory = SubCategory::findOrFail($id);
            $this->name = $SubCategory->name;
            $this->slug = $SubCategory->slug;
            $this->category_id = $SubCategory->category_id;
            $this->SubCategoryId = $SubCategory->id;
            $this->status = $SubCategory->status;
            $this->openModal();
            $this->isEdit = true;

        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    public function save()
    {
        $this->validate();
        try {
            $subCategory = SubCategory::updateOrCreate(
                ['id' => $this->SubCategoryId],

                [
                    'name' => $this->name,
                    'slug' => $this->slug,
                    'category_id' => $this->category_id,
                    'status' => $this->status,
                ]);

            if (! $this->SubCategoryId) {
                session()->flash('success', "$subCategory->name Successfully Created");
            } else {
                session()->flash('success', "$subCategory->name Category Successfully Updated");

            }
            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            SubCategory::findOrFail($id)->delete();

            session()->flash('success', 'Successfully Created');
        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            SubCategory::onlyTrashed()->findOrFail($id)->restore();

            session()->flash('success', 'Category Successfully move to trash');
        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());

        }
    }

    public function forceDelete($id)
    {
        try {
            SubCategory::onlyTrashed()->findOrFail($id)->forceDelete();

            session()->flash('success', 'Category Successfully Permanently Deleted');
        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    private function resetForm()
    {
        $this->reset(['name', 'slug', 'category_id', 'status',  'SubCategoryId', 'isOpen', 'isEdit']);
    }

    public function render()
    {
        $SubCategories = SubCategory::with('category:id,name')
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

        return view('admin.sub-category-manage', compact('SubCategories'))->layout('layouts.admin')->layoutData(['metaTitle' => 'Sub Category - Admin']);
    }
}
