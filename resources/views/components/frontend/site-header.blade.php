<header class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-semibold text-indigo-600"
            wire:navigate>
            <span
                class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-700">M</span>
            Marketplace
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">

            @foreach ($categories as $category)
                <div class="relative group">

                    {{-- Category --}}
                    <a href="{{ route('listing-page', $category->slug) }}" wire:navigate
                        class="transition hover:text-indigo-600 flex items-center gap-1">

                        {{ $category->name }}

                        @if ($category->subCategory->count())
                            <span class="text-xs">▼</span>
                        @endif
                    </a>

                    {{-- Subcategory dropdown --}}
                    @if ($category->subCategory->count())
                        <div
                            class="absolute left-0 top-full w-48 bg-white border rounded-lg shadow-lg
               opacity-0 invisible group-hover:opacity-100 group-hover:visible
               transition duration-200 z-5">

                            @foreach ($category->subCategory as $sub)
                                <a href="{{ route('listing-page', [$category->slug, $sub->slug]) }}" wire:navigate
                                    class="block px-4 py-2 text-sm hover:bg-indigo-50">
                                    {{ $sub->name }}
                                </a>
                            @endforeach

                        </div>
                    @endif

                </div>
            @endforeach

        </nav>

        <div class="flex items-center gap-3">
            @if (!Auth::check())
                <a href="{{ route('login') }}" wire:navigate
                    class="hidden sm:inline-flex rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-slate-900">Login</a>
                <a href="{{ route('register') }}" wire:navigate
                    class="inline-flex rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Get
                    Started</a>
            @else
                <a href="{{ route('admin.dashboard') }}" wire:navigate
                    class="inline-flex rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Dashbaord</a>
            @endif

        </div>
    </div>
</header>
