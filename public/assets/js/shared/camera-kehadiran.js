// ==========================================
// Real-Time Camera Management for Attendance
// ==========================================
const activeStreams = {};
const currentFacingModes = {
    jadwal: 'user',
    tambah: 'user',
    edit: 'user'
};
const presensiFilenameTargets = {
    jadwal: 'presensi_filename',
    tambah: 'presensi_filename_kehadiran',
    edit: 'edit_presensi_filename'
};

async function setKehadiranMediaMode(context, mode) {
    const btnUpload = document.getElementById(`btn_mode_upload_${context}`);
    const btnCamera = document.getElementById(`btn_mode_camera_${context}`);
    const containerUpload = document.getElementById(`container_upload_${context}`);
    const containerCamera = document.getElementById(`container_camera_${context}`);

    if (mode === 'camera') {
        if (btnUpload) {
            btnUpload.style.backgroundColor = 'transparent';
            btnUpload.style.color = '#64748B';
        }
        if (btnCamera) {
            btnCamera.style.backgroundColor = '#102A45';
            btnCamera.style.color = '#FFFFFF';
        }
        if (containerUpload) containerUpload.classList.add('d-none');
        if (containerCamera) containerCamera.classList.remove('d-none');
        await startRealtimeCamera(context);
    } else {
        if (btnUpload) {
            btnUpload.style.backgroundColor = '#102A45';
            btnUpload.style.color = '#FFFFFF';
        }
        if (btnCamera) {
            btnCamera.style.backgroundColor = 'transparent';
            btnCamera.style.color = '#64748B';
        }
        if (containerUpload) containerUpload.classList.remove('d-none');
        if (containerCamera) containerCamera.classList.add('d-none');
        stopRealtimeCamera(context);
    }
}

async function startRealtimeCamera(context) {
    const errorEl = document.getElementById(`camera_error_${context}`);
    if (errorEl) {
        errorEl.classList.add('d-none');
        errorEl.innerText = '';
    }

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        if (errorEl) {
            errorEl.classList.remove('d-none');
            errorEl.innerText = 'Peramban tidak mendukung akses kamera secara langsung, atau halaman tidak dibuka melalui HTTPS/Localhost. Silakan gunakan opsi Unggah Berkas.';
        }
        return;
    }

    stopRealtimeCamera(context);

    if (!currentFacingModes[context]) {
        currentFacingModes[context] = 'user';
    }

    try {
        const constraints = {
            video: {
                facingMode: currentFacingModes[context],
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        };

        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        activeStreams[context] = stream;

        const video = document.getElementById(`camera_video_${context}`);
        if (video) {
            video.srcObject = stream;
            video.style.transform = (currentFacingModes[context] === 'user') ? 'scaleX(-1)' : 'none';
            await video.play();
        }

        const feedWrap = document.getElementById(`camera_feed_wrap_${context}`);
        const previewWrap = document.getElementById(`camera_preview_wrap_${context}`);
        const liveControls = document.getElementById(`camera_live_controls_${context}`);
        const previewControls = document.getElementById(`camera_preview_controls_${context}`);

        if (feedWrap) feedWrap.classList.remove('d-none');
        if (previewWrap) previewWrap.classList.add('d-none');
        if (liveControls) liveControls.classList.remove('d-none');
        if (previewControls) previewControls.classList.add('d-none');
    } catch (err) {
        console.error('Kamera error:', err);
        if (errorEl) {
            errorEl.classList.remove('d-none');
            if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                errorEl.innerText = 'Izin kamera ditolak. Berikan izin kamera pada bilah alamat peramban Anda, atau gunakan opsi Unggah Berkas.';
            } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                errorEl.innerText = 'Perangkat kamera tidak ditemukan pada komputer/perangkat Anda. Silakan gunakan opsi Unggah Berkas.';
            } else {
                errorEl.innerText = 'Gagal mengakses kamera: ' + (err.message || 'Terjadi kesalahan sistem') + '. Silakan gunakan opsi Unggah Berkas.';
            }
        }
    }
}

function captureRealtimeSnapshot(context, fileInputId) {
    const video = document.getElementById(`camera_video_${context}`);
    const canvas = document.getElementById(`camera_canvas_${context}`);
    const previewImg = document.getElementById(`camera_captured_img_${context}`);
    const base64Input = document.getElementById(`foto_kehadiran_base64_${context}`);

    if (!video || !canvas) return;

    const width = video.videoWidth || 640;
    const height = video.videoHeight || 480;
    canvas.width = width;
    canvas.height = height;

    const ctx = canvas.getContext('2d');
    if (currentFacingModes[context] === 'user') {
        ctx.translate(width, 0);
        ctx.scale(-1, 1);
    }
    ctx.drawImage(video, 0, 0, width, height);

    const dataUrl = canvas.toDataURL('image/jpeg', 0.92);

    if (previewImg) previewImg.src = dataUrl;
    if (base64Input) base64Input.value = dataUrl;

    canvas.toBlob((blob) => {
        if (blob) {
            const fileName = `bukti_kehadiran_${Date.now()}.jpg`;
            const file = new File([blob], fileName, { type: 'image/jpeg' });
            const fileInput = document.getElementById(fileInputId);
            if (fileInput) {
                try {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    fileInput.files = dataTransfer.files;
                } catch (e) {
                    console.warn('DataTransfer files assignment not supported:', e);
                }
            }
            const targetSpanId = presensiFilenameTargets[context];
            const filenameSpan = targetSpanId ? document.getElementById(targetSpanId) : null;
            if (filenameSpan) {
                filenameSpan.innerText = `Foto Kamera: ${fileName}`;
            }
        }
    }, 'image/jpeg', 0.92);

    stopRealtimeCamera(context);

    const feedWrap = document.getElementById(`camera_feed_wrap_${context}`);
    const previewWrap = document.getElementById(`camera_preview_wrap_${context}`);
    const liveControls = document.getElementById(`camera_live_controls_${context}`);
    const previewControls = document.getElementById(`camera_preview_controls_${context}`);

    if (feedWrap) feedWrap.classList.add('d-none');
    if (previewWrap) previewWrap.classList.remove('d-none');
    if (liveControls) liveControls.classList.add('d-none');
    if (previewControls) previewControls.classList.remove('d-none');
}

async function retakeRealtimeSnapshot(context) {
    const base64Input = document.getElementById(`foto_kehadiran_base64_${context}`);
    if (base64Input) base64Input.value = '';

    await startRealtimeCamera(context);
}

async function switchCameraFacing(context) {
    currentFacingModes[context] = (currentFacingModes[context] === 'user') ? 'environment' : 'user';
    await startRealtimeCamera(context);
}

function stopRealtimeCamera(context) {
    if (activeStreams[context]) {
        activeStreams[context].getTracks().forEach(track => {
            try { track.stop(); } catch (e) {}
        });
        delete activeStreams[context];
    }
    const video = document.getElementById(`camera_video_${context}`);
    if (video) {
        video.srcObject = null;
    }
}
