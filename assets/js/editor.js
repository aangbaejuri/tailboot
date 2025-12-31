document.addEventListener('DOMContentLoaded', () => {
    const editor = document.getElementById('document-editor');
    if (!editor) return;

    const margins = editor.dataset.margins ? JSON.parse(editor.dataset.margins) : { top: 2.54, bottom: 2.54, left: 2.54, right: 2.54 };
    editor.style.padding = `${margins.top}cm ${margins.right}cm ${margins.bottom}cm ${margins.left}cm`;

    updateStats();

    editor.addEventListener('keyup', handleEditorChange);
    editor.addEventListener('click', handleEditorChange);
    editor.addEventListener('mouseup', updateToolbarState);
    editor.addEventListener('paste', handleEditorChange);

    document.addEventListener('selectionchange', updateToolbarState);
});

function handleEditorChange() {
    updateStats();
    updateToolbarState();
}

function updateStats() {
    const editor = document.getElementById('document-editor');
    if (!editor) return;

    const a4HeightCm = 29.7;
    const pxPerCm = 37.795275591;
    const a4HeightPx = a4HeightCm * pxPerCm;

    const margins = editor.dataset.margins ? JSON.parse(editor.dataset.margins) : { top: 2.54, bottom: 2.54, left: 2.54, right: 2.54 };
    const marginTopPx = margins.top * pxPerCm;
    const marginBottomPx = margins.bottom * pxPerCm;
    const contentHeightPerPage = a4HeightPx - marginTopPx - marginBottomPx;

    const contentHeight = editor.scrollHeight;
    const totalPages = Math.max(1, Math.ceil(contentHeight / a4HeightPx));

    const text = editor.innerText || '';
    const wordCount = text.trim().split(/\s+/).filter(w => w.length > 0).length;

    const pageStat = document.getElementById('stat-pages');
    const wordStat = document.getElementById('stat-words');

    if (pageStat) pageStat.textContent = `${totalPages} Halaman`;
    if (wordStat) wordStat.textContent = `${wordCount} Kata`;
}

function updateToolbarState() {
    const selection = window.getSelection();
    if (!selection.rangeCount) return;

    const commands = ['bold', 'italic', 'underline', 'strikeThrough'];
    commands.forEach(cmd => {
        const btn = document.querySelector(`[data-cmd="${cmd}"]`);
        if (btn) {
            btn.classList.toggle('active', document.queryCommandState(cmd));
        }
    });

    const alignSelect = document.getElementById('select-align');
    if (alignSelect) {
        if (document.queryCommandState('justifyCenter')) alignSelect.value = 'justifyCenter';
        else if (document.queryCommandState('justifyRight')) alignSelect.value = 'justifyRight';
        else if (document.queryCommandState('justifyFull')) alignSelect.value = 'justifyFull';
        else alignSelect.value = 'justifyLeft';
    }

    const blockSelect = document.getElementById('select-formatBlock');
    if (blockSelect) {
        const block = document.queryCommandValue('formatBlock');
        blockSelect.value = block ? `<${block}>` : '<p>';
    }
}

function execCmd(command, value = null) {
    const editor = document.getElementById('document-editor');
    if (editor) {
        editor.focus();
        document.execCommand(command, false, value);

        setTimeout(() => {
            updateToolbarState();
            updateStats();
        }, 10);
    }
}

function toggleUppercase() {
    const selection = window.getSelection();
    if (!selection.rangeCount) return;

    const range = selection.getRangeAt(0);
    const selectedText = range.toString();

    if (!selectedText) return;

    let parentElement = range.commonAncestorContainer;
    if (parentElement.nodeType === Node.TEXT_NODE) {
        parentElement = parentElement.parentElement;
    }

    const hasUppercase = parentElement.style && parentElement.style.textTransform === 'uppercase';

    if (hasUppercase && parentElement.tagName === 'SPAN') {
        const textNode = document.createTextNode(parentElement.textContent);
        parentElement.parentNode.replaceChild(textNode, parentElement);
    } else {
        const span = document.createElement('span');
        span.style.textTransform = 'uppercase';

        try {
            range.surroundContents(span);
        } catch (e) {
            span.textContent = selectedText;
            range.deleteContents();
            range.insertNode(span);
        }
    }

    const editor = document.getElementById('document-editor');
    if (editor) editor.focus();

    setTimeout(() => {
        updateStats();
    }, 10);
}

function openPageSetup() {
    document.getElementById('pageSetupModal').classList.remove('hidden');
}

function closePageSetup() {
    document.getElementById('pageSetupModal').classList.add('hidden');
}

function applyPageSetup() {
    const top = parseFloat(document.getElementById('marginTop').value);
    const bottom = parseFloat(document.getElementById('marginBottom').value);
    const left = parseFloat(document.getElementById('marginLeft').value);
    const right = parseFloat(document.getElementById('marginRight').value);

    const editor = document.getElementById('document-editor');
    if (editor) {
        editor.style.padding = `${top}cm ${right}cm ${bottom}cm ${left}cm`;
        editor.dataset.margins = JSON.stringify({ top, bottom, left, right });
    }

    closePageSetup();
    updateStats();
}

function saveContent(url, token) {
    const editor = document.getElementById('document-editor');
    if (!editor) return;

    const content = editor.innerHTML;
    const margins = editor.dataset.margins ? JSON.parse(editor.dataset.margins) : { top: 2.54, bottom: 2.54, left: 2.54, right: 2.54 };

    fetch(url, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            content: content,
            margin_top: margins.top,
            margin_bottom: margins.bottom,
            margin_left: margins.left,
            margin_right: margins.right
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                showToast(data.message, 'success');
            } else {
                showToast('Jurnal berhasil disimpan!', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat menyimpan', 'error');
        });
}

