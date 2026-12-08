{{-- Reusable Modal Crop Foto Profil (Cropper.js 1.6.2) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>

<div id="photoCropModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs" style="position: fixed; inset: 0;">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-2xl w-full overflow-hidden flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold text-blue-600 uppercase tracking-wider">SESUAIKAN FOTO</span>
                <h4 id="cropModalTitle" class="text-base font-black text-slate-900">Potong (Crop) Foto Profil</h4>
            </div>
            <button type="button" id="cropCloseBtn" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-4 sm:p-6 bg-slate-900/95 flex-1 min-h-[280px] max-h-[55vh] flex items-center justify-center overflow-hidden">
            <img id="cropTargetImage" src="" alt="Crop Preview" class="max-w-full max-h-[50vh] block">
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <span class="text-[11px] font-bold text-slate-500 mr-1">Rasio:</span>
                    <button type="button" data-crop-ratio="1" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-600 text-white cursor-pointer">1:1 (Persegi)</button>
                    <button type="button" data-crop-ratio="0.75" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer">3:4 (Pas Foto)</button>
                    <button type="button" data-crop-ratio="NaN" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer">Bebas</button>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="cropRotateLeftBtn" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer" title="Putar Kiri 90°">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                    <button type="button" id="cropRotateRightBtn" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer" title="Putar Kanan 90°">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-slate-200/80">
                <button type="button" id="cropCancelBtn" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="button" id="cropUseOriginalBtn" class="px-4 py-2.5 rounded-xl border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold cursor-pointer">
                    Gunakan Asli
                </button>
                <button type="button" id="cropApplyBtn" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm cursor-pointer">
                    <i class="fa-solid fa-crop-simple mr-1"></i> Terapkan Crop
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('photoCropModal');
        const titleEl = document.getElementById('cropModalTitle');
        const targetImg = document.getElementById('cropTargetImage');
        const closeBtn = document.getElementById('cropCloseBtn');
        const cancelBtn = document.getElementById('cropCancelBtn');
        const useOriginalBtn = document.getElementById('cropUseOriginalBtn');
        const applyBtn = document.getElementById('cropApplyBtn');
        const rotateLeftBtn = document.getElementById('cropRotateLeftBtn');
        const rotateRightBtn = document.getElementById('cropRotateRightBtn');
        const ratioBtns = document.querySelectorAll('.crop-ratio-btn');

        let cropper = null;
        let activeInput = null;
        let activeCallback = null;
        let activeFile = null;
        let activeObjectUrl = null;

        function setRatioButtons(ratioVal) {
            ratioBtns.forEach(btn => {
                const r = btn.getAttribute('data-crop-ratio');
                const isActive = (String(ratioVal) === r) || (Number.isNaN(ratioVal) && r === 'NaN');
                if (isActive) {
                    btn.className = 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-600 text-white cursor-pointer';
                } else {
                    btn.className = 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer';
                }
            });
        }

        function closeModal(clearInput) {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (clearInput && activeInput) {
                activeInput.value = '';
            }
            activeInput = null;
            activeCallback = null;
            activeFile = null;
        }

        window.openPhotoCropper = function (inputEl, onPreviewReady, defaultRatio = 1, modalTitle = 'Potong (Crop) Foto Profil') {
            const file = inputEl && inputEl.files ? inputEl.files[0] : null;
            if (!file) return;

            if (typeof Cropper === 'undefined') {
                if (typeof onPreviewReady === 'function') {
                    onPreviewReady(URL.createObjectURL(file));
                }
                return;
            }

            if (titleEl && modalTitle) {
                titleEl.textContent = modalTitle;
            }

            activeInput = inputEl;
            activeCallback = onPreviewReady;
            activeFile = file;

            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
            }
            activeObjectUrl = URL.createObjectURL(file);
            targetImg.src = activeObjectUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (cropper) {
                cropper.destroy();
            }

            setRatioButtons(defaultRatio);
            cropper = new Cropper(targetImg, {
                aspectRatio: defaultRatio,
                viewMode: 1,
                autoCropArea: 0.9,
                responsive: true,
                background: false,
            });
        };

        ratioBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                if (!cropper) return;
                const raw = this.getAttribute('data-crop-ratio');
                const ratio = raw === 'NaN' ? NaN : parseFloat(raw);
                cropper.setAspectRatio(ratio);
                setRatioButtons(ratio);
            });
        });

        rotateLeftBtn?.addEventListener('click', () => cropper && cropper.rotate(-90));
        rotateRightBtn?.addEventListener('click', () => cropper && cropper.rotate(90));

        closeBtn?.addEventListener('click', () => closeModal(true));
        cancelBtn?.addEventListener('click', () => closeModal(true));

        useOriginalBtn?.addEventListener('click', () => {
            if (activeFile && typeof activeCallback === 'function') {
                activeCallback(URL.createObjectURL(activeFile));
            }
            closeModal(false);
        });

        applyBtn?.addEventListener('click', () => {
            if (!cropper || !activeInput || !activeFile) return;

            const canvas = cropper.getCroppedCanvas({
                maxWidth: 1000,
                maxHeight: 1000,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (!canvas) return;

            const mimeType = activeFile.type === 'image/png' ? 'image/png' : 'image/jpeg';
            canvas.toBlob((blob) => {
                if (!blob) return;
                const ext = mimeType === 'image/png' ? 'png' : 'jpg';
                const baseName = activeFile.name.replace(/\.[^/.]+$/, '');
                const croppedFile = new File([blob], baseName + '-cropped.' + ext, { type: mimeType, lastModified: Date.now() });

                if (typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    activeInput.files = dt.files;
                }

                if (typeof activeCallback === 'function') {
                    activeCallback(URL.createObjectURL(croppedFile));
                }
                closeModal(false);
            }, mimeType, 0.9);
        });
    })();
</script>
