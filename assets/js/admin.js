/* Admin dashboard interactions */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var csrf = ($('meta[name="csrf-token"]') || {}).content || '';

  function post(url, body, onProgress) {
    return new Promise(function (resolve, reject) {
      var xhr = new XMLHttpRequest();
      xhr.open('POST', url);
      xhr.setRequestHeader('X-CSRF-Token', csrf);
      xhr.setRequestHeader('Accept', 'application/json');
      if (onProgress) xhr.upload.addEventListener('progress', function (e) { if (e.lengthComputable) onProgress(e.loaded / e.total); });
      xhr.onload = function () {
        var data = {};
        try { data = JSON.parse(xhr.responseText); } catch (e) { data = { error: xhr.status === 413 ? 'The file is too large for the server.' : 'Unexpected server response.' }; }
        if (xhr.status >= 200 && xhr.status < 300) resolve(data); else reject(data);
      };
      xhr.onerror = function () { reject({ error: 'Network error. Please check your connection.' }); };
      xhr.send(body);
    });
  }

  /* Mobile sidebar */
  var sb = $('[data-sidebar]');
  var sbt = $('[data-sidebar-toggle]');
  if (sb && sbt) {
    sbt.addEventListener('click', function (e) { e.stopPropagation(); sb.classList.toggle('is-open'); });
    document.addEventListener('click', function (e) { if (sb.classList.contains('is-open') && !sb.contains(e.target)) sb.classList.remove('is-open'); });
  }

  /* Confirm before destructive actions */
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });

  /* Auto-hide success messages */
  $$('[data-flash].flash--success').forEach(function (f) {
    setTimeout(function () { f.style.transition = 'opacity .4s ease'; f.style.opacity = '0'; setTimeout(function () { f.remove(); }, 400); }, 4000);
  });

  /* Image preview for cover / portrait inputs */
  $$('[data-cover-input]').forEach(function (input) {
    var wrap = input.closest('.panel, .cover-drop') || document;
    var preview = $('[data-cover-preview]', wrap);
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file || !preview) return;
      preview.src = URL.createObjectURL(file);
      preview.hidden = false;
      var ph = preview.nextElementSibling;
      if (ph && ph.tagName === 'SPAN' && !ph.classList.contains('cover-drop__text')) ph.remove();
    });
    var drop = input.closest('.cover-drop');
    if (drop) {
      ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
      ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
    }
  });

  /* ------------------------------------------------------------------
     Article editor (Quill)
  ------------------------------------------------------------------ */
  var editorEls = $$('[data-editor]');
  if (editorEls.length && window.Quill) {
    var form = $('[data-article-form]');
    var dirty = false;
    var editors = [];

    editorEls.forEach(function (el) {
      var wrap = el.closest('.editor-wrap');
      var quill = new Quill(el, {
        theme: 'snow',
        placeholder: el.getAttribute('data-placeholder') || '',
        modules: {
          toolbar: {
            container: [
              [{ header: [2, 3, false] }],
              ['bold', 'italic', 'underline'],
              ['blockquote', { list: 'ordered' }, { list: 'bullet' }],
              [{ align: [] }],
              ['link', 'image'],
              ['clean']
            ],
            handlers: { image: function () { imageHandler(quill, wrap); } }
          },
          clipboard: { matchVisual: false }
        }
      });
      if (el.getAttribute('data-rtl')) {
        quill.root.setAttribute('dir', 'rtl');
        quill.root.setAttribute('lang', 'ar');
      }
      quill.on('text-change', function () { dirty = true; });
      editors.push({ quill: quill, input: $('[data-editor-input="' + el.getAttribute('data-input') + '"]', form) });
    });

    function imageHandler(quill, wrap) {
      var input = document.createElement('input');
      input.type = 'file';
      input.accept = 'image/jpeg,image/png,image/webp,image/gif';
      input.onchange = function () {
        var file = input.files[0];
        if (!file) return;
        var fd = new FormData();
        fd.append('image', file);
        wrap.classList.add('is-uploading');
        post('/admin/upload-image', fd).then(function (res) {
          var range = quill.getSelection(true);
          quill.insertEmbed(range.index, 'image', res.url, 'user');
          quill.setSelection(range.index + 1);
        }).catch(function (err) {
          alert(err.error || 'The image could not be uploaded.');
        }).finally(function () { wrap.classList.remove('is-uploading'); });
      };
      input.click();
    }

    // English / Arabic tabs
    var tabs = $('[data-lang-tabs]');
    if (tabs) {
      tabs.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-tab]');
        if (!btn) return;
        $$('[data-tab]', tabs).forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        $$('[data-pane]', form).forEach(function (pane) { pane.hidden = pane.getAttribute('data-pane') !== btn.getAttribute('data-tab'); });
      });
    }

    $$('input, textarea, select', form).forEach(function (el) { el.addEventListener('change', function () { dirty = true; }); });

    form.addEventListener('submit', function () {
      // root.innerHTML (not getSemanticHTML, which turns spaces into &nbsp; in Quill 2.0.2)
      editors.forEach(function (ed) {
        var empty = ed.quill.getText().trim() === '' && !ed.quill.root.querySelector('img');
        ed.input.value = empty ? '' : ed.quill.root.innerHTML;
      });
      dirty = false;
    });
    window.addEventListener('beforeunload', function (e) {
      if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
    // Ctrl/Cmd + S to save
    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); form.requestSubmit(); }
    });
  }

  /* ------------------------------------------------------------------
     Gallery: multi upload with progress
  ------------------------------------------------------------------ */
  var uploader = $('[data-uploader]');
  var grid = $('[data-photo-grid]');
  var template = $('[data-photo-template]');

  if (uploader && grid) {
    var drop = $('[data-drop]', uploader);
    var input = $('[data-file-input]', uploader);
    var list = $('[data-upload-list]', uploader);
    var albumInput = $('[data-upload-album]', uploader);

    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
    drop.addEventListener('drop', function (e) { e.preventDefault(); handleFiles(e.dataTransfer.files); });
    input.addEventListener('change', function () { handleFiles(input.files); input.value = ''; });

    // Upload one by one so large batches don't hit server limits
    function handleFiles(fileList) {
      var files = Array.prototype.slice.call(fileList).filter(function (f) { return /^image\//.test(f.type); });
      var queue = Promise.resolve();
      files.forEach(function (file) {
        var li = document.createElement('li');
        li.innerHTML = '<span></span><em></em><div class="bar"><i></i></div>';
        li.querySelector('span').textContent = file.name;
        li.querySelector('em').textContent = 'Waiting…';
        list.prepend(li);
        queue = queue.then(function () { return uploadOne(file, li); });
      });
    }

    function uploadOne(file, li) {
      var bar = li.querySelector('.bar i');
      var status = li.querySelector('em');
      status.textContent = 'Uploading…';
      var fd = new FormData();
      fd.append('photos[]', file);
      fd.append('album', albumInput.value);
      return post('/admin/gallery/upload', fd, function (p) { bar.style.width = Math.round(p * 90) + '%'; })
        .then(function (res) {
          bar.style.width = '100%';
          li.classList.add('is-done');
          status.textContent = 'Done';
          (res.saved || []).forEach(addPhoto);
          setTimeout(function () { li.remove(); }, 2500);
        })
        .catch(function (err) {
          li.classList.add('is-error');
          status.textContent = (err.errors && err.errors[0]) || err.error || 'Failed';
        });
    }

    function addPhoto(p) {
      var html = template.innerHTML.split('__ID__').join(p.id).split('__THUMB__').join(p.thumb);
      var tmp = document.createElement('div');
      tmp.innerHTML = html.trim();
      var el = tmp.firstElementChild;
      $('.photo__caption', el).value = p.caption || '';
      $('.photo__album', el).value = p.album || '';
      grid.prepend(el);
      bindPhoto(el);
      var empty = $('.empty-state');
      if (empty) empty.remove();
    }
  }

  /* Photo caption auto-save, delete and drag-to-reorder */
  function bindPhoto(el) {
    var form = $('[data-photo-form]', el);
    var saved = $('.photo__saved', el);
    var timer;
    $$('input:not([type=hidden])', form).forEach(function (inp) {
      inp.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
          post(form.action, new FormData(form)).then(function () {
            saved.textContent = 'Saved ✓';
            setTimeout(function () { saved.textContent = ''; }, 1500);
          }).catch(function () { saved.textContent = 'Not saved'; });
        }, 700);
      });
      inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); });

    var del = $('[data-photo-delete]', el);
    del.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!confirm('Delete this photo from the gallery?')) return;
      post(del.action, new FormData(del)).then(function () {
        el.style.opacity = '0';
        el.style.transform = 'scale(.95)';
        setTimeout(function () { el.remove(); }, 200);
      }).catch(function (err) { alert(err.error || 'Could not delete the photo.'); });
    });

    el.addEventListener('dragstart', function (e) {
      if (e.target.closest('input')) { e.preventDefault(); return; }
      el.classList.add('is-dragging');
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', el.dataset.id);
    });
    el.addEventListener('dragend', function () {
      el.classList.remove('is-dragging');
      $$('.photo.is-over', grid).forEach(function (p) { p.classList.remove('is-over'); });
      saveOrder();
    });
    el.addEventListener('dragover', function (e) {
      e.preventDefault();
      var dragging = $('.photo.is-dragging', grid);
      if (!dragging || dragging === el) return;
      var r = el.getBoundingClientRect();
      var after = (e.clientX - r.left) / r.width > 0.5;
      grid.insertBefore(dragging, after ? el.nextSibling : el);
    });
  }

  var orderTimer;
  function saveOrder() {
    clearTimeout(orderTimer);
    orderTimer = setTimeout(function () {
      var ids = $$('.photo', grid).map(function (p) { return p.dataset.id; });
      var xhr = new XMLHttpRequest();
      xhr.open('POST', grid.getAttribute('data-reorder-url'));
      xhr.setRequestHeader('Content-Type', 'application/json');
      xhr.setRequestHeader('X-CSRF-Token', csrf);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.send(JSON.stringify({ ids: ids }));
    }, 300);
  }

  if (grid) $$('.photo', grid).forEach(bindPhoto);
})();
