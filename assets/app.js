(() => {
    'use strict';

    // Theme toggle
    const themeToggle = document.querySelector('[data-theme-toggle]');
    if (themeToggle) {
        const getEffectiveTheme = () => {
            const explicit = document.documentElement.dataset.theme;
            if (explicit === 'dark' || explicit === 'light') return explicit;
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        };

        const syncToggle = () => {
            const isDark = getEffectiveTheme() === 'dark';
            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.setAttribute('aria-label', isDark ? 'Helles Design aktivieren' : 'Dunkles Design aktivieren');
        };

        syncToggle();

        themeToggle.addEventListener('click', () => {
            const next = getEffectiveTheme() === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try {
                localStorage.setItem('feedbacksafe-theme', next);
            } catch (_) {
                // Storage blocked; keep theme for current page load
            }
            syncToggle();
        });
    }

    // Dismissible alerts
    document.querySelectorAll('[data-alert-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert');
            if (alert) alert.remove();
        });
    });

    // Copy buttons (Clipboard API with fallback)
    document.querySelectorAll('[data-copy-target], [data-copy-value]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            let text = btn.dataset.copyValue || '';
            if (!text && btn.dataset.copyTarget) {
                const target = document.getElementById(btn.dataset.copyTarget);
                if (target) text = 'value' in target ? target.value : target.textContent.trim();
            }
            if (!text) return;

            let copied = false;
            if (navigator.clipboard && window.isSecureContext) {
                try {
                    await navigator.clipboard.writeText(text);
                    copied = true;
                } catch (_) {
                    copied = false;
                }
            }
            if (!copied) {
                const helper = document.createElement('textarea');
                helper.value = text;
                helper.setAttribute('readonly', '');
                helper.style.position = 'fixed';
                helper.style.opacity = '0';
                document.body.appendChild(helper);
                helper.select();
                try {
                    document.execCommand('copy');
                    copied = true;
                } catch (_) {
                    copied = false;
                }
                helper.remove();
            }

            if (copied) {
                const label = btn.querySelector('[data-copy-label]');
                const prevText = label ? label.textContent : '';
                btn.classList.add('copy-feedback');
                if (label) label.textContent = 'Kopiert';
                window.setTimeout(() => {
                    btn.classList.remove('copy-feedback');
                    if (label) label.textContent = prevText;
                }, 1800);
            }
        });
    });

    // QR presentation modal (<dialog>)
    const qrDialog = document.getElementById('qr-dialog');
    if (qrDialog && typeof qrDialog.showModal === 'function') {
        document.querySelectorAll('[data-qr-open]').forEach((trigger) => {
            trigger.addEventListener('click', () => qrDialog.showModal());
        });

        qrDialog.querySelectorAll('[data-qr-close]').forEach((btn) => {
            btn.addEventListener('click', () => qrDialog.close());
        });

        qrDialog.addEventListener('click', (event) => {
            if (event.target === qrDialog) qrDialog.close();
        });
    }

    // Accessible star rating readout
    document.querySelectorAll('[data-star-rating]').forEach((fieldset) => {
        const status = fieldset.querySelector('[data-rating-status]');
        const inputs = fieldset.querySelectorAll('input[type="radio"]');
        inputs.forEach((input) => {
            input.addEventListener('change', () => {
                if (status) {
                    const val = Number(input.value);
                    status.textContent = `${val} von 5 Sternen gewählt`;
                }
            });
        });
    });

    // Dynamic question builder on create.php
    const builder = document.getElementById('questions-builder');
    if (builder) {
        const list = document.getElementById('questions');
        let uid = 0;
        let draggedEl = null;

        const icons = {
            grip: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/></svg>',
            star: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
            text: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="14" y2="17"/></svg>',
            up: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>',
            down: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>',
            trash: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'
        };

        const syncOrder = () => {
            const items = Array.from(list.querySelectorAll('.question-builder-item'));
            items.forEach((item, index) => {
                const pos = index + 1;
                const typeInput = item.querySelector('.question-type');
                const textInput = item.querySelector('.question-text');
                const numSpan = item.querySelector('[data-question-num]');
                const upBtn = item.querySelector('[data-move-up]');
                const downBtn = item.querySelector('[data-move-down]');

                if (typeInput) typeInput.name = `questions[${pos}][type]`;
                if (textInput) textInput.name = `questions[${pos}][text]`;
                if (numSpan) numSpan.textContent = `${pos}.`;
                if (upBtn) upBtn.disabled = index === 0;
                if (downBtn) downBtn.disabled = index === items.length - 1;
            });
        };

        const getDragAfterElement = (container, y) => {
            const elements = [...container.querySelectorAll('.question-builder-item:not(.is-dragging)')];
            return elements.reduce((closest, child) => {
                const rect = child.getBoundingClientRect();
                const offset = y - rect.top - rect.height / 2;
                if (offset < 0 && offset > closest.offset) {
                    return { offset, element: child };
                }
                return closest;
            }, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
        };

        const addQuestion = (type, initialValue = '', focusNew = false) => {
            uid += 1;
            const inputId = `q-input-${uid}`;
            const isRating = type === 'rating';
            const item = document.createElement('div');
            item.className = 'question-builder-item';
            item.draggable = true;

            item.innerHTML = `
                <div class="question-builder-item__bar">
                    <div class="question-builder-item__type">
                        <span class="drag-handle" title="Ziehen zum Sortieren">${icons.grip}</span>
                        <span data-question-num class="tabular"></span>
                        ${isRating ? icons.star : icons.text}
                        <span>${isRating ? 'Bewertungsfrage (1–5 Sterne)' : 'Textfrage'}</span>
                    </div>
                    <div class="question-builder-item__controls">
                        <button type="button" class="btn btn--ghost btn--icon" data-move-up aria-label="Frage nach oben verschieben">${icons.up}</button>
                        <button type="button" class="btn btn--ghost btn--icon" data-move-down aria-label="Frage nach unten verschieben">${icons.down}</button>
                        <button type="button" class="btn btn--danger-ghost btn--icon" data-remove aria-label="Frage entfernen">${icons.trash}</button>
                    </div>
                </div>
                <div class="field">
                    <label class="sr-only" for="${inputId}">${isRating ? 'Bewertungsfrage' : 'Textfrage'}</label>
                    <input type="hidden" class="question-type" value="${isRating ? 'rating' : 'text'}">
                    <input id="${inputId}" class="input question-text" type="text" placeholder="${isRating ? 'z. B. Wie verständlich war der Vortrag?' : 'z. B. Was hat dir besonders gefallen oder gefehlt?'}" required>
                </div>
            `;

            const textInput = item.querySelector('.question-text');
            textInput.value = initialValue;

            item.querySelector('[data-move-up]').addEventListener('click', () => {
                const prev = item.previousElementSibling;
                if (prev) {
                    list.insertBefore(item, prev);
                    syncOrder();
                    item.querySelector('[data-move-up]').focus();
                }
            });

            item.querySelector('[data-move-down]').addEventListener('click', () => {
                const next = item.nextElementSibling;
                if (next) {
                    list.insertBefore(next, item);
                    syncOrder();
                    item.querySelector('[data-move-down]').focus();
                }
            });

            item.querySelector('[data-remove]').addEventListener('click', () => {
                item.remove();
                syncOrder();
            });

            item.addEventListener('dragstart', (event) => {
                draggedEl = item;
                item.classList.add('is-dragging');
                event.dataTransfer.effectAllowed = 'move';
            });

            item.addEventListener('dragend', () => {
                item.classList.remove('is-dragging');
                draggedEl = null;
                syncOrder();
            });

            list.appendChild(item);
            syncOrder();
            if (focusNew) textInput.focus();
        };

        list.addEventListener('dragover', (event) => {
            event.preventDefault();
            if (!draggedEl) return;
            const after = getDragAfterElement(list, event.clientY);
            if (after == null) {
                list.appendChild(draggedEl);
            } else {
                list.insertBefore(draggedEl, after);
            }
        });

        builder.querySelectorAll('[data-add-question]').forEach((btn) => {
            btn.addEventListener('click', () => {
                addQuestion(btn.dataset.addQuestion, '', true);
            });
        });

        // Hydrate posted questions on validation error, or seed 1 rating + 1 text
        const initialJson = builder.dataset.initialQuestions;
        let seeded = false;
        if (initialJson) {
            try {
                const parsed = JSON.parse(initialJson);
                if (Array.isArray(parsed) && parsed.length > 0) {
                    parsed.forEach((q) => addQuestion(q.type === 'rating' ? 'rating' : 'text', q.text || ''));
                    seeded = true;
                }
            } catch (_) {
                seeded = false;
            }
        }
        if (!seeded) {
            addQuestion('rating');
            addQuestion('text');
        }
    }
})();
