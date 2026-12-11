import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const toolbar = [
    [{ header: [2, 3, false] }],
    ['bold', 'italic', 'underline'],
    [{ list: 'ordered' }, { list: 'bullet' }],
    ['link', 'blockquote'],
    ['clean'],
];

export const initQuillEditors = () => {
    document.querySelectorAll('[data-quill-editor]').forEach((host) => {
        if (host.dataset.quillReady === '1') return;

        const inputId = host.dataset.quillInput;
        const input = inputId ? document.getElementById(inputId) : null;
        if (!input) return;

        const surface = document.createElement('div');
        surface.className = 'quill-surface';
        host.appendChild(surface);

        const quill = new Quill(surface, {
            theme: 'snow',
            placeholder: host.dataset.quillPlaceholder || 'Write content…',
            modules: { toolbar },
        });

        const initial = input.value || '';
        if (initial.trim() !== '') {
            quill.root.innerHTML = initial;
        }

        const sync = () => {
            const html = quill.root.innerHTML;
            input.value = html === '<p><br></p>' ? '' : html;
        };

        quill.on('text-change', sync);
        sync();

        const form = input.closest('form');
        if (form) {
            form.addEventListener('submit', sync);
        }

        host.dataset.quillReady = '1';
        input.classList.add('sr-only');
        input.setAttribute('tabindex', '-1');
        input.setAttribute('aria-hidden', 'true');
    });
};
