window.snapmomenVideoRecorder = function (config) {
    return {
        stream: null,
        recorder: null,
        chunks: [],
        recording: false,
        remainingSeconds: config.maxSeconds || 30,
        timerInterval: null,
        recordedBlob: null,
        previewUrl: null,
        mimeType: '',
        uploading: false,
        uploadError: '',
        cameraError: '',
        showCelebration: false,

        async init() {
            await this.startCamera();
        },

        destroy() {
            this.stopStream();
            if (this.timerInterval) clearInterval(this.timerInterval);
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
        },

        async startCamera() {
            this.cameraError = '';
            if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(location.hostname)) {
                this.cameraError = 'Kamera browser memerlukan koneksi HTTPS. Anda tetap dapat merekam lewat kamera HP di bawah.';
                return;
            }
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = 'Browser tidak mendukung kamera langsung. Gunakan tombol rekam kamera bawaan di bawah.';
                return;
            }

            try {
                this.stopStream();
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
                    audio: true,
                });

                if (this.$refs.liveVideo) {
                    this.$refs.liveVideo.srcObject = this.stream;
                }
            } catch (err) {
                this.cameraError = 'Izin kamera/mikrofon tidak aktif. Anda dapat mengizinkan akses atau memakai kamera bawaan HP.';
            }
        },

        stopStream() {
            if (this.stream) {
                this.stream.getTracks().forEach((t) => t.stop());
                this.stream = null;
            }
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

        startRecording() {
            if (!this.stream || typeof MediaRecorder === 'undefined') {
                this.cameraError = 'Perekam video browser tidak tersedia. Gunakan kamera bawaan HP di bawah.';
                return;
            }

            this.chunks = [];
            this.uploadError = '';
            this.remainingSeconds = config.maxSeconds || 30;
            this.mimeType = this.pickSupportedMime();

            try {
                const options = {
                    videoBitsPerSecond: 1500000,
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
                this.recordedBlob = new Blob(this.chunks, { type });
                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = URL.createObjectURL(this.recordedBlob);
                this.stopStream();
            };

            this.recorder.start(250);
            this.recording = true;

            this.timerInterval = setInterval(() => {
                this.remainingSeconds -= 1;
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
            this.remainingSeconds = config.maxSeconds || 30;
            await this.startCamera();
        },

        handleNativeFallback(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.recordedBlob = file;
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
            this.previewUrl = URL.createObjectURL(file);
            this.stopStream();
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
        cameraError: '',
        flashActive: false,
        photosTaken: config.initialTaken || 0,
        maxPhotos: config.maxPhotos || 10,
        pendingCount: 0,
        failedItems: [],
        lastError: '',
        justSaved: false,
        savedTimer: null,

        get remaining() {
            return Math.max(0, this.maxPhotos - this.photosTaken - this.pendingCount);
        },

        async init() {
            if (this.remaining > 0) {
                await this.startCamera();
            }
        },

        destroy() {
            this.stopStream();
        },

        stopStream() {
            if (this.stream) {
                this.stream.getTracks().forEach((t) => t.stop());
                this.stream = null;
            }
            this.cameraReady = false;
        },

        async startCamera() {
            this.cameraError = '';
            if (this.remaining <= 0) {
                this.stopStream();
                return;
            }

            if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(location.hostname)) {
                this.cameraError = 'Kamera browser memerlukan koneksi HTTPS. Gunakan tombol Kamera HP di bawah untuk memotret.';
                return;
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = 'Kamera browser tidak tersedia. Gunakan kamera HP bawaan.';
                return;
            }

            try {
                this.stopStream();
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: this.facingMode,
                        width: { ideal: 1920 },
                        height: { ideal: 1440 },
                    },
                    audio: false,
                });

                if (this.$refs.cameraVideo) {
                    this.$refs.cameraVideo.srcObject = this.stream;
                }
                this.cameraReady = true;
            } catch (e) {
                this.cameraError = 'Izin kamera dibatasi. Gunakan tombol Kamera HP di bawah untuk memotret.';
            }
        },

        async switchCamera() {
            this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
            await this.startCamera();
        },

        triggerFlash() {
            this.flashActive = true;
            setTimeout(() => {
                this.flashActive = false;
            }, 170);
        },

        async capturePhoto() {
            if (this.remaining <= 0 || !this.cameraReady || !this.$refs.cameraVideo) return;

            const video = this.$refs.cameraVideo;
            if (!video.videoWidth || !video.videoHeight) return;

            this.triggerFlash();

            const blob = await this.compressToJpeg(video, video.videoWidth, video.videoHeight);
            if (blob) {
                this.enqueueUpload(blob);
            }
        },

        async handleNativePhoto(event) {
            const file = event.target.files?.[0];
            event.target.value = '';
            if (!file || this.remaining <= 0) return;

            this.triggerFlash();

            const imgUrl = URL.createObjectURL(file);
            try {
                const img = await new Promise((resolve, reject) => {
                    const image = new Image();
                    image.onload = () => resolve(image);
                    image.onerror = reject;
                    image.src = imgUrl;
                });

                const blob = await this.compressToJpeg(img, img.naturalWidth, img.naturalHeight);
                if (blob) {
                    this.enqueueUpload(blob);
                }
            } finally {
                URL.revokeObjectURL(imgUrl);
            }
        },

        compressToJpeg(source, srcWidth, srcHeight) {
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
                ctx.drawImage(source, 0, 0, width, height);

                canvas.toBlob((blob) => resolve(blob), 'image/jpeg', 0.85);
            });
        },

        async enqueueUpload(blob) {
            this.pendingCount += 1;
            this.lastError = '';

            const result = await this.uploadWithRetry(blob);

            this.pendingCount = Math.max(0, this.pendingCount - 1);

            if (result.ok) {
                this.photosTaken = result.data.photos_taken;
                this.justSaved = true;
                if (this.savedTimer) clearTimeout(this.savedTimer);
                this.savedTimer = setTimeout(() => {
                    this.justSaved = false;
                }, 1500);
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
