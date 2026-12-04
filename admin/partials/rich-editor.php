<?php
if (empty($richEditors) || !is_array($richEditors)) {
    return;
}
?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
  .ql-wrap { margin: 0 0 4px; width: 100%; }
  .ql-wrap .ql-toolbar.ql-snow {
    border: 1px solid #e5e0d8 !important;
    border-radius: 10px 10px 0 0;
    background: #faf8f5;
    padding: 8px;
  }
  .ql-wrap .ql-container.ql-snow {
    border: 1px solid #e5e0d8 !important;
    border-top: 0 !important;
    border-radius: 0 0 10px 10px;
    min-height: 280px;
    font-size: 15px;
    background: #fff;
  }
  .ql-wrap .ql-editor {
    min-height: 260px;
    line-height: 1.65;
    padding: 14px 16px;
    cursor: text;
  }
  .ql-wrap .ql-editor.ql-blank::before {
    font-style: normal;
    color: #9a8f82;
  }
  .ql-wrap .ql-editor img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
  }
  .ql-snow .ql-tooltip { z-index: 60; }
  .ql-snow .ql-picker.ql-expanded .ql-picker-options { z-index: 60; }
  textarea.rich-source { display: none !important; }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
(function () {
  var configs = <?= json_encode(array_values($richEditors), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

  function uploadImage(file, folder) {
    var fd = new FormData();
    fd.append('file', file);
    fd.append('folder', folder || 'editor');
    return fetch('/admin/editor-upload.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    }).then(function (r) { return r.json(); });
  }

  configs.forEach(function (cfg) {
    var ta = document.querySelector('textarea[name="' + cfg.id + '"]')
          || document.getElementById(cfg.id);
    if (!ta) return;

    ta.classList.add('rich-source');

    var wrap = document.createElement('div');
    wrap.className = 'ql-wrap';
    var host = document.createElement('div');
    host.style.minHeight = '280px';
    wrap.appendChild(host);

    // Insert after the textarea (which sits in .editor-block, not in a <label>)
    ta.parentNode.insertBefore(wrap, ta.nextSibling);

    var quill = new Quill(host, {
      theme: 'snow',
      placeholder: cfg.placeholder || 'İçeriğinizi yazın…',
      modules: {
        toolbar: {
          container: [
            [{ header: [1, 2, 3, false] }],
            [{ font: [] }],
            [{ size: ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ color: [] }, { background: [] }],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ align: [] }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean']
          ],
          handlers: {
            image: function () {
              var input = document.createElement('input');
              input.setAttribute('type', 'file');
              input.setAttribute('accept', 'image/*');
              input.click();
              input.onchange = function () {
                var file = input.files && input.files[0];
                if (!file) return;
                var range = quill.getSelection(true) || { index: quill.getLength() };
                var marker = 'Yükleniyor…';
                quill.insertText(range.index, marker, 'user');
                uploadImage(file, cfg.folder || 'editor').then(function (res) {
                  quill.deleteText(range.index, marker.length);
                  if (res && res.ok && res.url) {
                    quill.insertEmbed(range.index, 'image', res.url, 'user');
                    quill.setSelection(range.index + 1);
                  } else {
                    alert((res && res.error) || 'Görsel yüklenemedi');
                  }
                }).catch(function () {
                  try { quill.deleteText(range.index, marker.length); } catch (err) {}
                  alert('Görsel yüklenemedi');
                });
              };
            }
          }
        }
      }
    });

    var initial = ta.value || '';
    if (initial.trim()) {
      try {
        quill.clipboard.dangerouslyPasteHTML(initial);
      } catch (err) {
        quill.root.innerHTML = initial;
      }
    }

    var form = ta.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        ta.value = quill.root.innerHTML;
      });
    }
  });
})();
</script>
