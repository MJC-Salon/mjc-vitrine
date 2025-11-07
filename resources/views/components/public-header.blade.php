<header class="mjc-header" data-mjc-header>
    <div class="mjc-header__inner">
        <a href="{{ route('home') }}" class="mjc-header__logo" wire:navigate>
            <img src="{{ asset('img/mjc-light-logo.png') }}" alt="Accueil MJC">
        </a>

        <button type="button"
            class="mjc-header__toggle"
            data-mjc-toggle
            aria-expanded="false"
            aria-controls="mjc-primary-nav">
            <span class="sr-only">Ouvrir le menu</span>
            <span class="mjc-header__toggle-line mjc-header__toggle-line--top" aria-hidden="true"></span>
            <span class="mjc-header__toggle-line mjc-header__toggle-line--bottom" aria-hidden="true"></span>
        </button>

        <nav id="mjc-primary-nav"
            class="mjc-header__nav"
            data-mjc-nav
            aria-label="Navigation principale">
            <ul>
                @foreach ($pages as $page)
                    <li>
                        <a href="{{ route($page->route) }}"
                            wire:navigate
                            data-mjc-link>
                            {{ Str::ucfirst($page->title) }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mjc-header__nav-glow" aria-hidden="true"></div>
        </nav>
    </div>
</header>
