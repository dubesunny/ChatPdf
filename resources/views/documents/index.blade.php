@extends('layouts.app')

@section('title', 'My Documents')
@section('breadcrumb', 'Documents')

@section('content')
<div class="content-wrap">
    <div class="page-heading heading-row">
        <div>
            <div class="eyebrow"><span class="eyebrow-dot"></span> YOUR LIBRARY</div>
            <h1>My Documents</h1>
            <p>Manage your PDF documents and chat with their content.</p>
        </div>
        <a class="btn btn-primary-soft" href="#upload"><i class="bi bi-plus-lg"></i> Upload document</a>
    </div>

    <section class="upload-card" id="upload" aria-labelledby="upload-title">
        <div class="upload-heading">
            <div class="section-icon"><i class="bi bi-cloud-arrow-up"></i></div>
            <div><h2 id="upload-title">Add a document</h2><p>Upload a PDF and start asking questions in seconds.</p></div>
        </div>
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" data-upload-form>
            @csrf
            <label class="dropzone" for="pdf-file" data-dropzone>
                <input id="pdf-file" name="file" type="file" accept="application/pdf,.pdf" required data-file-input>
                <span class="drop-icon"><i class="bi bi-file-earmark-pdf"></i></span>
                <strong>Drag and drop your PDF here</strong>
                <span class="drop-copy">or <span class="browse-link">browse files</span> from your computer</span>
                <span class="format-pill"><i class="bi bi-filetype-pdf"></i> PDF files only</span>
                <span class="file-preview" data-file-preview hidden><i class="bi bi-file-earmark-pdf-fill"></i><span data-file-name></span><small data-file-size></small><i class="bi bi-check-circle-fill preview-check"></i></span>
            </label>
            @error('file')
                <div class="upload-message upload-message-error" role="alert"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
            @enderror
            @if (session('success'))
                <div class="upload-message upload-message-success" role="status"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            <div class="upload-action-row">
                <button class="upload-submit" type="submit" data-upload-submit hidden disabled><i class="bi bi-cloud-arrow-up"></i> Upload PDF</button>
            </div>
        </form>
        <div class="upload-footer"><span><i class="bi bi-shield-check"></i> Your documents are private and secure</span><span>By uploading, you agree to our <a href="#upload">Terms of Service</a></span></div>
    </section>

    <section class="documents-section" aria-labelledby="documents-title">
        <div class="section-heading-row">
            <div><h2 id="documents-title">All documents <span class="count-badge">{{ $documents->count() }}</span></h2><p>Your documents, all in one place.</p></div>
            <div class="document-tools"><label class="search-box"><i class="bi bi-search"></i><input type="search" placeholder="Search documents" aria-label="Search documents" data-document-search></label><button class="filter-button" type="button"><i class="bi bi-sliders2"></i><span>Filter</span><i class="bi bi-chevron-down"></i></button></div>
        </div>
        @if (session('document_error'))
            <div class="upload-message upload-message-error document-feedback" role="alert"><i class="bi bi-exclamation-circle-fill"></i> {{ session('document_error') }}</div>
        @endif
        <div class="document-table-card">
            <div class="table-responsive">
                <table class="table documents-table align-middle mb-0">
                    <thead><tr><th>DOCUMENT</th><th>FILE SIZE</th><th>UPLOADED</th><th>STATUS</th><th class="text-end">ACTIONS</th></tr></thead>
                    <tbody data-document-list>
                        @forelse ($documents as $document)
                            @php
                                [$statusLabel, $statusClass] = match ($document->status) {
                                    'processed' => ['Processed', 'processed'],
                                    'processing' => ['Processing', 'processing'],
                                    'failed' => ['Failed', 'failed'],
                                    default => ['Pending', 'processing'],
                                };
                            @endphp
                            <tr data-document-row data-name="{{ \Illuminate\Support\Str::lower($document->original_name) }}">
                                <td><div class="document-name"><span class="pdf-icon"><i class="bi bi-file-earmark-pdf-fill"></i></span><span><b>{{ $document->original_name }}</b><small>PDF document</small></span></div></td>
                                <td>{{ $document->formatted_file_size }}</td>
                                <td>{{ $document->created_at->format('M j, Y') }}</td>
                                <td><span class="status status-{{ $statusClass }}">@if ($statusClass === 'processed')<i class="bi bi-check-circle-fill"></i>@elseif ($statusClass === 'failed')<i class="bi bi-exclamation-circle-fill"></i>@else<span class="processing-dot"></span>@endif {{ $statusLabel }}</span></td>
                                <td><div class="row-actions">@if ($document->status === 'processed')<a class="action-chat" href="{{ route('chat.index') }}"><i class="bi bi-chat-left-text"></i> Chat</a>@else<button class="action-chat action-disabled" type="button" disabled><i class="bi bi-chat-left-text"></i> Chat</button>@endif<form method="POST" action="{{ route('documents.destroy', $document) }}" data-delete-form>@csrf @method('DELETE')<button class="action-icon action-delete" type="submit" aria-label="Delete {{ $document->original_name }}" data-delete-document><i class="bi bi-trash3"></i></button></form></div></td>
                            </tr>
                        @empty
                            <tr data-empty-documents><td colspan="5"><div class="documents-empty"><span><i class="bi bi-file-earmark-pdf"></i></span><b>No documents yet</b><small>Upload a PDF above to start building your library.</small></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-bottom"><span>Showing <b data-document-count>{{ $documents->count() }}</b> documents</span><div class="pagination"><button type="button" disabled aria-label="Previous page"><i class="bi bi-chevron-left"></i></button><button class="current-page" type="button">1</button><button type="button" disabled aria-label="Next page"><i class="bi bi-chevron-right"></i></button></div></div>
        </div>
    </section>
    <div class="help-banner"><span class="help-sparkle"><i class="bi bi-stars"></i></span><div><b>Make your documents work for you</b><span>Pick any processed PDF and start a conversation with your AI assistant.</span></div><a href="{{ route('chat.index') }}">Go to chat <i class="bi bi-arrow-right"></i></a></div>
</div>
@endsection
