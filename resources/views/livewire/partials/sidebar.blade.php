<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark vh-100" style="width: 280px;">
    <a href="{{ route('dashboard') }}"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src={{ URL('images/TaskFlow-dark.svg') }}></img>
    </a>
    <span class="text-white">Week {{ \Carbon\Carbon::now()->weekOfYear }}</span>
    <span class="text-white">{{ \Carbon\Carbon::now()->format('d M, Y') }}</span> <!-- Modified date format -->
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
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
        <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ auth()->user()->avatar }}" alt="" width="50" height="50"
                class="rounded-circle me-2">
            <div>{{ auth()->user()->name }}</div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Uitloggen</button>
                </form>
            </li>


        </ul>
    </div>
</div>
