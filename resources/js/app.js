const shell = document.querySelector('[data-app-shell]');
const sidebar = document.querySelector('[data-sidebar]');

document.querySelector('[data-collapse-sidebar]')?.addEventListener('click', () => {
    shell?.classList.toggle('sidebar-collapsed');
});

document.querySelector('[data-open-sidebar]')?.addEventListener('click', () => {
    shell?.classList.add('mobile-nav-open');
});

document.querySelector('[data-sidebar-backdrop]')?.addEventListener('click', () => {
    shell?.classList.remove('mobile-nav-open');
});

sidebar?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => shell?.classList.remove('mobile-nav-open'));
});

const profileToggle = document.querySelector('[data-profile-toggle]');
const profileMenu = document.querySelector('[data-profile-menu]');

document.querySelector('[data-password-toggle]')?.addEventListener('click', (event) => {
    const toggle = event.currentTarget;
    const passwordInput = document.querySelector('[data-password-input]');
    if (!(passwordInput instanceof HTMLInputElement)) return;

    const passwordIsVisible = passwordInput.type === 'password';
    passwordInput.type = passwordIsVisible ? 'text' : 'password';
    toggle.setAttribute('aria-label', passwordIsVisible ? 'Hide password' : 'Show password');
    toggle.setAttribute('aria-pressed', String(passwordIsVisible));
    toggle.innerHTML = passwordIsVisible ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
});

profileToggle?.addEventListener('click', () => {
    const isOpen = profileMenu?.classList.toggle('show') ?? false;
    profileToggle.setAttribute('aria-expanded', String(isOpen));
});

document.addEventListener('click', (event) => {
    if (event.target instanceof Element && !event.target.closest('[data-profile-wrap]')) {
        profileMenu?.classList.remove('show');
        profileToggle?.setAttribute('aria-expanded', 'false');
    }
});

const fileInput = document.querySelector('[data-file-input]');
const filePreview = document.querySelector('[data-file-preview]');
const dropzone = document.querySelector('[data-dropzone]');
const uploadSubmit = document.querySelector('[data-upload-submit]');

function showFilePreview(file) {
    if (!file || !filePreview) return;

    if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
        window.alert('Please choose a PDF file.');
        if (fileInput) fileInput.value = '';
        filePreview.hidden = true;
        if (uploadSubmit) uploadSubmit.hidden = true;
        return;
    }

    if (file.size > 25 * 1024 * 1024) {
        window.alert('PDF files must be 25 MB or smaller.');
        if (fileInput) fileInput.value = '';
        filePreview.hidden = true;
        if (uploadSubmit) uploadSubmit.hidden = true;
        return;
    }

    const size = file.size < 1024 * 1024
        ? `${Math.max(1, Math.round(file.size / 1024))} KB`
        : `${(file.size / (1024 * 1024)).toFixed(1)} MB`;

    filePreview.querySelector('[data-file-name]').textContent = file.name;
    filePreview.querySelector('[data-file-size]').textContent = size;
    filePreview.hidden = false;
    if (uploadSubmit) {
        uploadSubmit.hidden = false;
        uploadSubmit.disabled = false;
    }
}

fileInput?.addEventListener('change', () => showFilePreview(fileInput.files?.[0]));

['dragenter', 'dragover'].forEach((eventName) => {
    dropzone?.addEventListener(eventName, (event) => {
        event.preventDefault();
        dropzone.classList.add('dragging');
    });
});

['dragleave', 'drop'].forEach((eventName) => {
    dropzone?.addEventListener(eventName, (event) => {
        event.preventDefault();
        dropzone.classList.remove('dragging');
    });
});

dropzone?.addEventListener('drop', (event) => {
    const file = event.dataTransfer?.files?.[0];
    if (!file || !fileInput) return;

    const transfer = new DataTransfer();
    transfer.items.add(file);
    fileInput.files = transfer.files;
    showFilePreview(file);
});

const documentSearch = document.querySelector('[data-document-search]');

documentSearch?.addEventListener('input', () => {
    const query = documentSearch.value.trim().toLowerCase();
    document.querySelectorAll('[data-document-row]').forEach((row) => {
        row.hidden = !row.dataset.name?.includes(query);
    });
});

document.querySelector('[data-document-list]')?.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const deleteButton = event.target.closest('[data-delete-document]');
    if (!deleteButton) return;

    const documentName = deleteButton.getAttribute('aria-label')?.replace(/^Delete\s+/, '') ?? 'this document';
    if (!window.confirm(`Delete ${documentName}? This will permanently remove the PDF and its saved data.`)) {
        event.preventDefault();
    }
});

const chatDocumentList = document.querySelector('[data-chat-document-list]');
const selectedDocumentLabel = document.querySelector('[data-selected-document]');
const emptyChat = document.querySelector('[data-chat-empty]');
const chatThread = document.querySelector('[data-chat-thread]');
const chatSuggestions = document.querySelector('[data-suggestions]');
const chatInput = document.querySelector('[data-chat-input]');
const chatForm = document.querySelector('[data-chat-form]');
const chatScroll = document.querySelector('[data-chat-scroll]');

function updateSelectedDocument(documentButton) {
    const isReady = !documentButton.querySelector('.tiny-status.waiting, .tiny-status.error');
    const fileName = documentButton.dataset.document ?? '';

    chatDocumentList?.querySelectorAll('[data-chat-document]').forEach((button) => {
        button.classList.toggle('active', button === documentButton);
    });

    if (selectedDocumentLabel) selectedDocumentLabel.textContent = fileName;
    if (emptyChat) emptyChat.hidden = isReady;
    if (chatThread) chatThread.hidden = !isReady;

    if (isReady) {
        document.querySelectorAll('[data-message-document], [data-source-document]').forEach((label) => {
            label.textContent = fileName;
        });
    }
}

