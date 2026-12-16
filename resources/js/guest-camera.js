function isSecureCameraContext() {
    return window.isSecureContext || ['localhost', '127.0.0.1'].includes(location.hostname);
}

function isPermissionError(err) {
    return ['NotAllowedError', 'PermissionDeniedError', 'SecurityError'].includes(err?.name);
}

function describeCameraError(err, withAudio = false) {
    if (err?.code === 'INSECURE' || err?.code === 'UNSUPPORTED') {
        return { denied: false, message: err.message };
    }

    if (isPermissionError(err)) {
        return {
            denied: true,
            message: withAudio
                ? 'Izin kamera & mikrofon belum diberikan. Ketuk tombol di bawah untuk mengizinkan akses.'
                : 'Izin kamera belum diberikan. Ketuk tombol di bawah untuk mengizinkan akses kamera.',
        };
    }

    if (['NotReadableError', 'TrackStartError'].includes(err?.name)) {
        return {
            denied: false,
            message: 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi kamera lain lalu coba lagi.',
        };
    }

    if (['NotFoundError', 'DevicesNotFoundError'].includes(err?.name)) {
        return {
            denied: false,
            message: 'Perangkat kamera tidak terdeteksi. Pastikan kamera aktif lalu ketuk Izinkan Kamera.',
        };
    }

    return {
        denied: true,
        message: 'Akses kamera belum aktif. Ketuk tombol Izinkan Kamera untuk mencoba lagi.',
    };
}

async function openCameraStream({
    facingMode = 'user',
    exactFacing = false,
    withAudio = false,
    idealWidth = 1280,
    idealHeight = 720,
}) {
    if (!isSecureCameraContext()) {
        const err = new Error('Kamera browser memerlukan koneksi HTTPS (atau localhost).');
        err.code = 'INSECURE';
        throw err;
    }

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        const err = new Error('Browser ini belum mendukung akses kamera langsung. Gunakan Chrome atau Safari.');
        err.code = 'UNSUPPORTED';
        throw err;
    }

    const candidates = [];
    if (exactFacing) {
        candidates.push({
            video: { facingMode: { exact: facingMode }, width: { ideal: idealWidth }, height: { ideal: idealHeight } },
            audio: withAudio,
        });
    }
    candidates.push({
        video: { facingMode: { ideal: facingMode }, width: { ideal: idealWidth }, height: { ideal: idealHeight } },
        audio: withAudio,
    });
    candidates.push({ video: true, audio: withAudio });

    let lastError = null;
    for (const constraints of candidates) {
        try {
            const stream = await navigator.mediaDevices.getUserMedia(constraints);
            return { stream, hasAudio: stream.getAudioTracks().length > 0 };
        } catch (err) {
            lastError = err;
            if (isPermissionError(err) || ['NotReadableError', 'TrackStartError'].includes(err?.name)) {
                throw err;
            }
        }
    }

    // Fallback tanpa audio jika perangkat tidak memiliki mikrofon (mis. PC dengan webcam saja)
    if (withAudio && lastError && !isPermissionError(lastError)) {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: facingMode }, width: { ideal: idealWidth }, height: { ideal: idealHeight } },
            audio: false,
        });
        return { stream, hasAudio: false };
    }

    throw lastError || new Error('Gagal membuka kamera.');
}

function attachStreamToVideo(videoEl, stream) {
    if (!videoEl) return;
    videoEl.srcObject = stream;
    const playPromise = videoEl.play();
    if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(() => {});
    }
}

function watchCameraPermission(onRetryReady) {
    let permStatus = null;

    const handlePermChange = () => {
        if (permStatus && permStatus.state === 'granted') {
            onRetryReady();
        }
    };

    const handleVisibility = () => {
        if (document.visibilityState === 'visible') {
            onRetryReady();
        }
    };

    if (navigator.permissions && navigator.permissions.query) {
        navigator.permissions
            .query({ name: 'camera' })
            .then((status) => {
                permStatus = status;
                status.addEventListener('change', handlePermChange);
            })
            .catch(() => {});
    }

    document.addEventListener('visibilitychange', handleVisibility);

    return () => {
        if (permStatus) {
            permStatus.removeEventListener('change', handlePermChange);
        }
        document.removeEventListener('visibilitychange', handleVisibility);
    };
}

