<div>

    <div class="absolute top-[10%] left-[50%]">
        <x-alert-message />
    </div>
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Categories</h2>
            <p class="text-gray-600 mt-1">Manage your categories</p>
        </div>

        <button wire:click="openModal"
            class="w-full sm:w-auto px-6 py-2 bg-[#4f46e5] rounded active:scale-95 duration-300 text-white transition-all flex items-center justify-center gap-2 ">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Category
        </button>
    </div>


    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 mb-6">
        <div class="flex md:flex-row flex-col md:justify-end items-center gap-4">



            <div>
                <button wire:click="$toggle('showTrashed')"
                    class="bg-[#4f46e5] rounded active:scale-95 duration-300 text-white transition-all px-6 py-2">
                    {{ $showTrashed ? 'Show Active' : 'Show Trash' }}
                </button>
            </div>

            <div>
                <select wire:model.live.debounce.500ms="filterStatus"
                    class="border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div>
                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search categories..."
                    class="border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-200 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">S.No.</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Category Name</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Slug</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Status</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Created Date</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($categories->isNotEmpty())
                        @foreach ($categories as $category)
                            <tr class=" border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                                    </p>


                                </td>

                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-20 h-20 bg-indigo-100 rounded-lg flex items-center justify-center">
                                            <img src="{{ asset('storage/categories/' . $category->image) }}"
                                                class="object-cover" alt="">

                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $category->name }}</p>

                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $category->slug }}</p>


                                </td>

                                <td class="py-4 px-4">
                                    @if ($category->status === 'active')
                                        <span
                                            class='px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold'>Active</span>
                                    @else
                                        <span
                                            class='px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-xs font-semibold'>Inactive</span>
                                    @endif


                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    {{ \Carbon\Carbon::parse($category->created_at)->format('d M Y') }}

                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <button wire:click="edit({{ $category->id }})"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        @if (!$showTrashed)
                                            <button wire:click="delete({{ $category->id }})"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @else
                                            <button wire:click="restore({{ $category->id }})"
                                                class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition inline-flex gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-rotate-ccw-icon lucide-rotate-ccw">
                                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg> Restore </button>

                                            <button wire:click="forceDelete({{ $category->id }})"
                                                class="p-2 text-rose-600 hover:bg-indigo-50 rounded-lg transition inline-flex gap-1"">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-badge-x-icon lucide-badge-x">
                                                    <path
                                                        d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                                                    <line x1="15" x2="9" y1="9" y2="15" />
                                                    <line x1="9" x2="15" y1="9"
                                                        y2="15" />
                                                </svg>

                                                force delete
                                            </button>
                                        @endif


                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center p-4">Empty Category</td>
                        </tr>
                    @endif


                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4">
            {{ $categories->links() }}
        </div>
    </div>

    {{-- open modal --}}
    @if ($isOpen)
        <div class="bg-black/50 flex fixed justify-center inset-0 items-center animate__animated animate__fadeIn">
            <div class="bg-white rounded md:w-6/12 w-full p-4 shadow-md animate__animated animate__zoomIn">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-semibold">{{ $isEdit ? 'Edit a Category' : 'Add a Category' }}</h1>
                    <button class="text-xl cursor-pointer" wire:click="closeModal">X</button>

                </div>
                <hr class="text-slate-200 my-4">

                <form wire:submit.prevent="save" class="flex flex-col gap-8">
                    <div class="flex gap-1 flex-col">
                        <label class="font-medium text-md text-slate-800">Category Name<span
                                class="text-rose-500">*</span></label>
                        <input type="text" wire:model.live.debounce.500ms="name"
                            class="border rounded-md border-slate-200 p-4 focus:outline-none"
                            placeholder="Enter Category Name...">
                        @error('name')
                            <span class="text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-1 flex-col">
                        <label class="font-medium text-md text-slate-800">Slug<span
                                class="text-rose-500">*</span></label>
                        <input type="text" wire:model="slug" readonly
                            class="border rounded-md border-slate-200 p-4 focus:outline-none" placeholder="Slug...">
                        @error('slug')
                            <span class="text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label
                            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-blue-500 transition">

                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16V4m0 0L3 8m4-4l4 4m6 4v8m0 0l-4-4m4 4l4-4" />
                                </svg>
                                <p class="text-sm text-gray-500">
                                    Click to upload image
                                </p>
                            </div>

                            <input type="file" wire:model="image" accept="image/*" class="hidden">


                        </label>
                        {{-- OLD IMAGE --}}
                        <div class="mt-3">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" class=" rounded border w-40">
                            @elseif($oldImage)
                                <img src="{{ asset('storage/categories/' . $oldImage) }}"class="rounded border w-40">
                            @endif
                        </div>

                        @error('image')
                            <span class="text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="flex gap-1 flex-col">
                        <label class="font-medium text-md text-slate-800">Status<span
                                class="text-rose-500">*</span></label>
                        <select wire:model="status" class="border rounded-md border-slate-200 p-4 focus:outline-none">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="flex gap-1 flex-col">

                        <button wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed"
                            wire:target={{ $isEdit ? 'update' : 'save' }}
                            class="px-4 py-2 bg-[#4f46e5] rounded active:scale-95 duration-300 text-white transition-all w-fit flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ $isEdit ? 'Update Category' : 'Add Category' }}</button>


                    </div>
                </form>

            </div>
        </div>
    @endif


</div>
