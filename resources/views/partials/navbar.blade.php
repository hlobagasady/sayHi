<nav>
    <a href="{{ route('home') }}" class="nav-logo">Say Hi!<span>.</span></a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}#about">About</a></li>
        <li><a href="{{ route('home') }}#skills">Skills</a></li>
        <li>
            <a href="{{ route('portfolios.index') }}"
               class="{{ request()->routeIs('portfolios.*') ? 'active' : '' }}">
                Portfolio
            </a>
        </li>
        <li><a href="{{ route('home') }}#experience">Experience</a></li>
        <li>
            <a href="{{ route('posts.index') }}"
               class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">
                Blog
            </a>
        </li>
        <li><a href="{{ route('home') }}#contact">Contact</a></li>
    </ul>
</nav>