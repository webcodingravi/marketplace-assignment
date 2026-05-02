<div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div
            class="mb-8 rounded-3xl border border-slate-200 bg-white px-6 py-6 shadow-sm shadow-slate-200/50 sm:px-8 sm:py-8">
            <nav class="mb-4 text-sm text-slate-500" aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="transition hover:text-slate-900">Home</a></li>
                    <li>&raquo;</li>
                    <li><a href="{{ route('listing-page') }}" class="transition hover:text-slate-900">Marketplace</a></li>
                    <li>&raquo;</li>
                    <li class="font-semibold text-slate-900">{{ $listing->name }}</li>
                </ol>
            </nav>

            <div class="grid gap-4 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.28em] text-indigo-600">Marketplace</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                        {{ $listing->name }}</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Browse the full product details, images,
                        pricing, and seller information for this listing.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-700">
                    <span class="font-semibold">{{ ucfirst($listing->status ?? 'Active') }}</span>
                    <span class="hidden sm:inline">· Posted {{ $listing->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        <div class="">
            <main class="space-y-6">
                <section
                    class="rounded-[32px] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50 sm:p-8">
                    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
                        <div class="space-y-5">
                            <div class="overflow-hidden rounded-[32px] border border-slate-200 bg-slate-100">
                                <img src="{{ asset('storage/listings/' . ($listing->listingImages->first()->image_name ?? '')) }}"
                                    alt="{{ $listing->name }}"
                                    class="h-80 w-full object-cover object-center transition duration-300 hover:scale-105 sm:h-[420px]" />
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-2">
                                <div class="rounded-3xl border border-slate-200 bg-white p-5">
                                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">City</p>
                                    <p class="mt-3 text-base font-semibold text-slate-900">{{ $listing->city ?? '—' }}
                                    </p>
                                </div>
                                <div class="rounded-3xl border border-slate-200 bg-white p-5">
                                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Category</p>
                                    <p class="mt-3 text-base font-semibold text-slate-900">
                                        {{ $listing->category->name ?? '—' }}</p>
                                </div>
                                <div class="rounded-3xl border border-slate-200 bg-white p-5">
                                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Subcategory</p>
                                    <p class="mt-3 text-base font-semibold text-slate-900">
                                        {{ $listing->subCategory->name ?? '—' }}</p>
                                </div>
                            </div>

                            <section class="grid gap-6 lg:grid-cols-2">
                                <div
                                    class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/50">
                                    <h2 class="text-lg font-semibold text-slate-900">Listing details</h2>
                                    <div class="mt-5 space-y-4 text-sm text-slate-600">
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                            <span>Posted</span>
                                            <span
                                                class="font-semibold text-slate-900">{{ $listing->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                            <span>Status</span>
                                            <span
                                                class="font-semibold text-slate-900">{{ ucfirst($listing->status ?? 'Active') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                            <span>Seller</span>
                                            <span
                                                class="font-semibold text-slate-900">{{ optional($listing->user)->name ?? 'Private seller' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span>Location</span>
                                            <span
                                                class="font-semibold text-slate-900">{{ $listing->city ?? '—' }}</span>
                                        </div>
                                    </div>
                                </div>


                            </section>

                            @if ($listing->listingImages->count() > 1)
                                <div class="grid gap-3 sm:grid-cols-3">
                                    @foreach ($listing->listingImages->take(3) as $image)
                                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                                            <img src="{{ asset('storage/listings/' . $image->image_name) }}"
                                                alt="{{ $listing->name }}"
                                                class="h-24 w-full object-cover object-center transition duration-300 hover:scale-105" />
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>



                        <div class="space-y-6">


                            <div class="flex flex-wrap items-center gap-3 text-sm">
                                <span
                                    class="rounded-full bg-indigo-100 px-3 py-1 font-semibold text-indigo-700">{{ $listing->category->name ?? 'Category' }}</span>
                                <span
                                    class="rounded-full bg-slate-100 px-3 py-1 text-slate-600">{{ $listing->subCategory->name ?? 'Subcategory' }}</span>
                                <span
                                    class="rounded-full bg-slate-100 px-3 py-1 text-slate-600">{{ $listing->city ?? 'Unknown city' }}</span>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="text-3xl font-semibold text-slate-900">
                                        ₹{{ number_format($listing->price ?? 0, 2) }}</p>
                                    <div
                                        class="rounded-full bg-emerald-100 px-4 py-1 text-sm font-semibold text-emerald-700">
                                        Available</div>
                                </div>
                                <p class="text-sm leading-6 text-slate-600">
                                    {!! Str::limit(strip_tags($listing->description), 140) !!}</p>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h2 class="text-base font-semibold text-slate-900">Product description</h2>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{!! $listing->description ?? '<span class="text-slate-500">No description available for this listing.</span>' !!}</p>
                            </div>


                        </div>
                    </div>
                </section>


            </main>


        </div>
    </div>
</div>