window.snapmomenVideoRecorder = function (config) {
    const maxSec = config.maxSeconds || 30;

    return {
        stream: null,
        facingMode: 'user',
        cameraReady: false,
        requestingCamera: false,
        switchingCamera: false,
        permissionDenied: false,
        deniedPulse: false,
        hasAudio: true,
        cameraError: '',
        recorder: null,
        chunks: [],
        recording: false,
        maxSeconds: maxSec,
        remainingSeconds: maxSec,
        elapsedSeconds: 0,
        recordedDuration: 0,
        timerInterval: null,
        recordedBlob: null,
        previewUrl: null,
        mimeType: '',
        uploading: false,
        uploadError: '',
        showCelebration: false,
        cleanupWatcher: null,
        pageHideHandler: null,

        get progressPercent() {
            return Math.min(100, Math.round((this.elapsedSeconds / Math.max(1, this.maxSeconds)) * 100));
        },

        formatClock(seconds) {
            const safe = Math.max(0, Number(seconds) || 0);
            const mins = String(Math.floor(safe / 60)).padStart(2, '0');
            const secs = String(safe % 60).padStart(2, '0');
            return `${mins}:${secs}`;
        },

        async init() {
            this.pageHideHandler = () => this.stopStream();
            window.addEventListener('pagehide', this.pageHideHandler);

            this.cleanupWatcher = watchCameraPermission(() => {
                if (!this.cameraReady && !this.requestingCamera && !this.recording && !this.previewUrl) {
                    this.requestCamera(false);
                }
            });

            await this.requestCamera(false);
        },

        destroy() {
            if (this.recording) {
                this.stopRecording();
            }
            this.stopStream();
            if (this.cleanupWatcher) {
                this.cleanupWatcher();
                this.cleanupWatcher = null;
            }
            if (this.pageHideHandler) {
                window.removeEventListener('pagehide', this.pageHideHandler);
                this.pageHideHandler = null;
            }
            if (this.timerInterval) clearInterval(this.timerInterval);
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
        },

        releaseTracks() {
            if (this.stream) {
                this.stream.getTracks().forEach((t) => t.stop());
                this.stream = null;
            }
        },

        stopStream() {
            this.releaseTracks();
            this.cameraReady = false;
        },

        async requestCamera(isFlip = false) {
            if (this.requestingCamera || this.recording) return;

            this.requestingCamera = true;
            if (isFlip && this.cameraReady) {
                this.switchingCamera = true;
            }
            this.cameraError = '';

            try {
                this.releaseTracks();
                const { stream, hasAudio } = await openCameraStream({
                    facingMode: this.facingMode,
                    exactFacing: isFlip,
                    withAudio: true,
                    idealWidth: 1280,
                    idealHeight: 720,
                });

                this.stream = stream;
                this.hasAudio = hasAudio;
                this.cameraReady = true;
                this.permissionDenied = false;

                attachStreamToVideo(this.$refs.liveVideo, stream);
                this.$nextTick(() => attachStreamToVideo(this.$refs.liveVideo, stream));
            } catch (err) {
                this.cameraReady = false;
                const info = describeCameraError(err, true);
                this.permissionDenied = info.denied;
                this.cameraError = info.message;
                this.deniedPulse = true;
                setTimeout(() => {
                    this.deniedPulse = false;
                }, 420);
            } finally {
                this.requestingCamera = false;
                this.switchingCamera = false;
            }
        },

        async switchCamera() {
            if (this.recording || this.requestingCamera || this.previewUrl) return;
            this.facingMode = this.facingMode === 'user' ? 'environment' : 'user';
            await this.requestCamera(true);
        },

        pickSupportedMime() {
            if (typeof MediaRecorder === 'undefined') return '';
            const candidates = [
                'video/mp4;codecs=h264,aac',
                'video/mp4',
                'video/webm;codecs=vp8,opus',
                'video/webm',
            ];
            return candidates.find((type) => MediaRecorder.isTypeSupported(type)) || '';
        },

        async startRecording() {
            if (!this.stream || !this.cameraReady) {
                await this.requestCamera(false);
                return;
            }

            if (typeof MediaRecorder === 'undefined') {
                this.cameraError = 'Browser ini belum mendukung perekaman video langsung. Gunakan Chrome atau Safari terbaru.';
                this.stopStream();
                return;
            }

            this.chunks = [];
            this.uploadError = '';
            this.elapsedSeconds = 0;
            this.remainingSeconds = this.maxSeconds;
            this.mimeType = this.pickSupportedMime();

            try {
                const options = {
                    videoBitsPerSecond: 1600000,
                    audioBitsPerSecond: 96000,
                };
                if (this.mimeType) {
                    options.mimeType = this.mimeType;
                }
                this.recorder = new MediaRecorder(this.stream, options);
            } catch (e) {
                try {
                    this.recorder = this.mimeType
                        ? new MediaRecorder(this.stream, { mimeType: this.mimeType })
                        : new MediaRecorder(this.stream);
                } catch (err) {
                    this.recorder = new MediaRecorder(this.stream);
                }
            }

            this.recorder.ondataavailable = (event) => {
                if (event.data && event.data.size > 0) {
                    this.chunks.push(event.data);
                }
            };

            this.recorder.onstop = () => {
                const type = this.mimeType || (this.chunks[0]?.type || 'video/webm');
                this.recordedDuration = Math.max(1, this.elapsedSeconds);
                this.recordedBlob = new Blob(this.chunks, { type });
                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = URL.createObjectURL(this.recordedBlob);
                this.stopStream();
                this.$nextTick(() => {
                    if (this.$refs.previewVideo) {
                        this.$refs.previewVideo.load();
                    }
                });
            };

            this.recorder.start(250);
            this.recording = true;

            this.timerInterval = setInterval(() => {
                this.elapsedSeconds += 1;
                this.remainingSeconds = Math.max(0, this.maxSeconds - this.elapsedSeconds);
                if (this.remainingSeconds <= 0) {
                    this.stopRecording();
                }
            }, 1000);
        },

        stopRecording() {
            if (this.timerInterval) {
                clearInterval(this.timerInterval);
                this.timerInterval = null;
            }
            this.recording = false;
            if (this.recorder && this.recorder.state !== 'inactive') {
                if (this.recorder.state === 'recording' && typeof this.recorder.requestData === 'function') {
                    try {
                        this.recorder.requestData();
                    } catch (e) {}
                }
                this.recorder.stop();
            }
        },

        async retake() {
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            this.recordedBlob = null;
            this.uploadError = '';
            this.elapsedSeconds = 0;
            this.recordedDuration = 0;
            this.remainingSeconds = this.maxSeconds;
            await this.requestCamera(false);
        },

        async uploadVideo() {
            if (!this.recordedBlob || this.uploading) return;

            this.uploading = true;
            this.uploadError = '';

            const ext = (this.recordedBlob.type || '').includes('mp4') ? 'mp4' : 'webm';
            const formData = new FormData();
            formData.append('video', this.recordedBlob, `greeting.${ext}`);
            formData.append('device_token', config.deviceToken);

            const maxAttempts = 3;
            for (let attempt = 1; attempt <= maxAttempts; attempt++) {
                try {
                    const response = await fetch(config.uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': config.csrfToken,
                            'X-Device-Token': config.deviceToken,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        if (response.status >= 400 && response.status < 500) {
                            this.uploadError = data.message || 'Gagal mengirim video.';
                            this.uploading = false;
                            return;
                        }
                        throw new Error(data.message || 'Server error');
                    }

                    this.uploading = false;
                    this.showCelebration = true;
                    setTimeout(() => {
                        this.showCelebration = false;
                        this.$wire.onVideoUploaded();
                    }, 900);
                    return;
                } catch (e) {
                    if (attempt === maxAttempts) {
                        this.uploadError = 'Koneksi kurang stabil. Ketuk "Kirim & Lanjut" untuk mencoba lagi.';
                        this.uploading = false;
                    } else {
                        await new Promise((r) => setTimeout(r, attempt * 1000));
                    }
                }
            }
        },
    };
};

