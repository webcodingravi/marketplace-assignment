@push('style')
    <style>
        .fr-wrapper {
            min-height: 250px !important;
        }
    </style>
@endpush

<div>

    <div class="absolute top-[10%] left-[50%]">
        <x-alert-message />
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Product Listings</h2>
            <p class="text-gray-600 mt-1">Manage your Product listings</p>
        </div>

        <button wire:click="openModal"
            class="w-full sm:w-auto px-6 py-2 bg-[#4f46e5] rounded active:scale-95 duration-300 text-white transition-all flex items-center justify-center gap-2 ">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Listing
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
                <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search Listing..."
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
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Title</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Slug</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Category</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Sub Category</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Created By</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Status</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Created Date</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($listings->isNotEmpty())
                        @foreach ($listings as $listing)
                            <tr class=" border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ ($listings->currentPage() - 1) * $listings->perPage() + $loop->iteration }}
                                    </p>


                                </td>

                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        @if (!empty($listing->listingImages[0]))
                                            <div
                                                class="w-20 h-20 bg-indigo-100 rounded-lg flex items-center justify-center">
                                                <img src="{{ asset('storage/listings/' . $listing->listingImages[0]['image_name']) }}"
                                                    class="object-cover" alt="">
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $listing->name }}</p>

                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $listing->slug }}</p>


                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $listing->category->name ?? '' }}</p>


                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $listing->subCategory->name ?? '' }}</p>


                                </td>

                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $listing->user->name }}</p>


                                </td>

                                <td class="py-4 px-4">
                                    @if ($listing->status === 'active')
                                        <span
                                            class='px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold'>Active</span>
                                    @else
                                        <span
                                            class='px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-xs font-semibold'>Inactive</span>
                                    @endif


                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    {{ \Carbon\Carbon::parse($listing->created_at)->format('d M Y') }}

                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <button wire:click="edit({{ $listing->id }})"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        @if (!$showTrashed)
                                            <button wire:click="delete({{ $listing->id }})"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @else
                                            <button wire:click="restore({{ $listing->id }})"
                                                class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition inline-flex gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-rotate-ccw-icon lucide-rotate-ccw">
                                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                    <path d="M3 3v5h5" />
                                                </svg> Restore </button>

                                            <button wire:click="forceDelete({{ $listing->id }})"
                                                class="p-2 text-rose-600 hover:bg-indigo-50 rounded-lg transition inline-flex gap-1"">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-badge-x-icon lucide-badge-x">
                                                    <path
                                                        d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                                                    <line x1="15" x2="9" y1="9"
                                                        y2="15" />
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
                            <td colspan="8" class="text-center p-4">Empty Listings</td>
                        </tr>
                    @endif


                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4">
            {{ $listings->links() }}
        </div>
    </div>

    {{-- open modal --}}
    @if ($isOpen)
        <div class="bg-black/50 flex fixed justify-center inset-0 items-center animate__animated animate__fadeIn">
            <div
                class="bg-white rounded md:w-6/12 w-full p-4 shadow-md animate__animated animate__zoomIn overflow-y-auto h-[800px]">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-semibold">{{ $isEdit ? 'Edit Listing' : 'Add Listing' }}</h1>
                    <button class="text-xl cursor-pointer" wire:click="closeModal">X</button>

                </div>
                <hr class="text-slate-200 my-4">

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}" class="flex flex-col gap-8">
                    <div class="lg:grid grid-cols-2 gap-4">
                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Title<span
                                    class="text-rose-500">*</span></label>
                            <input type="text" wire:model.live.debounce.500ms="name"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Enter Title...">
                            @error('name')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror


                        </div>

                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Slug<span
                                    class="text-rose-500">*</span></label>
                            <input type="text" wire:model="slug" readonly
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Slug...">
                            @error('slug')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <div class="lg:grid grid-cols-2 gap-4">
                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Type<span
                                    class="text-rose-500">*</span></label>
                            <select wire:model="type"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none">
                                <option value="product">Product</option>
                                <option value="service">Service</option>
                            </select>
                            @error('type')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Category<span
                                    class="text-rose-500">*</span></label>
                            <select wire:model.live="category_id"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Enter Category Name...">
                                <option value="">---Select Category---</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>





                    <div class="lg:grid grid-cols-2 gap-4">
                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Sub Category<span
                                    class="text-rose-500">*</span></label>
                            <select wire:model="sub_category_id"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none">
                                <option value="">---Select Category---</option>
                                @foreach ($subCategories as $subCategory)
                                    <option value="{{ $subCategory->id }}">{{ $subCategory->name }}</option>
                                @endforeach

                            </select>

                            @error('sub_category_id')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>




                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Country<span
                                    class="text-rose-500">*</span></label>
                            <select wire:model="country"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none">
                                <option value="india">India</option>
                            </select>
                            @error('country')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>




                    <div class="lg:grid grid-cols-2 gap-4">
                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">State<span
                                    class="text-rose-500">*</span></label>
                            <input type="text" wire:model="state"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Enter State...">
                            @error('state')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">City<span
                                    class="text-rose-500">*</span></label>
                            <input type="text" wire:model="city"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Enter City...">
                            @error('city')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <div class="lg:grid grid-cols-2 gap-4">

                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Area</label>
                            <input type="text" wire:model="area"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none"
                                placeholder="Enter Area...">

                        </div>

                        <div class="flex gap-1 flex-col">
                            <label class="font-medium text-md text-slate-800">Price</label>
                            <input type="number" step="0.2" wire:model="price"
                                class="border rounded-md border-slate-200 p-4 focus:outline-none" placeholder="0.0">
                            @error('price')
                                <span class="text-rose-500">{{ $message }}</span>
                            @enderror

                        </div>
                    </div>



                    <div class="flex gap-1 flex-col" x-data x-init="const editor2 = new FroalaEditor('#description', {
                        events: {
                            contentChanged: function() {
                                @this.set('description', this.html.get())
                            }
                        }
                    });
                    setTimeout(() => {
                        editor2.html.set(@js($description));
                    }, 50);" wire:ignore>
                        <label class="font-medium text-md text-slate-800">Description</label>
                        <div id="description"></div>

                        @error('description')
                            <span class="text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="flex gap-1 flex-col my-8" x-data="{
                        isUploading: false,
                        uploadProgress: 0,
                        previewImages: [],
                        handleFileInput(event) {
                            const files = event.target.files;
                            this.previewImages = [];

                            for (let i = 0; i < files.length; i++) {
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.previewImages.push(e.target.result);
                                };
                                reader.readAsDataURL(files[i]);
                            }

                            this.isUploading = true;
                            this.uploadProgress = 0;
                            const interval = setInterval(() => {
                                if (this.uploadProgress >= 100) {
                                    clearInterval(interval);
                                    setTimeout(() => {
                                        this.isUploading = false;
                                    }, 500);
                                } else {
                                    this.uploadProgress += Math.random() * 40;
                                }
                            }, 300);
                        },
                        removePreview(index) {
                            this.previewImages.splice(index, 1);
                        }
                    }">
                        <label class="font-medium text-md text-slate-800">Product Image<span
                                class="text-rose-500">*</span></label>

                        <div class="border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-lg p-6 transition cursor-pointer bg-slate-50 hover:bg-indigo-50"
                            @dragover.prevent="$el.classList.add('border-indigo-500', 'bg-indigo-50')"
                            @dragleave.prevent="$el.classList.remove('border-indigo-500', 'bg-indigo-50')"
                            @drop.prevent="
                                    $el.classList.remove('border-indigo-500', 'bg-indigo-50');
                                    const files = $event.dataTransfer.files;
                                    if (files.length > 0) {
                                        document.querySelector('input[type=file][accept^=image]').files = files;
                                        handleFileInput({target: {files: files}});
                                    }
                                ">
                            <input type="file" wire:model="images" multiple accept="image/*"
                                @change="handleFileInput($event)" class="hidden" id="fileInput">
                            <div class="text-center" @click="document.getElementById('fileInput').click()">
                                <svg class="w-12 h-12 mx-auto text-slate-400 mb-2" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <p class="text-slate-600 font-medium">Drag or click to upload images</p>
                                <p class="text-slate-500 text-sm">PNG, JPG, GIF up to 10MB</p>
                            </div>
                        </div>

                        <div x-show="isUploading && uploadProgress < 100" class="mt-3">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-slate-600">Uploading...</span>
                                <span class="text-sm font-semibold text-indigo-600"
                                    x-text="Math.min(uploadProgress, 100).toFixed(0) + '%'"></span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2.5">
                                <div class="bg-indigo-500 h-2.5 rounded-full transition-all duration-300"
                                    :style="`width: ${Math.min(uploadProgress, 100)}%`"></div>
                            </div>
                        </div>

                        <div x-show="previewImages.length > 0" class="mt-4">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-sm font-semibold text-slate-800">Preview Images</h3>
                                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded"
                                    x-text="previewImages.length + ' selected'"></span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                <template x-for="(image, index) in previewImages" :key="index">
                                    <div class="relative group">
                                        <img :src="image" :alt="'Preview ' + (index + 1)"
                                            class="w-full h-24 object-cover rounded-lg border border-slate-200 shadow-sm">
                                        <button type="button" @click="removePreview(index)"
                                            class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        @if (!empty($oldImage))
                            <div class="flex gap-6 mt-6">
                                @foreach ($oldImage as $index => $image)
                                    <div>
                                        <img src="{{ asset('storage/listings/' . $image) }}" alt=""
                                            class="h-[100px]">
                                        <div class="mt-2">

                                            <button type="button"
                                                wire:click="listingImageDelete({{ $index }})"
                                                class="px-4 py-2 rounded bg-rose-500 active:scale-90 transition-all duration-200 text-white">
                                                <i class="ri-delete-bin-line"></i> Delete</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @endif
                        @error('images')
                            <span class="text-rose-500 text-sm mt-2">{{ $message }}</span>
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
                            {{ $isEdit ? 'Update Listing' : 'Add Listing' }}</button>


                    </div>
                </form>

            </div>
        </div>
    @endif


</div>
