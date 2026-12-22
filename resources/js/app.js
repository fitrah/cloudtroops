import './bootstrap';

const feedbackSection = document.getElementById('feedback');

if (feedbackSection) {
    const formPanel = document.getElementById('feedback-form');
    const toggleButtons = feedbackSection.querySelectorAll('[data-feedback-toggle]');

    const setOpen = (open) => {
        feedbackSection.classList.toggle('is-collapsed', !open);

        if (formPanel) {
            formPanel.hidden = !open;
        }

        toggleButtons.forEach((button) => {
            button.setAttribute('aria-expanded', String(open));
            button.textContent = open ? 'Tutup form' : 'Beri feedback';
        });
    };

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const willOpen = feedbackSection.classList.contains('is-collapsed');
            setOpen(willOpen);

            if (willOpen && formPanel) {
                formPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });
}

// Article editor: server-rendered markdown preview + inline image upload
const articleForm = document.getElementById('article-form');

if (articleForm) {
    const bodyInput = document.getElementById('article-body');
    const previewBtn = document.getElementById('article-preview-btn');
    const previewPanel = document.getElementById('article-preview-panel');
    const previewContent = document.getElementById('article-preview-content');
    const imageInput = document.getElementById('article-image-input');
    const insertImageBtn = document.getElementById('article-insert-image');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (previewBtn && bodyInput && previewPanel && previewContent) {
        previewBtn.addEventListener('click', async () => {
            previewBtn.disabled = true;
            try {
                const response = await fetch(articleForm.dataset.previewUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ body: bodyInput.value }),
                });
                if (!response.ok) throw new Error('preview failed');
                const data = await response.json();
                previewContent.innerHTML = data.html || '';
                previewPanel.hidden = false;
                previewPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } catch (error) {
                alert('Gagal memuat pratinjau. Coba lagi.');
            } finally {
                previewBtn.disabled = false;
            }
        });
    }

    if (imageInput && insertImageBtn && bodyInput) {
        insertImageBtn.addEventListener('click', () => imageInput.click());
        imageInput.addEventListener('change', async () => {
            const file = imageInput.files?.[0];
            if (!file) return;

            const payload = new FormData();
            payload.append('image', file);
            insertImageBtn.disabled = true;
            try {
                const response = await fetch(articleForm.dataset.imageUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: payload,
                });
                if (!response.ok) throw new Error('upload failed');
                const data = await response.json();
                const alt = file.name.replace(/\.[^.]+$/, '');
                const markdown = `\n![${alt}](${data.url})\n`;
                const start = bodyInput.selectionStart ?? bodyInput.value.length;
                const end = bodyInput.selectionEnd ?? bodyInput.value.length;
                bodyInput.value = bodyInput.value.slice(0, start) + markdown + bodyInput.value.slice(end);
                bodyInput.focus();
                bodyInput.selectionStart = bodyInput.selectionEnd = start + markdown.length;
            } catch (error) {
                alert('Gagal mengunggah gambar. Pastikan ukuran di bawah 2MB.');
            } finally {
                insertImageBtn.disabled = false;
                imageInput.value = '';
            }
        });
    }
}

// Copy share link
document.querySelectorAll('[data-share-url]').forEach((button) => {
    const originalLabel = button.textContent;
    button.addEventListener('click', async () => {
        const url = button.dataset.shareUrl;
        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(url);
            } else {
                const temp = document.createElement('textarea');
                temp.value = url;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                temp.remove();
            }
            button.textContent = '✅ Tautan tersalin';
        } catch (error) {
            window.prompt('Salin tautan ini:', url);
        }
        setTimeout(() => {
            button.textContent = originalLabel;
        }, 2200);
    });
});
