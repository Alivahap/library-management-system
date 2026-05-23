<script>
    window.initBookFormValidation = function (options) {
        const form = document.getElementById('book-form');
        if (!form) return;

        const requireImage = options.requireImage ?? false;
        const titleInput = form.querySelector('[name="title"]');
        const summaryInput = form.querySelector('[name="summary"]');
        const categorySelect = form.querySelector('[name="category_id"]');
        const imageInput = form.querySelector('[name="image"]');
        const summaryCounter = document.getElementById('summary-counter');
        const descriptionError = document.getElementById('description-error');

        const showFieldError = (el, message) => {
            let box = el.parentElement.querySelector('.js-field-error');
            if (!box) {
                box = document.createElement('p');
                box.className = 'js-field-error text-rose-500 text-xs mt-1';
                el.parentElement.appendChild(box);
            }
            box.textContent = message;
            el.classList.add('border-rose-500', 'ring-rose-500');
        };

        const clearFieldError = (el) => {
            const box = el.parentElement?.querySelector('.js-field-error');
            if (box) box.remove();
            el.classList.remove('border-rose-500', 'ring-rose-500');
        };

        const updateSummaryCounter = () => {
            if (!summaryInput || !summaryCounter) return;
            const len = summaryInput.value.length;
            summaryCounter.textContent = `${len} / 500`;
            summaryCounter.classList.toggle('text-rose-600', len > 500);
            summaryCounter.classList.toggle('text-zinc-400', len <= 500);
        };

        if (summaryInput) {
            summaryInput.addEventListener('input', () => {
                updateSummaryCounter();
                if (summaryInput.value.length <= 500) clearFieldError(summaryInput);
            });
            updateSummaryCounter();
        }

        [titleInput, categorySelect, imageInput].filter(Boolean).forEach((el) => {
            el.addEventListener('input', () => clearFieldError(el));
            el.addEventListener('change', () => clearFieldError(el));
        });

        const validateImage = (file) => new Promise((resolve) => {
            if (!file) {
                resolve(requireImage ? 'Kapak görseli zorunludur.' : null);
                return;
            }

            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
                resolve('Sadece JPEG, PNG veya WebP yükleyebilirsiniz.');
                return;
            }

            if (file.size > 2048 * 1024) {
                resolve('Dosya boyutu en fazla 2 MB olabilir.');
                return;
            }

            const img = new Image();
            const url = URL.createObjectURL(file);
            img.onload = () => {
                URL.revokeObjectURL(url);
                if (img.width < 100 || img.height < 100) {
                    resolve('Görsel en az 100×100 piksel olmalıdır.');
                } else {
                    resolve(null);
                }
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                resolve('Geçerli bir görsel dosyası seçin.');
            };
            img.src = url;
        });

        const getDescriptionText = () => {
            const editor = window.bookEditor;
            if (editor) {
                const tmp = document.createElement('div');
                tmp.innerHTML = editor.getData();
                return (tmp.textContent || tmp.innerText || '').trim();
            }
            const ta = form.querySelector('[name="description"]');
            return ta ? ta.value.replace(/<[^>]*>/g, '').trim() : '';
        };

        form.addEventListener('submit', async (e) => {
            if (window.bookEditor) {
                window.bookEditor.updateSourceElement();
            }

            let valid = true;

            [titleInput, summaryInput, categorySelect, imageInput].filter(Boolean).forEach(clearFieldError);
            if (descriptionError) {
                descriptionError.classList.add('hidden');
                descriptionError.textContent = '';
            }

            if (titleInput) {
                const t = titleInput.value.trim();
                if (!t) {
                    showFieldError(titleInput, 'Kitap adı zorunludur.');
                    valid = false;
                } else if (t.length < 3) {
                    showFieldError(titleInput, 'Kitap adı en az 3 karakter olmalıdır.');
                    valid = false;
                } else if (t.length > 255) {
                    showFieldError(titleInput, 'Kitap adı en fazla 255 karakter olabilir.');
                    valid = false;
                }
            }

            if (categorySelect && !categorySelect.value) {
                showFieldError(categorySelect, 'Lütfen bir kategori seçin.');
                valid = false;
            }

            if (summaryInput) {
                const s = summaryInput.value.trim();
                if (!s) {
                    showFieldError(summaryInput, 'Kısa özet zorunludur.');
                    valid = false;
                } else if (s.length > 500) {
                    showFieldError(summaryInput, 'Özet en fazla 500 karakter olabilir.');
                    valid = false;
                }
            }

            if (!getDescriptionText()) {
                if (descriptionError) {
                    descriptionError.textContent = 'Detaylı açıklama zorunludur.';
                    descriptionError.classList.remove('hidden');
                }
                valid = false;
            }

            if (imageInput) {
                const imageError = await validateImage(imageInput.files[0]);
                if (imageError) {
                    showFieldError(imageInput, imageError);
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
                const firstInvalid = form.querySelector('.border-rose-500, #description-error:not(.hidden)');
                (firstInvalid || form).scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    };
</script>