window.snapmomenPhotoCamera = function (config) {
    return {
        stream: null,
        facingMode: 'environment',
        cameraReady: false,
        requestingCamera: false,
        switchingCamera: false,
        permissionDenied: false,
        deniedPulse: false,
        cameraError: '',
        flashActive: false,
        capturing: false,
        photosTaken: config.initialTaken || 0,
        maxPhotos: config.maxPhotos || 10,
        latestThumbUrl: config.initialThumbUrl || '',
        pendingCount: 0,
        failedItems: [],
        lastError: '',
        justSaved: false,
        lastSavedNumber: config.initialTaken || 0,
        savedTimer: null,
        cleanupWatcher: null,
        pageHideHandler: null,

        get remaining() {
            return Math.max(0, this.maxPhotos - this.photosTaken - this.pendingCount);
        },

        get usedCount() {
            return Math.min(this.maxPhotos, this.photosTaken + this.pendingCount);
        },

        get nextFrameNumber() {
            return Math.min(this.maxPhotos, this.usedCount + 1);
        },

        get quotaPercent() {
            return Math.min(100, Math.round((this.usedCount / Math.max(1, this.maxPhotos)) * 100));
        },

        async init() {
            this.pageHideHandler = () => this.stopStream();
            window.addEventListener('pagehide', this.pageHideHandler);

            this.cleanupWatcher = watchCameraPermission(() => {
                if (this.remaining > 0 && !this.cameraReady && !this.requestingCamera) {
                    this.requestCamera(false);
                }
            });

            if (this.remaining > 0) {
                await this.requestCamera(false);
            }
        },

        destroy() {
            this.stopStream();
            if (this.cleanupWatcher) {
                this.cleanupWatcher();
                this.cleanupWatcher = null;
            }
            if (this.pageHideHandler) {
                window.removeEventListener('pagehide', this.pageHideHandler);
                this.pageHideHandler = null;
            }
            if (this.savedTimer) clearTimeout(this.savedTimer);
        },

        releaseTracks() {
            if (this.stream) {
                this.stream.getTracks().forEach((t) => t.stop());
                this.stream = null;
            }
        },

        stopStream() {
            this.releaseTracks();
            this.cameraReady = false;
        },

        async requestCamera(isFlip = false) {
            if (this.requestingCamera) return;

            if (this.remaining <= 0) {
                this.stopStream();
                return;
            }

            this.requestingCamera = true;
            if (isFlip && this.cameraReady) {
                this.switchingCamera = true;
            }
            this.cameraError = '';

            try {
                this.releaseTracks();
                const { stream } = await openCameraStream({
                    facingMode: this.facingMode,
                    exactFacing: isFlip,
                    withAudio: false,
                    idealWidth: 1920,
                    idealHeight: 1440,
                });

                this.stream = stream;
                this.cameraReady = true;
                this.permissionDenied = false;

                attachStreamToVideo(this.$refs.cameraVideo, stream);
                this.$nextTick(() => attachStreamToVideo(this.$refs.cameraVideo, stream));
            } catch (err) {
                this.cameraReady = false;
                const info = describeCameraError(err, false);
                this.permissionDenied = info.denied;
                this.cameraError = info.message;
                this.deniedPulse = true;
                setTimeout(() => {
                    this.deniedPulse = false;
                }, 420);
            } finally {
                this.requestingCamera = false;
                this.switchingCamera = false;
            }
        },

        async switchCamera() {
            if (this.remaining <= 0 || this.requestingCamera) return;
            this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
            await this.requestCamera(true);
        },

        triggerFlash() {
            this.flashActive = true;
            setTimeout(() => {
                this.flashActive = false;
            }, 170);
        },

        async capturePhoto() {
            if (this.remaining <= 0 || !this.cameraReady || this.capturing || !this.$refs.cameraVideo) return;

            const video = this.$refs.cameraVideo;
            if (!video.videoWidth || !video.videoHeight) return;

            this.capturing = true;
            this.triggerFlash();

            try {
                const mirror = this.facingMode === 'user';
                const blob = await this.compressToJpeg(video, video.videoWidth, video.videoHeight, mirror);
                if (blob) {
                    this.enqueueUpload(blob);
                }
            } finally {
                this.capturing = false;
            }
        },

        compressToJpeg(source, srcWidth, srcHeight, mirror = false) {
            return new Promise((resolve) => {
                const maxDim = 1920;
                let width = srcWidth;
                let height = srcHeight;

                if (width >= height && width > maxDim) {
                    height = Math.round((height / width) * maxDim);
                    width = maxDim;
                } else if (height > width && height > maxDim) {
                    width = Math.round((width / height) * maxDim);
                    height = maxDim;
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');

                if (mirror) {
                    ctx.translate(width, 0);
                    ctx.scale(-1, 1);
                }
                ctx.drawImage(source, 0, 0, width, height);

                canvas.toBlob((blob) => resolve(blob), 'image/jpeg', 0.86);
            });
        },

        async enqueueUpload(blob) {
            this.pendingCount += 1;
            this.lastError = '';

            const result = await this.uploadWithRetry(blob);

            this.pendingCount = Math.max(0, this.pendingCount - 1);

            if (result.ok) {
                this.photosTaken = result.data.photos_taken;
                this.lastSavedNumber = result.data.photos_taken;
                if (result.data.media?.thumbnail_url) {
                    this.latestThumbUrl = result.data.media.thumbnail_url;
                }
                this.justSaved = true;
                if (this.savedTimer) clearTimeout(this.savedTimer);
                this.savedTimer = setTimeout(() => {
                    this.justSaved = false;
                }, 1600);
                this.$wire.refreshMediaState();

                if (this.remaining <= 0) {
                    this.stopStream();
                }
                return;
            }

            if (result.quotaFull) {
                this.photosTaken = this.maxPhotos;
                this.stopStream();
                this.$wire.refreshMediaState();
                return;
            }

            this.failedItems.push({ id: Date.now() + Math.random(), blob });
            this.lastError = result.message || 'Gagal mengunggah foto. Ketuk coba ulang.';
        },

        async retryFailed() {
            const items = [...this.failedItems];
            this.failedItems = [];
            for (const item of items) {
                if (this.remaining <= 0) break;
                await this.enqueueUpload(item.blob);
            }
        },

        async uploadWithRetry(blob) {
            const formData = new FormData();
            formData.append('photo', blob, `snap-${Date.now()}.jpg`);
            formData.append('device_token', config.deviceToken);

            const maxAttempts = 3;
            for (let attempt = 1; attempt <= maxAttempts; attempt++) {
                try {
                    const response = await fetch(config.uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': config.csrfToken,
                            'X-Device-Token': config.deviceToken,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const data = await response.json().catch(() => ({}));

                    if (response.ok) {
                        return { ok: true, data };
                    }

                    if (response.status === 422) {
                        return { ok: false, quotaFull: true, message: data.message };
                    }

                    if (response.status >= 400 && response.status < 500) {
                        return { ok: false, message: data.message || 'Gagal mengunggah foto.' };
                    }

                    throw new Error(data.message || 'Server error');
                } catch (e) {
                    if (attempt === maxAttempts) {
                        return { ok: false, message: 'Koneksi tidak stabil. Foto belum terkirim.' };
                    }
                    await new Promise((r) => setTimeout(r, attempt * 1000));
                }
            }

            return { ok: false, message: 'Gagal mengunggah.' };
        },
    };
};
