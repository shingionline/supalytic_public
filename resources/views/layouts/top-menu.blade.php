<nav class="navbar py-md-2 navbar-expand-md navbar-light sticky-top top-menu-bg shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="/">
            <img src="/images/supalytic-w.svg" width="130" alt="Supalytic">
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav ml-auto">
                @guest
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/login">Login</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/register">Register</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/demo">Demo</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation" href="/blog">Blog</a></li>
                @else
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/websites">Websites</a></li>
                @if(Auth::user()->account == 'Admin')
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/contacts">Contacts</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/emails">Emails</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/articles">Articles</a></li>
                @endif
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/transactions">Transactions</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/subscriptions">Subscriptions</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/profile">Profile</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation mr-4" href="/help">Help</a></li>
                <li class="nav-item my-2 my-md-0"><a class="navigation" href="/logout">Logout</a></li>
                @include('components.Logout')
                @endguest
            </ul>
        </div>
    </div>
</nav>