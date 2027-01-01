<aside class="sidebar" data-sidebar>
    <a class="brand" href="{{ route('documents.index') }}" aria-label="DocuChat AI home">
        <span class="brand-mark"><i class="bi bi-file-earmark-text-fill"></i><span></span></span>
        <span class="brand-name">DocuChat <b>AI</b></span>
    </a>

    <div class="sidebar-label">WORKSPACE</div>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <a class="nav-link {{ request()->routeIs('documents.index') ? 'active' : '' }}" href="{{ route('documents.index') }}">
            <i class="bi bi-files"></i><span>Documents</span>
            <span class="nav-count">{{ auth()->user()->documents()->count() }}</span>
        </a>
        <a class="nav-link {{ request()->routeIs('chat.index') ? 'active' : '' }}" href="{{ route('chat.index') }}">
            <i class="bi bi-chat-square-text"></i><span>Chat</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <button class="collapse-button" type="button" aria-label="Collapse sidebar" data-collapse-sidebar>
            <i class="bi bi-layout-sidebar-inset"></i><span>Collapse sidebar</span>
        </button>
    </div>
</aside>
