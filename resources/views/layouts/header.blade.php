<header class="header">
    <div class="header-container">

        <a href="{{ auth()->check() ? route('cards') : route('login') }}" class="logo">
            GIFTCARDS
        </a>

        @if(auth()->check() && !request()->routeIs('login') && !request()->routeIs('register'))
            <nav>
                <a href="{{ route('logout') }}" class="login-button">
                    Log out
                </a>
            </nav>
        @endif

    </div>
</header>
