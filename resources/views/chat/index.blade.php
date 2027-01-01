@extends('layouts.app')

@section('title', 'Chat')
@section('breadcrumb', 'Chat')

@section('content')
<div class="chat-page">
    <aside class="chat-documents">
        <div class="chat-documents-top">
            <div><div class="eyebrow"><span class="eyebrow-dot"></span> YOUR LIBRARY</div><h1>Your Documents</h1></div>
            <button class="small-icon-button" type="button" aria-label="Search documents"><i class="bi bi-search"></i></button>
        </div>
        <div class="chat-doc-search"><i class="bi bi-search"></i><input type="search" aria-label="Filter your documents" placeholder="Find a document" data-chat-search></div>
        <div class="chat-doc-group">
            <span class="list-label">RECENT <span>{{ $documents->count() }}</span></span>
            <div class="chat-document-list" data-chat-document-list>
                @forelse ($documents as $document)
                    @php
                        [$documentStatus, $statusIndicator] = match ($document->status) {
                            'processed' => ['Ready to chat', ''],
                            'processing' => ['Processing', 'waiting'],
                            'failed' => ['Processing failed', 'error'],
                            default => ['Pending', 'waiting'],
                        };
                        $isSelected = $selectedDocument?->is($document) ?? false;
                    @endphp
                    <button class="chat-document {{ $isSelected ? 'active' : '' }}" type="button" data-chat-document data-document="{{ $document->original_name }}">
                        <span class="mini-pdf"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                        <span class="chat-doc-copy"><b>{{ $document->original_name }}</b><small><span class="tiny-status {{ $statusIndicator }}"></span>{{ $documentStatus }}</small></span>
                        @if ($document->status === 'processed')<i class="bi bi-check2 selected-check"></i>@else<i class="bi bi-three-dots"></i>@endif
                    </button>
                @empty
                    <div class="chat-documents-empty">Your uploaded PDFs will appear here.</div>
                @endforelse
            </div>
        </div>
        <a class="add-document-link" href="{{ route('documents.index') }}#upload"><i class="bi bi-plus-circle"></i> Add a document</a>
        <div class="chat-sidebar-foot"><span class="secure-mark"><i class="bi bi-shield-lock"></i></span><span><b>Your chats stay private</b><small>Only you can access your documents</small></span></div>
    </aside>

    <section class="chat-main" aria-label="Document chat">
        <div class="chat-header">
            <div class="chat-selected-file"><span class="mini-pdf"><i class="bi bi-file-earmark-pdf-fill"></i></span><span><small>CHATTING WITH</small><b data-selected-document>{{ $selectedDocument?->original_name ?? 'No document selected' }}</b></span><i class="bi bi-chevron-down"></i></div>
            <div class="chat-header-actions"><span class="secure-chip"><i class="bi bi-lock-fill"></i> Private chat</span><button class="new-chat-button" type="button" data-new-chat><i class="bi bi-plus-lg"></i> New chat</button><button class="small-icon-button" type="button" aria-label="More options"><i class="bi bi-three-dots"></i></button></div>
        </div>
        <div class="chat-scroll" data-chat-scroll>
            <div class="chat-thread" data-chat-thread @unless ($selectedDocument) hidden @endunless>
                @if ($selectedDocument)
                    <div class="thread-date"><span></span><small>TODAY</small><span></span></div>
                    <div class="assistant-row"><span class="assistant-avatar"><i class="bi bi-stars"></i></span><div class="assistant-content"><div class="message-meta"><b>DocuChat AI</b><span>10:42 AM</span><span class="ai-badge">AI</span></div><div class="assistant-bubble"><p>Hi! I’m ready to help you explore <b data-message-document>{{ $selectedDocument->original_name }}</b>.</p><p>Ask a question about the document and I’ll point you to the relevant page so you can verify the details.</p></div></div></div>
                    <div class="suggestions-block" data-suggestions><span class="suggestions-label"><i class="bi bi-lightning-charge"></i> SUGGESTED QUESTIONS</span><div class="suggestion-list"><button type="button" data-suggestion>What are the main takeaways?</button><button type="button" data-suggestion>Summarize the key points</button><button type="button" data-suggestion>What should I know?</button></div></div>
                    <div class="user-row"><div class="user-message-wrap"><div class="message-meta user-meta"><span>10:44 AM</span><b>You</b></div><div class="user-bubble">What are the main takeaways?</div></div><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div>
                    <div class="assistant-row"><span class="assistant-avatar"><i class="bi bi-stars"></i></span><div class="assistant-content"><div class="message-meta"><b>DocuChat AI</b><span>10:44 AM</span><span class="ai-badge">AI</span></div><div class="assistant-bubble answer-bubble"><p>Here’s a concise summary of the document’s main points:</p><ol><li><b>Key context</b> is organized into clear sections for quick reference.</li><li><b>Important details</b> are supported by specific information in the source.</li><li><b>Next steps</b> can be checked against the relevant pages in the document.</li></ol><p>Review the source reference below to verify the details.</p><div class="source-reference"><span class="source-icon"><i class="bi bi-bookmark-fill"></i></span><span><small>SOURCE</small><b data-source-document>{{ $selectedDocument->original_name }}</b></span><span class="source-page">Page 1 <i class="bi bi-arrow-up-right"></i></span></div></div><div class="answer-actions"><button type="button" aria-label="Copy answer" data-copy-answer><i class="bi bi-copy"></i> Copy</button><button type="button" aria-label="Helpful answer"><i class="bi bi-hand-thumbs-up"></i></button><button type="button" aria-label="Not helpful"><i class="bi bi-hand-thumbs-down"></i></button></div></div></div>
                @endif
            </div>
            <div class="empty-chat-state" data-chat-empty @if ($selectedDocument) hidden @endif><span class="empty-chat-icon"><i class="bi bi-file-earmark-text"></i><span><i class="bi bi-stars"></i></span></span><h2>Choose a document to get started</h2><p>Select a processed PDF from your library. Documents still being processed will be ready to chat with once processing is complete.</p><a href="{{ route('documents.index') }}#upload"><i class="bi bi-plus-lg"></i> Upload a document</a></div>
        </div>
        <div class="composer-area"><form class="chat-composer" data-chat-form><textarea rows="1" aria-label="Ask a question about your document" placeholder="Ask anything about this document..." data-chat-input></textarea><div class="composer-bottom"><span><i class="bi bi-stars"></i> AI-powered answers grounded in your document</span><button type="submit" aria-label="Send message" data-send-message><i class="bi bi-arrow-up"></i></button></div></form><p class="chat-disclaimer">AI-generated responses may contain inaccuracies. Verify important information with the source document.</p></div>
    </section>
</div>
@endsection
