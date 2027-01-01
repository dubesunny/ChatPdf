<header class="topbar">
    <div class="topbar-left">
        <button class="mobile-menu icon-button" type="button" aria-label="Open navigation" data-open-sidebar><i class="bi bi-list"></i></button>
        <div class="breadcrumb"><span>Workspace</span><i class="bi bi-chevron-right"></i><strong>@yield('breadcrumb')</strong></div>
    </div>
    <div class="topbar-right">
        <div class="profile-wrap" data-profile-wrap>
            <button class="profile-button" type="button" aria-expanded="false" data-profile-toggle>
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span class="profile-copy"><b>{{ auth()->user()->name }}</b></span><i class="bi bi-chevron-down profile-chevron"></i>
            </button>
            <div class="profile-menu" data-profile-menu>
                <div class="profile-menu-head"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small></div></div>
                <div class="profile-menu-divider"></div>
                <button type="button"><i class="bi bi-person-circle"></i> My profile</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-right"></i> Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>