chatDocumentList?.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;
    const documentButton = event.target.closest('[data-chat-document]');
    if (documentButton) updateSelectedDocument(documentButton);
});

document.querySelector('[data-chat-search]')?.addEventListener('input', (event) => {
    const input = event.target;
    const query = input.value.trim().toLowerCase();

    chatDocumentList?.querySelectorAll('[data-chat-document]').forEach((button) => {
        button.hidden = !button.dataset.document?.toLowerCase().includes(query);
    });
});

function addUserMessage(message) {
    if (!chatThread || !message.trim()) return;

    chatSuggestions?.remove();
    const row = document.createElement('div');
    row.className = 'user-row';
    const wrap = document.createElement('div');
    wrap.className = 'user-message-wrap';
    const meta = document.createElement('div');
    meta.className = 'message-meta user-meta';
    const time = document.createElement('span');
    time.textContent = new Intl.DateTimeFormat([], { hour: 'numeric', minute: '2-digit' }).format(new Date());
    const author = document.createElement('b');
    author.textContent = 'You';
    meta.append(time, author);
    const bubble = document.createElement('div');
    bubble.className = 'user-bubble';
    bubble.textContent = message.trim();
    wrap.append(meta, bubble);
    const avatar = document.createElement('span');
    avatar.className = 'user-avatar';
    avatar.textContent = 'JD';
    row.append(wrap, avatar);
    chatThread.append(row);
    chatScroll?.scrollTo({ top: chatScroll.scrollHeight, behavior: 'smooth' });

    window.setTimeout(() => {
        const answer = document.createElement('div');
        answer.className = 'assistant-row';
        const icon = document.createElement('span');
        icon.className = 'assistant-avatar';
        icon.innerHTML = '<i class="bi bi-stars"></i>';
        const content = document.createElement('div');
        content.className = 'assistant-content';
        const answerMeta = document.createElement('div');
        answerMeta.className = 'message-meta';
        answerMeta.innerHTML = '<b>DocuChat AI</b><span>Just now</span><span class="ai-badge">AI</span>';
        const answerBubble = document.createElement('div');
        answerBubble.className = 'assistant-bubble';
        const paragraph = document.createElement('p');
        paragraph.textContent = 'Here is a quick demo response based on your document. In the full product, this answer would be grounded in the selected PDF and include the most relevant passages.';
        const source = document.createElement('div');
        source.className = 'source-reference';
        source.innerHTML = '<span class="source-icon"><i class="bi bi-bookmark-fill"></i></span>';
        const sourceName = document.createElement('b');
        sourceName.textContent = selectedDocumentLabel?.textContent ?? 'Selected document';
        const sourceText = document.createElement('span');
        sourceText.append(Object.assign(document.createElement('small'), { textContent: 'SOURCE' }), sourceName);
        const page = document.createElement('span');
        page.className = 'source-page';
        page.textContent = 'Page 4';
        source.append(sourceText, page);
        answerBubble.append(paragraph, source);
        content.append(answerMeta, answerBubble);
        answer.append(icon, content);
        chatThread.append(answer);
        chatScroll?.scrollTo({ top: chatScroll.scrollHeight, behavior: 'smooth' });
    }, 450);
}

document.querySelectorAll('[data-suggestion]').forEach((button) => {
    button.addEventListener('click', () => {
        if (chatInput) chatInput.value = button.textContent.trim();
        chatInput?.focus();
    });
});

chatForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    if (emptyChat && !emptyChat.hidden) return;
    const message = chatInput?.value ?? '';
    if (!message.trim()) return;
    addUserMessage(message);
    if (chatInput) {
        chatInput.value = '';
        chatInput.style.height = '24px';
    }
});

chatInput?.addEventListener('input', () => {
    chatInput.style.height = 'auto';
    chatInput.style.height = `${Math.min(chatInput.scrollHeight, 100)}px`;
});

document.querySelector('[data-new-chat]')?.addEventListener('click', () => {
    if (!chatThread) return;

    const fileName = selectedDocumentLabel?.textContent ?? 'your document';
    chatThread.replaceChildren();
    chatThread.innerHTML = '<div class="thread-date"><span></span><small>TODAY</small><span></span></div>';
    const row = document.createElement('div');
    row.className = 'assistant-row';
    row.innerHTML = '<span class="assistant-avatar"><i class="bi bi-stars"></i></span><div class="assistant-content"><div class="message-meta"><b>DocuChat AI</b><span>Just now</span><span class="ai-badge">AI</span></div><div class="assistant-bubble"><p>Fresh conversation started. I’m ready to help you explore <b></b>.</p><p>Ask a question or choose a suggestion to get started.</p></div></div>';
    row.querySelector('.assistant-bubble b').textContent = fileName;
    chatThread.append(row);
    if (chatInput) chatInput.value = '';
    chatScroll?.scrollTo({ top: 0, behavior: 'smooth' });
});

document.querySelector('[data-copy-answer]')?.addEventListener('click', async (event) => {
    const answer = event.currentTarget.closest('.assistant-content')?.querySelector('.answer-bubble')?.innerText;
    if (!answer || !navigator.clipboard) return;
    await navigator.clipboard.writeText(answer);
    event.currentTarget.innerHTML = '<i class="bi bi-check2"></i> Copied';
});
