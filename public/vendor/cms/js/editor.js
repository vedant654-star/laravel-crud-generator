/**
 * CMS Theme — Editor JS
 * Initialises the rich text editor (TinyMCE-compatible config)
 * Site: Laravel
 */

(function () {
    'use strict';

    // ── TinyMCE init (if available) ─────────────────────────────
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector:    '.cms-editor',
            height:      450,
            menubar:     false,
            plugins:     'lists link image media table code fullscreen wordcount',
            toolbar:     'undo redo | formatselect | bold italic underline strikethrough | ' +
                         'alignleft aligncenter alignright | bullist numlist | ' +
                         'link image media table | code fullscreen',
            content_css: '/vendor/cms/css/editor-style.css',
            content_style: 'body { max-width: 720px; margin: 0 auto; padding: 1.5rem; }',
            formats: {
                alignleft:   { selector: 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes: 'text-start' },
                aligncenter: { selector: 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes: 'text-center' },
                alignright:  { selector: 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes: 'text-end' },
            },
            images_upload_url: '/cms/media',
            images_upload_handler: function (blobInfo, success, failure) {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

                fetch('/cms/media', { method: 'POST', body: formData })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data.success) success(data.url);
                        else failure('Upload failed: ' + (data.message || 'Unknown error'));
                    })
                    .catch(function () { failure('Upload request failed.'); });
            },
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save(); // sync back to textarea
                });
            },
        });
    }

    // ── Slug auto-generation from title ─────────────────────────
    const titleInput = document.getElementById('title');
    const slugInput  = document.getElementById('slug');

    if (titleInput && slugInput) {
        let slugEdited = slugInput.value.length > 0;

        titleInput.addEventListener('input', function () {
            if (! slugEdited) {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        });

        slugInput.addEventListener('input', function () {
            slugEdited = slugInput.value.length > 0;
        });
    }

    // ── Character counter for excerpt / meta ────────────────────
    document.querySelectorAll('[data-max-chars]').forEach(function (el) {
        const max     = parseInt(el.getAttribute('data-max-chars'), 10);
        const counter = document.createElement('small');
        counter.className = 'text-muted d-block mt-1';
        el.insertAdjacentElement('afterend', counter);

        function update() {
            const remaining = max - el.value.length;
            counter.textContent = remaining + ' characters remaining';
            counter.classList.toggle('text-danger', remaining < 0);
        }

        el.addEventListener('input', update);
        update();
    });

})();
