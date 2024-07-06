{{-- <div class="flex-shrink-0 p-3 text-white d-flex flex-column bg-dark vh-100" style="width: 280px;">
    <a href="{{ route('dashboard') }}"
        class="mb-3 text-white d-flex align-items-center mb-md-0 me-md-auto text-decoration-none">
        <img src={{ URL('images/TaskFlow-dark.svg') }}></img>
    </a>
    <span class="text-white">Week {{ \Carbon\Carbon::now()->weekOfYear }}</span>
    <span class="text-white">{{ \Carbon\Carbon::now()->format('d M, Y') }}</span> <!-- Modified date format -->
    <hr>
    <ul class="mb-auto nav nav-pills flex-column">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" wire:navigate
                class="nav-link {{ request()->is('dashboard') ? 'active' : 'text-white' }}">
                <i style=" font-size: 20px;" class="fa-regular fa-house"></i>

                Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="/formulier" wire:navigate
                class="nav-link {{ request()->is('formulier') ? 'active' : 'text-white' }}">
                <i style=" font-size: 20px;" class="fa-solid fa-id-card"></i>
                Formulier
            </a>
        </li>
        <li class="nav-item">
            <a href="/registraties" wire:navigate
                class="nav-link {{ request()->is('registraties') ? 'active' : 'text-white' }}">
                <i style=" font-size: 20px;" class="fa-solid fa-users"></i>
                Registraties
            </a>
        </li>
    </ul>
    <hr>


    <div class="dropdown">
        <a class="text-white d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ auth()->user()->avatar }}" alt="" width="50" height="50"
                class="rounded-circle me-2">
            <div>{{ auth()->user()->name }}</div>
        </a>
        <ul class="shadow dropdown-menu dropdown-menu-dark text-small" aria-labelledby="dropdownUser1">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Uitloggen</button>
                </form>
            </li>


        </ul>
    </div>
</div> --}}
<div>
    <aside :class="sidebarToggle ? 'translate-x-0' : '-translate-x-full'"
        class="absolute left-0 top-0 z-9999 flex h-screen w-72.5 flex-col overflow-y-hidden bg-black duration-300 ease-linear dark:bg-boxdark lg:static lg:translate-x-0"
        @click.outside="sidebarToggle = false">
        <!-- SIDEBAR HEADER -->
        <div class="flex items-center justify-between gap-2 px-6 py-5.5 lg:py-6.5">
            <a wire:navigate href="{{ route('dashboard') }}">
                <img src="{{ URL('images/TaskFlow-dark.svg') }}" alt="Logo" />
            </a>

            <button class="block lg:hidden" @click.stop="sidebarToggle = !sidebarToggle">
                <svg class="fill-current" width="20" height="18" viewBox="0 0 20 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M19 8.175H2.98748L9.36248 1.6875C9.69998 1.35 9.69998 0.825 9.36248 0.4875C9.02498 0.15 8.49998 0.15 8.16248 0.4875L0.399976 8.3625C0.0624756 8.7 0.0624756 9.225 0.399976 9.5625L8.16248 17.4375C8.31248 17.5875 8.53748 17.7 8.76248 17.7C8.98748 17.7 9.17498 17.625 9.36248 17.475C9.69998 17.1375 9.69998 16.6125 9.36248 16.275L3.02498 9.8625H19C19.45 9.8625 19.825 9.4875 19.825 9.0375C19.825 8.55 19.45 8.175 19 8.175Z"
                        fill="" />
                </svg>
            </button>
        </div>
        <!-- SIDEBAR HEADER -->
        <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
            <!-- Sidebar Menu -->
            <nav class="px-4 py-4 mt-5 lg:mt-9 lg:px-6" x-data="{ selected: $persist('Dashboard') }">
                <!-- Menu Group -->
                <div>
                    <h3 class="mb-4 ml-4 text-sm font-medium text-bodydark2">Menu</h3>


                    <ul class="mb-6 flex flex-col gap-1.5">
                        <!-- Menu Item Dashboard -->
                        @role('user')
                        <li>
                            <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-graydark dark:hover:bg-meta-4"
                                wire:navigate href="{{ route('user.assignments') }}"
                                :class="{ 'bg-graydark dark:bg-meta-4': '{{ request()->routeIs('user.assignments') }}' == '1' }">

                                <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6.10322 0.956299H2.53135C1.5751 0.956299 0.787598 1.7438 0.787598 2.70005V6.27192C0.787598 7.22817 1.5751 8.01567 2.53135 8.01567H6.10322C7.05947 8.01567 7.84697 7.22817 7.84697 6.27192V2.72817C7.8751 1.7438 7.0876 0.956299 6.10322 0.956299ZM6.60947 6.30005C6.60947 6.5813 6.38447 6.8063 6.10322 6.8063H2.53135C2.2501 6.8063 2.0251 6.5813 2.0251 6.30005V2.72817C2.0251 2.44692 2.2501 2.22192 2.53135 2.22192H6.10322C6.38447 2.22192 6.60947 2.44692 6.60947 2.72817V6.30005Z"
                                        fill="" />
                                    <path
                                        d="M15.4689 0.956299H11.8971C10.9408 0.956299 10.1533 1.7438 10.1533 2.70005V6.27192C10.1533 7.22817 10.9408 8.01567 11.8971 8.01567H15.4689C16.4252 8.01567 17.2127 7.22817 17.2127 6.27192V2.72817C17.2127 1.7438 16.4252 0.956299 15.4689 0.956299ZM15.9752 6.30005C15.9752 6.5813 15.7502 6.8063 15.4689 6.8063H11.8971C11.6158 6.8063 11.3908 6.5813 11.3908 6.30005V2.72817C11.3908 2.44692 11.6158 2.22192 11.8971 2.22192H15.4689C15.7502 2.22192 15.9752 2.44692 15.9752 2.72817V6.30005Z"
                                        fill="" />
                                    <path
                                        d="M6.10322 9.92822H2.53135C1.5751 9.92822 0.787598 10.7157 0.787598 11.672V15.2438C0.787598 16.2001 1.5751 16.9876 2.53135 16.9876H6.10322C7.05947 16.9876 7.84697 16.2001 7.84697 15.2438V11.7001C7.8751 10.7157 7.0876 9.92822 6.10322 9.92822ZM6.60947 15.272C6.60947 15.5532 6.38447 15.7782 6.10322 15.7782H2.53135C2.2501 15.7782 2.0251 15.5532 2.0251 15.272V11.7001C2.0251 11.4188 2.2501 11.1938 2.53135 11.1938H6.10322C6.38447 11.1938 6.60947 11.4188 6.60947 11.7001V15.272Z"
                                        fill="" />
                                    <path
                                        d="M15.4689 9.92822H11.8971C10.9408 9.92822 10.1533 10.7157 10.1533 11.672V15.2438C10.1533 16.2001 10.9408 16.9876 11.8971 16.9876H15.4689C16.4252 16.9876 17.2127 16.2001 17.2127 15.2438V11.7001C17.2127 10.7157 16.4252 9.92822 15.4689 9.92822ZM15.9752 15.272C15.9752 15.5532 15.7502 15.7782 15.4689 15.7782H11.8971C11.6158 15.7782 11.3908 15.5532 11.3908 15.272V11.7001C11.3908 11.4188 11.6158 11.1938 11.8971 11.1938H15.4689C15.7502 11.1938 15.9752 11.4188 15.9752 11.7001V15.272Z"
                                        fill="" />
                                </svg>

                                Mijn taken

                            </a>

                        </li>
                        @endrole


                        @hasanyrole('editor|admin')

                        <li>
                            <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-graydark dark:hover:bg-meta-4"
                                wire:navigate href="{{ route('dashboard') }}"
                                :class="{ 'bg-graydark dark:bg-meta-4': '{{ request()->routeIs('dashboard') }}' == '1' }">

                                <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6.10322 0.956299H2.53135C1.5751 0.956299 0.787598 1.7438 0.787598 2.70005V6.27192C0.787598 7.22817 1.5751 8.01567 2.53135 8.01567H6.10322C7.05947 8.01567 7.84697 7.22817 7.84697 6.27192V2.72817C7.8751 1.7438 7.0876 0.956299 6.10322 0.956299ZM6.60947 6.30005C6.60947 6.5813 6.38447 6.8063 6.10322 6.8063H2.53135C2.2501 6.8063 2.0251 6.5813 2.0251 6.30005V2.72817C2.0251 2.44692 2.2501 2.22192 2.53135 2.22192H6.10322C6.38447 2.22192 6.60947 2.44692 6.60947 2.72817V6.30005Z"
                                        fill="" />
                                    <path
                                        d="M15.4689 0.956299H11.8971C10.9408 0.956299 10.1533 1.7438 10.1533 2.70005V6.27192C10.1533 7.22817 10.9408 8.01567 11.8971 8.01567H15.4689C16.4252 8.01567 17.2127 7.22817 17.2127 6.27192V2.72817C17.2127 1.7438 16.4252 0.956299 15.4689 0.956299ZM15.9752 6.30005C15.9752 6.5813 15.7502 6.8063 15.4689 6.8063H11.8971C11.6158 6.8063 11.3908 6.5813 11.3908 6.30005V2.72817C11.3908 2.44692 11.6158 2.22192 11.8971 2.22192H15.4689C15.7502 2.22192 15.9752 2.44692 15.9752 2.72817V6.30005Z"
                                        fill="" />
                                    <path
                                        d="M6.10322 9.92822H2.53135C1.5751 9.92822 0.787598 10.7157 0.787598 11.672V15.2438C0.787598 16.2001 1.5751 16.9876 2.53135 16.9876H6.10322C7.05947 16.9876 7.84697 16.2001 7.84697 15.2438V11.7001C7.8751 10.7157 7.0876 9.92822 6.10322 9.92822ZM6.60947 15.272C6.60947 15.5532 6.38447 15.7782 6.10322 15.7782H2.53135C2.2501 15.7782 2.0251 15.5532 2.0251 15.272V11.7001C2.0251 11.4188 2.2501 11.1938 2.53135 11.1938H6.10322C6.38447 11.1938 6.60947 11.4188 6.60947 11.7001V15.272Z"
                                        fill="" />
                                    <path
                                        d="M15.4689 9.92822H11.8971C10.9408 9.92822 10.1533 10.7157 10.1533 11.672V15.2438C10.1533 16.2001 10.9408 16.9876 11.8971 16.9876H15.4689C16.4252 16.9876 17.2127 16.2001 17.2127 15.2438V11.7001C17.2127 10.7157 16.4252 9.92822 15.4689 9.92822ZM15.9752 15.272C15.9752 15.5532 15.7502 15.7782 15.4689 15.7782H11.8971C11.6158 15.7782 11.3908 15.5532 11.3908 15.272V11.7001C11.3908 11.4188 11.6158 11.1938 11.8971 11.1938H15.4689C15.7502 11.1938 15.9752 11.4188 15.9752 11.7001V15.272Z"
                                        fill="" />
                                </svg>

                                Dashboard

                            </a>

                        </li>
                        <!-- Menu Item Dashboard -->

                        <!-- Menu Item Afdelingen -->
                        <li>
                            <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-graydark dark:hover:bg-meta-4"
                                href="#" @click.prevent="selected = (selected === 'Afdelingen' ? '':'Afdelingen')"
                                :class="{
                                    'bg-graydark dark:bg-meta-4': {{ request()->routeIs('tasks') }}
                                }">
                                <i class="fa-regular fa-buildings"></i>

                                Afdelingen

                                <svg class="absolute -translate-y-1/2 fill-current right-4 top-1/2"
                                    :class="{ 'rotate-180': (selected === 'Afdelingen') }" width="20" height="20"
                                    viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M4.41107 6.9107C4.73651 6.58527 5.26414 6.58527 5.58958 6.9107L10.0003 11.3214L14.4111 6.91071C14.7365 6.58527 15.2641 6.58527 15.5896 6.91071C15.915 7.23614 15.915 7.76378 15.5896 8.08922L10.5896 13.0892C10.2641 13.4147 9.73651 13.4147 9.41107 13.0892L4.41107 8.08922C4.08563 7.76378 4.08563 7.23614 4.41107 6.9107Z"
                                        fill="" />
                                </svg>
                            </a>

                            <!-- Dropdown Menu Start -->
                            <div class="overflow-hidden transform translate" x-cloak
                                :class="(selected === 'Afdelingen') ? 'block' : 'hidden'">
                                <ul class="mb-5.5 mt-4 flex flex-col gap-2.5 pl-6">
                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'CRF']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'CRF' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-book"></i>
                                            CRF
                                        </a>
                                    </li>

                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'KAM']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'KAM' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-suitcase"></i>
                                            KAM
                                        </a>
                                    </li>
                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'HRM']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'HRM' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-user"></i>
                                            HRM
                                        </a>
                                    </li>
                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'ICT']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'ICT' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-desktop"></i>

                                            ICT
                                        </a>
                                    </li>



                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'MCD']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'MCD' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-paintbrush"></i>
                                            MCD
                                        </a>
                                    </li>
                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'TEN']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'TEN' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-euro-sign"></i>
                                            TEN
                                        </a>
                                    </li>

                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('tasks', ['department' => 'PRJ']) }}"
                                            :class="{{ request()->routeIs('tasks') && request()->route('department') == 'PRJ' ? 'true' : 'false' }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-solid fa-map"></i>
                                            PRJ
                                        </a>
                                    </li>



                                </ul>
                            </div>

                            <!-- Dropdown Menu End -->
                        </li>
                        @endrole
                        <!-- Menu Item Afdelingen -->



                        <!-- Menu Item Settings -->
                    </ul>
                </div>
                @role('admin')
                <div>
                    <h3 class="mb-4 ml-4 text-sm font-medium text-bodydark2">Admin</h3>


                    <ul class="mb-6 flex flex-col gap-1.5">
                        <!-- Menu Item Admin-->

                        <li>
                            <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-graydark dark:hover:bg-meta-4"
                                href="#" @click.prevent="selected = (selected === 'Admin' ? '':'Admin')"
                                :class="{
                                    'bg-graydark dark:bg-meta-4': {{ request()->is('*/admin/*') }}
                                }">
                                <i class="fa-regular fa-buildings"></i>

                                Beheer

                                <svg class="absolute -translate-y-1/2 fill-current right-4 top-1/2"
                                    :class="{ 'rotate-180': (selected === 'Admin') }" width="20" height="20"
                                    viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M4.41107 6.9107C4.73651 6.58527 5.26414 6.58527 5.58958 6.9107L10.0003 11.3214L14.4111 6.91071C14.7365 6.58527 15.2641 6.58527 15.5896 6.91071C15.915 7.23614 15.915 7.76378 15.5896 8.08922L10.5896 13.0892C10.2641 13.4147 9.73651 13.4147 9.41107 13.0892L4.41107 8.08922C4.08563 7.76378 4.08563 7.23614 4.41107 6.9107Z"
                                        fill="" />
                                </svg>
                            </a>

                            <!-- Dropdown Menu Start -->
                            <div class="overflow-hidden transform translate" x-cloak
                                :class="(selected === 'Admin') ? 'block' : 'hidden'">
                                <ul class="mb-5.5 mt-4 flex flex-col gap-2.5 pl-6">
                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('admin.wordlist') }}"
                                            :class="{{ request()->routeIs('admin.wordlist') }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-regular fa-list"></i>
                                            Woordenlijst
                                        </a>
                                    </li>

                                    <li>
                                        <a class="group relative flex items-center gap-2.5 rounded-md px-4 font-medium text-bodydark2 duration-300 ease-in-out hover:text-white"
                                            wire:navigate href="{{ route('admin.users') }}"
                                            :class="{{ request()->routeIs('admin.users') }}
                                                &&
                                                '!text-white'">
                                            <i class="fa-regular fa-users"></i>
                                            Gebruikersbeheer
                                        </a>
                                    </li>




                                </ul>
                            </div>

                            <!-- Dropdown Menu End -->
                        </li>
                        <!-- Menu Item Afdelingen -->



                        <!-- Menu Item Settings -->
                    </ul>
                </div>
                @endrole


            </nav>
            <!-- Sidebar Menu -->
            @php
                \Carbon\Carbon::setLocale('nl');
                $now = \Carbon\Carbon::now('Europe/Amsterdam');

                $currentDate = \Carbon\Carbon::now();
                $weekNumber = $currentDate->weekOfYear;
                // Format the date in Dutch
                $formattedDate = $currentDate->translatedFormat('j F Y');
            @endphp

            <div
                class="w-full px-4 py-6 mx-auto mb-10 text-center border rounded-sm max-w-60 border-strokedark bg-boxdark shadow-default">
                <h3 class="mb-1 font-semibold text-white">Week {{ $weekNumber }}</h3>
                <p class="text-xs ">{{ $formattedDate }}</p>
                <p class="tex-xs" x-data x-timeout:1000="$el.innerText=moment().format('HH:mm:ss')">
                </p>

            </div>
        </div>
    </aside>

</div>
