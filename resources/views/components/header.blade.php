<header class="topbar">
    <div class="topbar-left">
        <button class="mobile-menu icon-button" type="button" aria-label="Open navigation" data-open-sidebar><i class="bi bi-list"></i></button>
        <div class="breadcrumb"><span>Workspace</span><i class="bi bi-chevron-right"></i><strong>@yield('breadcrumb')</strong></div>
    </div>
    <div class="topbar-right">
        <div class="profile-wrap" data-profile-wrap>
            <button class="profile-button" type="button" aria-expanded="false" data-profile-toggle>
                <span class="avatar">JD</span><span class="profile-copy"><b>Jamie Doe</b></span><i class="bi bi-chevron-down profile-chevron"></i>
            </button>
            <div class="profile-menu" data-profile-menu>
                <div class="profile-menu-head"><span class="avatar">JD</span><div><b>Jamie Doe</b><small>jamie@example.com</small></div></div>
                <div class="profile-menu-divider"></div>
                <button type="button"><i class="bi bi-person-circle"></i> My profile</button>
                <button type="button"><i class="bi bi-box-arrow-right"></i> Sign out</button>
            </div>
        </div>
    </div>
</header>
