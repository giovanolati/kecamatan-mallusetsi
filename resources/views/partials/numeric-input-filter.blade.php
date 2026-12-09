{{-- Global Restriction: Semua Input NIK dan Nomor Telepon/WhatsApp Hanya Bisa Angka --}}
<script>
    (function() {
        function checkNumericField(input) {
            if (!input || input.tagName !== 'INPUT') return false;
            if (input.type === 'search' || input.type === 'hidden' || input.type === 'file' || input.type === 'checkbox' || input.type === 'radio') return false;
            
            const rawName = input.name || '';
            const rawId = input.id || '';
            const name = rawName.toLowerCase();
            const id = rawId.toLowerCase();
            const placeholder = (input.placeholder || '').toLowerCase();

            // Jangan batasi kode pelacakan surat (contoh: MLS-202611-001), pencarian, login identity, atau nama pemohon (termasuk applicant_name_nikah)
            if (name === 'code' || id === 'code' || name === 'q' || id === 'q' || name === 'identity' || id === 'identity' || name === 'applicant_name' || id.includes('applicant_name') || input.dataset.allowText === 'true') return false;

            const nikBoundaryRegex = /(?:^|[^a-zA-Z])nik(?:$|[^a-zA-Z])|(?:^|[a-z])Nik(?:$|[^a-z])/;
            const isNik = nikBoundaryRegex.test(rawName) || nikBoundaryRegex.test(rawId) || placeholder.includes('16 digit nik') || placeholder.includes('nik sesuai ktp') || placeholder.includes('digit nik');
            const isPhone = name.includes('phone') || name.includes('telepon') || name.includes('telp') || name.includes('no_wa') || name.includes('whatsapp') || id.includes('phone') || id.includes('telepon') || id.includes('no_wa') || placeholder.includes('08');

            return isNik ? 'nik' : (isPhone ? 'phone' : false);
        }

        // Cegah pengetikan karakter selain angka (0-9)
        document.addEventListener('keydown', function(e) {
            const fieldType = checkNumericField(e.target);
            if (!fieldType) return;

            // Tombol navigasi dan kontrol yang diizinkan (Backspace, Delete, Tab, Panah, dll.)
            const allowedControlKeys = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                'Home', 'End'
            ];
            if (allowedControlKeys.includes(e.key) || e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }

            // Batalkan jika tombol bukan digit 0-9
            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
                return;
            }

            // Batasi NIK maksimal 16 digit saat mengetik jika tidak ada teks yang terseleksi
            if (fieldType === 'nik' && e.target.value) {
                const selStart = e.target.selectionStart;
                const selEnd = e.target.selectionEnd;
                const hasSelection = (selEnd - selStart) > 0;
                if (!hasSelection && e.target.value.length >= 16) {
                    e.preventDefault();
                }
            }
        }, true);

        // Filter operasi paste (salin-tempel) agar hanya angka yang masuk
        document.addEventListener('paste', function(e) {
            const fieldType = checkNumericField(e.target);
            if (!fieldType) return;

            e.preventDefault();
            const clipboardData = e.clipboardData || window.clipboardData;
            if (!clipboardData) return;
            const pastedText = clipboardData.getData('text') || '';
            let clean = pastedText.replace(/[^0-9]/g, '');

            const currentVal = e.target.value || '';
            const selStart = e.target.selectionStart !== null ? e.target.selectionStart : currentVal.length;
            const selEnd = e.target.selectionEnd !== null ? e.target.selectionEnd : currentVal.length;
            const before = currentVal.slice(0, selStart);
            const after = currentVal.slice(selEnd);
            
            let combined = before + clean + after;
            if (fieldType === 'nik' && combined.length > 16) {
                combined = combined.slice(0, 16);
            }

            e.target.value = combined;
            const newPos = Math.min(before.length + clean.length, combined.length);
            if (typeof e.target.setSelectionRange === 'function') {
                e.target.setSelectionRange(newPos, newPos);
            }
            e.target.dispatchEvent(new Event('input', { bubbles: true }));
        }, true);

        // Input sanitization backup (menangkap keyboard virtual mobile, voice input, autofill browser)
        document.addEventListener('input', function(e) {
            const fieldType = checkNumericField(e.target);
            if (!fieldType) return;

            let val = e.target.value;
            let clean = val.replace(/[^0-9]/g, '');
            if (fieldType === 'nik' && clean.length > 16) {
                clean = clean.slice(0, 16);
            }
            if (val !== clean) {
                const pos = e.target.selectionStart;
                e.target.value = clean;
                if (pos !== null && typeof e.target.setSelectionRange === 'function') {
                    const newPos = Math.min(pos, clean.length);
                    e.target.setSelectionRange(newPos, newPos);
                }
            }
        }, true);
    })();
</script>
