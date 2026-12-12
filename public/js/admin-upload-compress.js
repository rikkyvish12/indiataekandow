/**
 * India Taekwondo Admin — Automatic Client-Side Image Optimizer
 * Prevents PHP 413 PostTooLargeException (e.g. default 2M upload_max_filesize / 8M post_max_size)
 * by transparently resizing/compressing oversized images (> 1.4 MB) to crisp 1920px HD JPEGs
 * right inside the file input before form submission.
 */
(function () {
  'use strict';

  var MAX_BYTES = 1400 * 1024; // 1.4 MB target (safely below PHP default 2M limit)
  var MAX_DIM = 1920;

  function formatSize(bytes) {
    if (bytes >= 1024 * 1024) {
      return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }
    return Math.round(bytes / 1024) + ' KB';
  }

  function showStatus(input, text, isInfo) {
    var parent = input.closest('.custom-file, .custom-file-container, .form-group') || input.parentElement;
    if (!parent) return;
    var badge = parent.querySelector('.adm-compress-note');
    if (!badge) {
      badge = document.createElement('div');
      badge.className = 'adm-compress-note';
      badge.style.cssText = 'font-size:12px;margin-top:6px;padding:5px 10px;border-radius:8px;display:inline-block;';
      parent.appendChild(badge);
    }
    badge.style.background = isInfo ? 'rgba(29, 78, 216, 0.10)' : 'rgba(21, 128, 61, 0.12)';
    badge.style.color = isInfo ? '#1d4ed8' : '#15803d';
    badge.textContent = text;
  }

  function compressImageFile(file) {
    return new Promise(function (resolve, reject) {
      var reader = new FileReader();
      reader.onerror = reject;
      reader.onload = function (ev) {
        var img = new Image();
        img.onerror = reject;
        img.onload = function () {
          var w = img.naturalWidth || img.width;
          var h = img.naturalHeight || img.height;
          if (w > MAX_DIM || h > MAX_DIM) {
            var ratio = Math.min(MAX_DIM / w, MAX_DIM / h);
            w = Math.round(w * ratio);
            h = Math.round(h * ratio);
          }

          var canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          var ctx = canvas.getContext('2d');
          ctx.fillStyle = '#ffffff';
          ctx.fillRect(0, 0, w, h);
          ctx.drawImage(img, 0, 0, w, h);

          var qualities = [0.88, 0.80, 0.72, 0.62];
          var tryQuality = function (idx) {
            var q = qualities[idx];
            canvas.toBlob(function (blob) {
              if (!blob) {
                reject(new Error('Compression failed'));
                return;
              }
              if (blob.size <= MAX_BYTES || idx === qualities.length - 1) {
                var baseName = file.name.replace(/\.[^.]+$/, '') || 'upload';
                var outFile = new File([blob], baseName + '.jpg', {
                  type: 'image/jpeg',
                  lastModified: Date.now()
                });
                resolve(outFile);
              } else {
                tryQuality(idx + 1);
              }
            }, 'image/jpeg', q);
          };

          tryQuality(0);
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
    if (!input.files || !input.files.length) return;
    if (input.getAttribute('data-adm-compressed') === '1') {
      input.removeAttribute('data-adm-compressed');
      return;
    }

    // Check if any selected image exceeds MAX_BYTES
    var files = Array.prototype.slice.call(input.files);
    var needsWork = files.some(function (f) {
      return /^image\/(jpeg|jpg|png|webp|bmp)$/i.test(f.type) && f.size > MAX_BYTES;
    });
    if (!needsWork || typeof DataTransfer === 'undefined') return;

    showStatus(input, 'Optimizing large image for fast upload...', true);

    var form = input.closest('form');
    var submitBtns = form ? form.querySelectorAll('button[type="submit"], input[type="submit"]') : [];
    submitBtns.forEach(function (b) { b.disabled = true; });

    var origTotal = files.reduce(function (sum, f) { return sum + f.size; }, 0);

    Promise.all(files.map(function (f) {
      if (/^image\/(jpeg|jpg|png|webp|bmp)$/i.test(f.type) && f.size > MAX_BYTES) {
        return compressImageFile(f).catch(function () { return f; });
      }
      return Promise.resolve(f);
    })).then(function (processed) {
      var dt = new DataTransfer();
      var newTotal = 0;
      processed.forEach(function (f) {
        dt.items.add(f);
        newTotal += f.size;
      });
      input.files = dt.files;
      input.setAttribute('data-adm-compressed', '1');
      showStatus(
        input,
        'Optimized for upload: ' + formatSize(origTotal) + ' -> ' + formatSize(newTotal) + ' (ready to submit)',
        false
      );
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }).finally(function () {
      submitBtns.forEach(function (b) { b.disabled = false; });
    });
  }, true);
})();
