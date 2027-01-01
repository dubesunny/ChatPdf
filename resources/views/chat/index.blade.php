@extends('layouts.app')

@section('title', 'Chat')
@section('breadcrumb', 'Chat')

@section('content')
<div class="chat-page">
    <aside class="chat-documents">
        <div class="chat-documents-top"><div><div class="eyebrow"><span class="eyebrow-dot"></span> YOUR LIBRARY</div><h1>Your Documents</h1></div><button class="small-icon-button" type="button" aria-label="Search documents"><i class="bi bi-search"></i></button></div>
        <div class="chat-doc-search"><i class="bi bi-search"></i><input type="search" aria-label="Filter your documents" placeholder="Find a document" data-chat-search></div>
        <div class="chat-doc-group"><span class="list-label">RECENT <span>4</span></span>
            <div class="chat-document-list" data-chat-document-list>
                <button class="chat-document active" type="button" data-chat-document data-document="Product Strategy 2025.pdf"><span class="mini-pdf"><i class="bi bi-file-earmark-pdf-fill"></i></span><span class="chat-doc-copy"><b>Product Strategy 2025.pdf</b><small><span class="tiny-status"></span> Ready to chat</small></span><i class="bi bi-check2 selected-check"></i></button>
                <button class="chat-document" type="button" data-chat-document data-document="Q3 Market Research.pdf"><span class="mini-pdf violet"><i class="bi bi-file-earmark-pdf-fill"></i></span><span class="chat-doc-copy"><b>Q3 Market Research.pdf</b><small><span class="tiny-status"></span> Ready to chat</small></span><i class="bi bi-check2 selected-check"></i></button>
                <button class="chat-document" type="button" data-chat-document data-document="Brand Guidelines.pdf"><span class="mini-pdf amber"><i class="bi bi-file-earmark-pdf-fill"></i></span><span class="chat-doc-copy"><b>Brand Guidelines.pdf</b><small><span class="tiny-status waiting"></span> Processing</small></span><i class="bi bi-three-dots"></i></button>
                <button class="chat-document" type="button" data-chat-document data-document="Employee Handbook.pdf"><span class="mini-pdf rose"><i class="bi bi-file-earmark-pdf-fill"></i></span><span class="chat-doc-copy"><b>Employee Handbook.pdf</b><small><span class="tiny-status error"></span> Processing failed</small></span><i class="bi bi-three-dots"></i></button>
            </div>
        </div>
        <a class="add-document-link" href="{{ route('documents.index') }}"><i class="bi bi-plus-circle"></i> Add a document</a>
        <div class="chat-sidebar-foot"><span class="secure-mark"><i class="bi bi-shield-lock"></i></span><span><b>Your chats stay private</b><small>Only you can access your documents</small></span></div>
    </aside>

    <section class="chat-main" aria-label="Document chat">
        <div class="chat-header"><div class="chat-selected-file"><span class="mini-pdf"><i class="bi bi-file-earmark-pdf-fill"></i></span><span><small>CHATTING WITH</small><b data-selected-document>Product Strategy 2025.pdf</b></span><i class="bi bi-chevron-down"></i></div><div class="chat-header-actions"><span class="secure-chip"><i class="bi bi-lock-fill"></i> Private chat</span><button class="new-chat-button" type="button" data-new-chat><i class="bi bi-plus-lg"></i> New chat</button><button class="small-icon-button" type="button" aria-label="More options"><i class="bi bi-three-dots"></i></button></div></div>
        <div class="chat-scroll" data-chat-scroll>
            <div class="chat-thread" data-chat-thread>
                <div class="thread-date"><span></span><small>TODAY</small><span></span></div>
                <div class="assistant-row"><span class="assistant-avatar"><i class="bi bi-stars"></i></span><div class="assistant-content"><div class="message-meta"><b>DocuChat AI</b><span>10:42 AM</span><span class="ai-badge">AI</span></div><div class="assistant-bubble"><p>Hi Jamie! I’ve read through <b data-message-document>Product Strategy 2025.pdf</b> and I’m ready to help you explore it.</p><p>Ask me anything about the goals, initiatives, or key takeaways. I’ll point you to the exact page so you can verify the details.</p></div></div></div>
                <div class="suggestions-block" data-suggestions><span class="suggestions-label"><i class="bi bi-lightning-charge"></i> SUGGESTED QUESTIONS</span><div class="suggestion-list"><button type="button" data-suggestion>What are the main strategic priorities?</button><button type="button" data-suggestion>Summarize the key initiatives for 2025</button><button type="button" data-suggestion>What metrics define success?</button></div></div>
                <div class="user-row"><div class="user-message-wrap"><div class="message-meta user-meta"><span>10:44 AM</span><b>You</b></div><div class="user-bubble">What are the main strategic priorities?</div></div><span class="user-avatar">JD</span></div>
                <div class="assistant-row"><span class="assistant-avatar"><i class="bi bi-stars"></i></span><div class="assistant-content"><div class="message-meta"><b>DocuChat AI</b><span>10:44 AM</span><span class="ai-badge">AI</span></div><div class="assistant-bubble answer-bubble"><p>The document outlines <b>three strategic priorities</b> for 2025:</p><ol><li><b>Deepen customer relationships</b> by improving onboarding and building more personalized experiences.</li><li><b>Expand into new markets</b> with a focused launch strategy across three priority regions.</li><li><b>Build for sustainable scale</b> by investing in platform reliability and operational efficiency.</li></ol><p>Together, these priorities are intended to support durable growth while keeping the customer experience at the center.</p><div class="source-reference"><span class="source-icon"><i class="bi bi-bookmark-fill"></i></span><span><small>SOURCE</small><b data-source-document>Product Strategy 2025.pdf</b></span><span class="source-page">Page 4 <i class="bi bi-arrow-up-right"></i></span></div></div><div class="answer-actions"><button type="button" aria-label="Copy answer" data-copy-answer><i class="bi bi-copy"></i> Copy</button><button type="button" aria-label="Helpful answer"><i class="bi bi-hand-thumbs-up"></i></button><button type="button" aria-label="Not helpful"><i class="bi bi-hand-thumbs-down"></i></button></div></div></div>
            </div>
            <div class="empty-chat-state" data-chat-empty hidden><span class="empty-chat-icon"><i class="bi bi-file-earmark-text"></i><span><i class="bi bi-stars"></i></span></span><h2>Choose a document to get started</h2><p>Select a PDF from your library and ask anything about its contents. Your answers will include page references so you can check the source.</p><a href="{{ route('documents.index') }}"><i class="bi bi-plus-lg"></i> Upload a document</a></div>
        </div>
        <div class="composer-area"><form class="chat-composer" data-chat-form><textarea rows="1" aria-label="Ask a question about your document" placeholder="Ask anything about this document..." data-chat-input></textarea><div class="composer-bottom"><span><i class="bi bi-stars"></i> AI-powered answers grounded in your document</span><button type="submit" aria-label="Send message" data-send-message><i class="bi bi-arrow-up"></i></button></div></form><p class="chat-disclaimer">AI-generated responses may contain inaccuracies. Verify important information with the source document.</p></div>
    </section>
</div>
@endsection
