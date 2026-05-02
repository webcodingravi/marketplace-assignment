<div>


    <section class="bg-[#f2f4f5] h-[400px] flex justify-center items-center">
        <div class="absolute top-[10%] left-[50%]">
            <x-alert-message />
        </div>
        <div class="max-w-7xl w-full mx-auto px-4">

            {{-- Heading --}}
            <h1 class="text-3xl font-bold text-gray-900 mb-6">
                Find Products & Services Near You
            </h1>

            {{-- Search Box --}}

            <div class="bg-white p-4 rounded-lg shadow-md flex flex-col md:flex-row gap-3">

                <div class="w-full md:w-1/4">
                    <select wire:model="city"
                        class="border border-slate-200 rounded px-4 py-3 w-full  focus:outline-none">

                        <option value="">Select City</option>

                        @foreach ($cities as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach

                    </select>

                </div>

                {{-- Search --}}
                <div class="md:flex-1">
                    <input type="text" wire:model="search" placeholder="What are you looking for?"
                        class="border border-slate-200 rounded px-4 py-3 w-full  focus:outline-none">

                </div>


                {{-- Button --}}

                <div>
                    <button wire:click="searchListing"
                        class="bg-indigo-600 text-white px-6 py-3 rounded hover:bg-indigo-700">
                        Search
                    </button>
                </div>
            </div>


            {{-- Quick Categories --}}
            <div class="flex gap-4 mt-6 flex-wrap">

                @foreach ($categories->take(6) as $cat)
                    <a href="{{ route('listing-page', $cat->slug) }}" wire:navigate
                        class="bg-white px-4 py-2 rounded-full shadow text-sm hover:bg-indigo-50">
                        {{ $cat->name }}
                    </a>
                @endforeach

            </div>

        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-indigo-600">Browse by category</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-900">Popular categories</h2>
            </div>
            <div></div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('listing-page', $category->slug) }}" wire:navigate>
                    <article
                        class="group rounded-3xl border p-4 bg-white transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <div class="overflow-hidden rounded-xl">
                            <img src="{{ asset('storage/categories/' . $category->image) }}"
                                class="w-full h-40 object-cover transition duration-300 group-hover:scale-110">
                        </div>

                        <h3
                            class="text-xl font-semibold text-center mt-4 transition duration-300 group-hover:text-indigo-600">
                            {{ $category->name }}
                        </h3>

                    </article>
                </a>
            @endforeach
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 py-16">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-slate-900">
                Fresh recommendations
            </h2>

            <div>

            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">

            @foreach ($trendingListings as $item)
                <div class="group border rounded-2xl overflow-hidden bg-white hover:shadow-xl transition duration-300">

                    {{-- Image --}}
                    <div class="overflow-hidden">
                        <img src="{{ asset('storage/listings/' . ($item->listingImages->first()->image_name ?? '')) }}"
                            class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">
                    </div>

                    {{-- Content --}}
                    <div class="p-4">

                        <h3 class="font-semibold text-lg truncate">
                            {{ $item->name }}
                        </h3>

                        <p class="text-indigo-600 font-bold mt-1">
                            ₹{{ number_format($item->price, 2) }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $item->city }}
                        </p>

                        <a href="{{ route('listing-detail', $item->slug) }}" wire:navigate
                            class="inline-block mt-3 text-sm text-indigo-600 font-medium">
                            View Details →
                        </a>

                    </div>
                </div>
            @endforeach

        </div>

    </section>





</div>
