<header class="bg-white border-b border-gray-200 sticky top-0 z-40">
    <div class="flex items-center justify-between h-16 px-4 sm:px-6">
        <!-- Mobile Menu Button -->
        <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
        <div>

        </div>

        <!-- User Menu -->

        <div class="flex items-center space-x-2 sm:space-x-3" x-data="{ openDropDown: false }">

            <img src="{{ Auth::user()->profile_photo_path ? asset('storage/' . Auth::user()->profile_photo_path) : 'https://cdn.vectorstock.com/i/500p/46/76/gray-male-head-placeholder-vector-23804676.jpg' }}"
                @click="openDropDown=!openDropDown" class="w-10 h-10 rounded-full cursor-pointer" alt="avatar">

            <div class="absolute top-14 right-3 shadow-lg bg-white  w-[200px] rounded-md flex flex-col gap-2 py-2"
                x-cloak @click.outside="openDropDown = false" x-transition x-show="openDropDown">
                <span
                    class="text-gray-600 inline-flex gap-2 text-sm hover:bg-gray-100 rounded cursor-pointer px-4 py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-user-icon lucide-user">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    {{ ucFirst(auth()->user()->name) }}</span>


                <span
                    class="text-gray-600 inline-flex gap-2 text-sm hover:bg-gray-100 rounded cursor-pointer px-4 py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-mail-icon lucide-mail">
                        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                        <rect x="2" y="4" width="20" height="16" rx="2" />
                    </svg>
                    {{ auth()->user()->email }}</span>



                <form action="{{ route('logout') }}" onsubmit="return confirm('Are you sure want to logout?')"
                    method="POST">
                    @csrf
                    <button
                        class="text-gray-600 inline-flex gap-2 text-sm hover:bg-gray-100 w-full rounded cursor-pointer px-4 py-2">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out">
                            <path d="m16 17 5-5-5-5" />
                            <path d="M21 12H9" />
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        </svg>
                        Logout

                    </button>
                </form>
            </div>


        </div>
    </div>
</header>


