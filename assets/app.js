'use strict';
// All code is inserted as text nodes, never rendered as executable HTML.
document.querySelectorAll('[data-highlight]').forEach(block => {
    const text = block.textContent;
    // Lightweight multi-language highlighting, not a full parser.
    const pattern = /(\/\/[^\n]*|#[^\n]*|\/\*[\s\S]*?\*\/)|("(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|`(?:\\.|[^`\\])*`)|(\b(?:const|let|var|function|return|async|await|if|else|for|while|class|def|import|from|public|private|static|new|echo|foreach|SELECT|INSERT|UPDATE|DELETE|WHERE|FROM|JOIN|CREATE|TABLE|int|void|true|false|null|try|catch|throw)\b)|(\b\d+(?:\.\d+)?\b)/g;
    const fragment = document.createDocumentFragment();
    let last = 0;
    for (const match of text.matchAll(pattern)) {
        fragment.append(document.createTextNode(text.slice(last, match.index)));
        const span = document.createElement('span');
        span.className = 'syntax-' + (match[1] ? 'comment' : match[2] ? 'string' : match[3] ? 'keyword' : 'number');
        span.textContent = match[0];
        fragment.append(span);
        last = match.index + match[0].length;
    }
    fragment.append(document.createTextNode(text.slice(last)));
    block.replaceChildren(fragment);
});
document.querySelectorAll('[data-theme-toggle]').forEach(button => {
    button.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        try { localStorage.setItem('cv-theme', next); } catch (_) {}
    });
});
document.querySelector('[data-menu]')?.addEventListener('click', () => {
    const sidebar = document.getElementById('sidebar');
    const isOpen = sidebar.classList.toggle('open');
    document.querySelector('[data-menu]').setAttribute('aria-expanded', String(isOpen));
});
document.addEventListener('click', event => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar?.classList.contains('open') && !sidebar.contains(event.target) && !event.target.closest('[data-menu]')) sidebar.classList.remove('open');
});
document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => { if (!confirm(form.dataset.confirm)) event.preventDefault(); });
});
document.querySelectorAll('[data-copy]').forEach(button => {
    button.addEventListener('click', async () => {
        const content = document.getElementById(button.dataset.copy).textContent;
        const label = button.querySelector('span');
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(content);
            } else {
                const temp = document.createElement('textarea');
                temp.value = content; document.body.append(temp); temp.select();
                const copied = document.execCommand('copy'); temp.remove();
                if (!copied) throw new Error('Clipboard unavailable');
            }
            label.textContent = 'Copied!';
        } catch (_) { label.textContent = 'Copy manually'; }
        setTimeout(() => { label.textContent = 'Copy code'; }, 1800);
    });
});
const editor = document.getElementById('code-input');
if (editor) {
    const count = document.getElementById('code-count');
    const update = () => { count.textContent = editor.value.split('\n').length + ' lines · ' + editor.value.length + ' chars'; };
    editor.addEventListener('input', update);
    editor.addEventListener('keydown', event => {
        if (event.key !== 'Tab' || event.shiftKey) return;
        event.preventDefault();
        editor.setRangeText('    ', editor.selectionStart, editor.selectionEnd, 'end');
        update();
    });
    update();
}
