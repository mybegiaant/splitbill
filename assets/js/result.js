(function () {
    'use strict';

    var copyBtn = document.getElementById('copyBtn');
    var codeBtn = document.getElementById('copyCodeBtn');
    var shareText = document.getElementById('shareText');
    var toast = document.getElementById('copyToast');
    var toastTimer = null;

    if (!copyBtn && !codeBtn) {
        return;
    }

    function showToast(message) {
        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.add('is-visible');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }

        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2400);
    }

    function fallbackCopy(value) {
        var helper = document.createElement('textarea');
        helper.value = value;
        helper.setAttribute('readonly', '');
        helper.style.position = 'fixed';
        helper.style.opacity = '0';
        helper.style.pointerEvents = 'none';
        document.body.appendChild(helper);
        helper.select();
        helper.setSelectionRange(0, helper.value.length);

        var ok = false;
        try {
            ok = document.execCommand('copy');
        } catch (error) {
            ok = false;
        }

        document.body.removeChild(helper);
        return ok;
    }

    function copyValue(value) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(value).catch(function () {
                return fallbackCopy(value) ? Promise.resolve() : Promise.reject();
            });
        }

        return fallbackCopy(value) ? Promise.resolve() : Promise.reject();
    }

    function flashButton(button, label) {
        if (!button) {
            return;
        }

        var original = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i> ' + label;

        setTimeout(function () {
            button.disabled = false;
            button.innerHTML = original;
        }, 1800);
    }

    if (copyBtn && shareText) {
        copyBtn.addEventListener('click', function () {
            var text = shareText.value || shareText.textContent || '';

            if (text.trim() === '') {
                showToast('Belum ada hasil untuk disalin.');
                return;
            }

            copyValue(text).then(function () {
                flashButton(copyBtn, 'Tersalin!');
                showToast('Hasil pembagian berhasil disalin. Siap ditempel ke WhatsApp.');
            }).catch(function () {
                shareText.classList.remove('d-none');
                shareText.focus();
                shareText.select();
                showToast('Salin manual: teks hasil sudah dipilih.');
            });
        });
    }

    if (codeBtn) {
        codeBtn.addEventListener('click', function () {
            var code = codeBtn.getAttribute('data-code') || '';

            if (code === '') {
                return;
            }

            copyValue(code).then(function () {
                showToast('Kode sesi ' + code + ' disalin.');
            }).catch(function () {
                showToast('Kode sesi: ' + code);
            });
        });
    }
})();
