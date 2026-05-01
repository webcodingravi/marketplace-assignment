<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CategoryManage extends Component
{
    use WithFileUploads, WithPagination;

    public $name;

    public $slug;

    public $image;

    public $status = 'active';

    public $isOpen = false;

    public $categoryId;

    public $oldImage;

    public $isEdit = false;

    public $search = '';

    public $filterStatus = '';

    public $showTrashed = false;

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
            'slug' => 'required|unique:categories,slug,'.$this->categoryId,
            'image' => 'nullable|mimes:jpg,jpeg,png',
        ];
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

    public function edit($id)
    {
        try {
            $category = Category::findOrFail($id);
            $this->name = $category->name;
            $this->slug = $category->slug;
            $this->status = $category->status;
            $this->oldImage = $category->image;
            $this->categoryId = $category->id;
            $this->openModal();
            $this->isEdit = true;

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());
        }

    }

    public function save()
    {
        $this->validate();
        try {
            $imageName = $this->oldImage;
            if (! empty($this->image)) {
                $path = 'categories/'.$this->oldImage;
                if ($this->oldImage && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                $imageName = uniqid().'.'.$this->image->extension();
                $this->image->storeAs('categories', $imageName, 'public');
            }

            $category = Category::updateOrCreate(
                ['id' => $this->categoryId],
                [
                    'name' => $this->name,
                    'slug' => $this->slug,
                    'image' => $imageName,
                    'status' => $this->status,

                ]);

            if (! $this->categoryId) {
                session()->flash('success', "$category->name Successfully Created");
            } else {
                session()->flash('success', "$category->name Category Successfully Updated");

            }
            $this->closeModal();

        } catch (\Exception $e) {
            session()->flash('error', 'Server Error'.$e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Category::findOrFail($id)->delete();

            session()->flash('success', 'Category Successfully move to trash');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Category::onlyTrashed()->findOrFail($id)->restore();

            session()->flash('success', 'Category Successfully Restored');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());

        }
    }

    public function forceDelete($id)
    {
        try {
            $category = Category::onlyTrashed()->findOrFail($id);
            $path = 'categories/'.$category->image;
            if ($category->image && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $category->forceDelete();

            session()->flash('success', 'Category Successfully Permanently Deleted');

        } catch (\Exception $e) {
            session()->flash('error', 'server Error'.$e->getMessage());

        }
    }

    private function resetForm()
    {
        $this->reset(['name', 'slug', 'image', 'oldImage', 'status', 'categoryId', 'isEdit', 'isOpen']);
    }

    public function render()
    {
        $categories = Category::query()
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

        return view('admin.category-manage', compact('categories'))->layout('layouts.admin')->layoutData(['metaTitle' => 'Category - Admin']);
    }
}
