<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div
            class="mb-8 flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm shadow-slate-200/50 md:flex-row md:items-end md:justify-between md:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-indigo-600">Marketplace</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Browse listings by
                    category, subcategory, and city</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Filter offers with quick checkboxes and
                    discover popular products in your area.</p>
            </div>

        </div>

        <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
            <aside class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/50">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900">Filters</h2>
                        <button wire:click="clearAllFilters"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Clear all</button>
                    </div>
                    <p class="text-sm text-slate-500">Refine by category, subcategory, and city to find the right
                        listings fast.</p>
                </div>

                <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Category</h3>
                    <div class="space-y-3">
                        @if (!empty($categories))
                            @foreach ($categories as $category)
                                <label
                                    class="flex items-center gap-3 rounded-2xl bg-white px-3 py-3 text-sm shadow-sm shadow-slate-100 transition hover:bg-slate-50">
                                    <input type="checkbox" value="{{ $category->id }}"
                                        wire:model.live.debounce.300ms="selectedCategories"
                                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-slate-700">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        @endif


                    </div>
                </div>

                <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Subcategory</h3>
                    <div class="space-y-3">
                        @if (!empty($subCategories))
                            @foreach ($subCategories as $subCategory)
                                <label
                                    class="flex items-center gap-3 rounded-2xl bg-white px-3 py-3 text-sm shadow-sm shadow-slate-100 transition hover:bg-slate-50">
                                    <input type="checkbox" value="{{ $subCategory->id }}"
                                        wire:model.live.debounce.300ms="selectedSubCategories"
                                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-slate-700">{{ $subCategory->name }}</span>
                                </label>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">City</h3>
                    <div class="space-y-3">
                        @if (!empty($cities))
                            @foreach ($cities as $key => $city)
                                <label
                                    class="flex items-center gap-3 rounded-2xl bg-white px-3 py-3 text-sm shadow-sm shadow-slate-100 transition hover:bg-slate-50">
                                    <input type="checkbox" value="{{ $city }}"
                                        wire:model.live.debounce.300ms="selectedCities"
                                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-slate-700">{{ $city }}</span>
                                </label>
                            @endforeach
                        @endif

                    </div>
                </div>
            </aside>

            <section class="space-y-6">

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @if (!empty($listingProduct))
                        @foreach ($listingProduct as $index => $item)
                            <article key="{{ $index }}"
                                class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm shadow-slate-200/50">
                                <div class="h-52 overflow-hidden bg-slate-100">
                                    <img src="{{ asset('storage/listings/' . ($item->listingImages->first()->image_name ?? 'default.png')) }}"
                                        alt="{{ $item->name }}"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-105">
                                </div>
                                <div class="space-y-4 p-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <span
                                            class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-indigo-700">{{ $item->category->name }}</span>

                                        <span
                                            class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-indigo-700">{{ $item->subCategory->name }}</span>

                                    </div>
                                    <div class="space-y-2">
                                        <h3 class="text-lg font-semibold text-slate-900">
                                            {{ $item->name }}</h3>

                                        <span class="text-sm font-semibold text-slate-900">
                                            ₹{{ number_format($item->price, 2) }}</span>
                                        <p class="text-sm leading-6 text-slate-600">
                                            {!! Str::limit(strip_tags($item->description), 50) !!}</p>
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between text-sm text-slate-500">
                                        <span>{{ $item->city }}</span>
                                    </div>
                                    <a href="{{ route('listing-detail', $item->slug) }}" wire:navigate
                                        class="block rounded-2xl bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">View
                                        details</a>
                                </div>
                            </article>
                        @endforeach
                    @else
                        <h1>Empty Lisings</h1>
                    @endif

                </div>
                <div class="p-4">
                    {{ $listingProduct->links() }}
                </div>
            </section>
        </div>
    </div>
</div>
