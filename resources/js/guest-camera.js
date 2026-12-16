const CAMERA_EFFECTS = [
    {
        id: 'normal',
        name: 'Normal',
        hint: 'Warna asli kamera',
        icon: '○',
        orbBg: 'linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%)',
        orbText: '#334155',
        videoFilter: 'none',
        overlayCss: '',
        recipe: null,
    },
    {
        id: 'cerah-wajah',
        name: 'Cerah Wajah',
        hint: 'Pencerah wajah alami & halus',
        icon: '✨',
        orbBg: 'linear-gradient(135deg, #fffbeb 0%, #fde68a 52%, #fbcfe8 100%)',
        orbText: '#78350f',
        videoFilter: 'brightness(1.11) contrast(0.97) saturate(1.06)',
        overlayCss: 'background: radial-gradient(circle at 50% 42%, rgba(255,250,245,0.22) 0%, rgba(255,228,230,0.08) 72%, transparent 100%); mix-blend-mode: screen;',
        recipe: { gamma: 0.85, contrast: 0.98, saturation: 1.06, rGain: 1.02, gGain: 1.01, bGain: 1.01, lipBoost: 0.25, lipTone: 'rose', softGlow: 0.28 },
    },
    {
        id: 'rona-bibir',
        name: 'Rona Bibir',
        hint: 'Bibir merah muda segar & wajah cerah',
        icon: '💋',
        orbBg: 'linear-gradient(135deg, #ffe4e6 0%, #fb7185 52%, #e11d48 100%)',
        orbText: '#ffffff',
        videoFilter: 'url(#snap-fx-rosy-lips) brightness(1.08) contrast(1.02) saturate(1.12)',
        overlayCss: 'background: radial-gradient(circle at 50% 50%, rgba(255,241,242,0.16) 0%, rgba(244,63,94,0.10) 100%); mix-blend-mode: soft-light;',
        recipe: { gamma: 0.88, contrast: 1.03, saturation: 1.08, rGain: 1.03, gGain: 0.99, bGain: 1.01, lipBoost: 1.15, lipTone: 'rose', softGlow: 0.22 },
    },
    {
        id: 'peach-lip',
        name: 'Peach Lip',
        hint: 'Rona bibir & pipi peach hangat',
        icon: '🍑',
        orbBg: 'linear-gradient(135deg, #ffedd5 0%, #fdba74 48%, #fb7185 100%)',
        orbText: '#7c2d12',
        videoFilter: 'url(#snap-fx-peach-lip) brightness(1.09) contrast(1.01) saturate(1.14)',
        overlayCss: 'background: linear-gradient(180deg, rgba(255,237,213,0.18) 0%, rgba(253,164,175,0.15) 100%); mix-blend-mode: soft-light;',
        recipe: { gamma: 0.87, contrast: 1.01, saturation: 1.10, rGain: 1.05, gGain: 1.01, bGain: 0.96, lipBoost: 1.08, lipTone: 'peach', softGlow: 0.26 },
    },
    {
        id: 'korean-glow',
        name: 'Korean Glow',
        hint: 'Kulit porselen cerah + bibir berry',
        icon: '🌸',
        orbBg: 'linear-gradient(135deg, #fdf4ff 0%, #f5d0fe 48%, #f472b6 100%)',
        orbText: '#701a75',
        videoFilter: 'url(#snap-fx-korean-glow) brightness(1.12) contrast(0.98) saturate(1.08)',
        overlayCss: 'background: radial-gradient(circle at 50% 40%, rgba(253,244,255,0.24) 0%, rgba(244,114,182,0.10) 100%); mix-blend-mode: screen;',
        recipe: { gamma: 0.83, contrast: 0.99, saturation: 1.05, rGain: 1.02, gGain: 1.01, bGain: 1.05, lipBoost: 1.0, lipTone: 'berry', softGlow: 0.32 },
    },
    {
        id: 'merona',
        name: 'Merona',
        hint: 'Pipi & bibir merona lembut ala TikTok',
        icon: '🌷',
        orbBg: 'linear-gradient(135deg, #fce7f3 0%, #f472b6 52%, #db2777 100%)',
        orbText: '#ffffff',
        videoFilter: 'url(#snap-fx-rosy-lips) brightness(1.09) contrast(1.0) saturate(1.16)',
        overlayCss: 'background: radial-gradient(circle at 50% 52%, rgba(251,113,133,0.18) 0%, rgba(255,228,230,0.10) 75%, transparent 100%); mix-blend-mode: soft-light;',
        recipe: { gamma: 0.87, contrast: 1.0, saturation: 1.12, rGain: 1.04, gGain: 0.98, bGain: 1.02, lipBoost: 1.28, lipTone: 'rose', softGlow: 0.28 },
    },
    {
        id: 'golden-hour',
        name: 'Golden Hour',
        hint: 'Cahaya senja hangat keemasan',
        icon: '☀️',
        orbBg: 'linear-gradient(135deg, #fef3c7 0%, #f59e0b 55%, #ea580c 100%)',
        orbText: '#ffffff',
        videoFilter: 'brightness(1.06) contrast(1.05) saturate(1.18) sepia(0.18)',
        overlayCss: 'background: linear-gradient(135deg, rgba(251,191,36,0.24) 0%, rgba(249,115,22,0.10) 55%, rgba(120,53,15,0.14) 100%); mix-blend-mode: soft-light;',
        recipe: { gamma: 0.91, contrast: 1.06, saturation: 1.16, rGain: 1.08, gGain: 1.02, bGain: 0.90, lipBoost: 0.35, lipTone: 'peach', softGlow: 0.20, warmFlare: true },
    },
    {
        id: 'disposable-98',
        name: 'Disposable',
        hint: 'Tone kamera film analog klasik',
        icon: '🎞️',
        orbBg: 'linear-gradient(135deg, #d9f99d 0%, #34d399 48%, #0f766e 100%)',
        orbText: '#ffffff',
        videoFilter: 'contrast(1.10) brightness(1.04) saturate(0.92) sepia(0.16) hue-rotate(-6deg)',
        overlayCss: 'background: radial-gradient(circle, rgba(254,243,199,0.06) 48%, rgba(15,23,42,0.38) 100%);',
        recipe: { gamma: 0.95, contrast: 1.12, saturation: 0.92, rGain: 1.03, gGain: 1.04, bGain: 0.92, fadeBlack: 20, vignette: 0.32 },
    },
    {
        id: 'dreamy-soft',
        name: 'Dreamy',
        hint: 'Glow lembut romantis berkilau',
        icon: '☁️',
        orbBg: 'linear-gradient(135deg, #e0e7ff 0%, #c4b5fd 50%, #fbcfe8 100%)',
        orbText: '#4c1d95',
        videoFilter: 'brightness(1.10) contrast(0.94) saturate(1.05)',
        overlayCss: 'background: radial-gradient(circle, rgba(255,255,255,0.26) 0%, rgba(243,232,255,0.16) 100%); mix-blend-mode: screen;',
        recipe: { gamma: 0.86, contrast: 0.94, saturation: 1.04, rGain: 1.02, gGain: 1.0, bGain: 1.04, lipBoost: 0.35, lipTone: 'rose', softGlow: 0.42 },
    },
    {
        id: 'vivid-pop',
        name: 'Vivid Pop',
        hint: 'Warna tajam, cerah, dan segar',
        icon: '🌈',
        orbBg: 'linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #f43f5e 100%)',
        orbText: '#ffffff',
        videoFilter: 'brightness(1.05) contrast(1.12) saturate(1.28)',
        overlayCss: '',
        recipe: { gamma: 0.94, contrast: 1.14, saturation: 1.28, rGain: 1.01, gGain: 1.01, bGain: 1.01 },
    },
    {
        id: 'classic-bw',
        name: 'Hitam Putih',
        hint: 'Monokrom klasik elegan',
        icon: '🖤',
        orbBg: 'linear-gradient(135deg, #f8fafc 0%, #64748b 48%, #0f172a 100%)',
        orbText: '#ffffff',
        videoFilter: 'grayscale(1) contrast(1.18) brightness(1.04)',
        overlayCss: 'background: radial-gradient(circle, transparent 55%, rgba(0,0,0,0.34) 100%);',
        recipe: { gamma: 0.94, contrast: 1.18, grayscale: true, vignette: 0.28 },
    },
];

function applyCanvasEffect(canvas, ctx, recipe) {
    if (!recipe) return;

    const width = canvas.width;
    const height = canvas.height;
    const imgData = ctx.getImageData(0, 0, width, height);
    const data = imgData.data;

    const gamma = recipe.gamma || 1;
    const contrast = recipe.contrast || 1;
    const saturation = recipe.saturation ?? 1;
    const rGain = recipe.rGain || 1;
    const gGain = recipe.gGain || 1;
    const bGain = recipe.bGain || 1;
    const fadeBlack = recipe.fadeBlack || 0;
    const lipBoost = recipe.lipBoost || 0;
    const lipTone = recipe.lipTone || 'rose';
    const isGray = Boolean(recipe.grayscale);

    // Precompute 256-level gamma + contrast + faded-black curve
    const curve = new Float32Array(256);
    for (let v = 0; v < 256; v++) {
        let norm = Math.pow(v / 255, gamma);
        norm = (norm - 0.5) * contrast + 0.5;
        let out = norm * 255;
        if (fadeBlack > 0) {
            out = fadeBlack + (out * (255 - fadeBlack)) / 255;
        }
        curve[v] = out < 0 ? 0 : out > 255 ? 255 : out;
    }

    for (let i = 0; i < data.length; i += 4) {
        let r = curve[data[i]] * rGain;
        let g = curve[data[i + 1]] * gGain;
        let b = curve[data[i + 2]] * bGain;

        if (isGray) {
            const lum = 0.299 * r + 0.587 * g + 0.114 * b;
            data[i] = data[i + 1] = data[i + 2] = lum;
            continue;
        }

        // Selective lip & cheek blush enhancer (targets red-dominant natural lip/blush tones without tinting white/green/gold backgrounds)
        if (lipBoost > 0 && r > g + 15 && g < 232) {
            const rgMask = Math.min(1, (r - g - 15) / 52);
            const hlMask = Math.min(1, (235 - g) / 88);
            const mask = rgMask * hlMask * lipBoost;

            if (lipTone === 'peach') {
                r += 20 * mask;
                g += 3 * mask;
                b -= 8 * mask;
            } else if (lipTone === 'berry') {
                r += 16 * mask;
                g -= 11 * mask;
                b += 12 * mask;
            } else {
                r += 19 * mask;
                g -= 10 * mask;
                b += 6 * mask;
            }
        }

        if (saturation !== 1) {
            const lum = 0.299 * r + 0.587 * g + 0.114 * b;
            r = lum + (r - lum) * saturation;
            g = lum + (g - lum) * saturation;
            b = lum + (b - lum) * saturation;
        }

        data[i] = r < 0 ? 0 : r > 255 ? 255 : r;
        data[i + 1] = g < 0 ? 0 : g > 255 ? 255 : g;
        data[i + 2] = b < 0 ? 0 : b > 255 ? 255 : b;
    }

    ctx.putImageData(imgData, 0, 0);

    // Soft-skin diffusion bloom pass (Pro-Mist / beauty smoothing without blurring eye edges)
    if (recipe.softGlow > 0) {
        const blurW = Math.max(32, Math.round(width / 10));
        const blurH = Math.max(32, Math.round(height / 10));
        const glowCanvas = document.createElement('canvas');
        glowCanvas.width = blurW;
        glowCanvas.height = blurH;
        const glowCtx = glowCanvas.getContext('2d');
        glowCtx.imageSmoothingEnabled = true;
        glowCtx.drawImage(canvas, 0, 0, blurW, blurH);

        ctx.save();
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.globalCompositeOperation = 'soft-light';
        ctx.globalAlpha = recipe.softGlow;
        ctx.drawImage(glowCanvas, 0, 0, width, height);

        ctx.globalCompositeOperation = 'screen';
        ctx.globalAlpha = recipe.softGlow * 0.28;
        ctx.drawImage(glowCanvas, 0, 0, width, height);
        ctx.restore();
    }

    // Warm Golden Hour corner sun flare
    if (recipe.warmFlare) {
        ctx.save();
        ctx.globalCompositeOperation = 'screen';
        const flare = ctx.createRadialGradient(width * 0.15, height * 0.12, 10, width * 0.15, height * 0.12, Math.max(width, height) * 0.72);
        flare.addColorStop(0, 'rgba(253, 186, 116, 0.28)');
        flare.addColorStop(0.5, 'rgba(251, 146, 60, 0.10)');
        flare.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = flare;
        ctx.fillRect(0, 0, width, height);
        ctx.restore();
    }

    // Optical analog lens vignette
    if (recipe.vignette > 0) {
        ctx.save();
        const cx = width / 2;
        const cy = height / 2;
        const outerR = Math.hypot(cx, cy);
        const vig = ctx.createRadialGradient(cx, cy, outerR * 0.48, cx, cy, outerR);
        vig.addColorStop(0, 'rgba(0, 0, 0, 0)');
        vig.addColorStop(1, `rgba(10, 12, 18, ${recipe.vignette})`);
        ctx.fillStyle = vig;
        ctx.fillRect(0, 0, width, height);
        ctx.restore();
    }
}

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

        // 10 Preset Efek Kamera + Shutter Geser ala Instagram
        effects: CAMERA_EFFECTS,
        activeEffectIndex: 0,
        showEffectMenu: false,
        wheelStep: 68,
        isDraggingWheel: false,
        wheelDidDrag: false,
        dragStartX: 0,
        dragStartScroll: 0,
        effectToastVisible: false,
        effectToastTimer: null,

        get activeEffect() {
            return this.effects[this.activeEffectIndex] || this.effects[0];
        },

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
            if (this.effectToastTimer) clearTimeout(this.effectToastTimer);
        },

        flashEffectToast() {
            this.effectToastVisible = true;
            if (this.effectToastTimer) clearTimeout(this.effectToastTimer);
            this.effectToastTimer = setTimeout(() => {
                this.effectToastVisible = false;
            }, 1500);
        },

        onEffectScroll() {
            const el = this.$refs.effectWheel;
            if (!el) return;
            const idx = Math.max(0, Math.min(this.effects.length - 1, Math.round(el.scrollLeft / this.wheelStep)));
            if (idx !== this.activeEffectIndex) {
                this.activeEffectIndex = idx;
                this.flashEffectToast();
            }
        },

        selectEffect(idx, smooth = true) {
            const clamped = Math.max(0, Math.min(this.effects.length - 1, idx));
            this.activeEffectIndex = clamped;
            this.flashEffectToast();

            const el = this.$refs.effectWheel;
            if (el) {
                el.scrollTo({
                    left: clamped * this.wheelStep,
                    behavior: smooth ? 'smooth' : 'auto',
                });
            }
        },

        onEffectOrbTap(idx) {
            if (this.wheelDidDrag) {
                this.wheelDidDrag = false;
                return;
            }

            if (idx === this.activeEffectIndex) {
                this.capturePhoto();
            } else {
                this.selectEffect(idx, true);
            }
        },

        startWheelDrag(event) {
            const el = this.$refs.effectWheel;
            if (!el) return;
            this.isDraggingWheel = true;
            this.wheelDidDrag = false;
            this.dragStartX = event.clientX;
            this.dragStartScroll = el.scrollLeft;
        },

        moveWheelDrag(event) {
            if (!this.isDraggingWheel) return;
            const el = this.$refs.effectWheel;
            if (!el) return;
            const delta = event.clientX - this.dragStartX;
            if (Math.abs(delta) > 5) {
                this.wheelDidDrag = true;
            }
            el.scrollLeft = this.dragStartScroll - delta;
        },

        endWheelDrag() {
            if (!this.isDraggingWheel) return;
            this.isDraggingWheel = false;
            const el = this.$refs.effectWheel;
            if (!el) return;
            const targetIdx = Math.max(0, Math.min(this.effects.length - 1, Math.round(el.scrollLeft / this.wheelStep)));
            this.selectEffect(targetIdx, true);
            setTimeout(() => {
                this.wheelDidDrag = false;
            }, 60);
        },

        onWheelHorizontal(event) {
            const el = this.$refs.effectWheel;
            if (!el) return;
            const delta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
            if (delta === 0) return;
            el.scrollLeft += delta;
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
                const recipe = this.activeEffect?.recipe || null;
                const blob = await this.compressToJpeg(video, video.videoWidth, video.videoHeight, mirror, recipe);
                if (blob) {
                    this.enqueueUpload(blob);
                }
            } finally {
                this.capturing = false;
            }
        },

        compressToJpeg(source, srcWidth, srcHeight, mirror = false, recipe = null) {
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
                const ctx = canvas.getContext('2d', { willReadFrequently: Boolean(recipe) });

                ctx.save();
                if (mirror) {
                    ctx.translate(width, 0);
                    ctx.scale(-1, 1);
                }
                ctx.drawImage(source, 0, 0, width, height);
                ctx.restore();

                if (recipe) {
                    applyCanvasEffect(canvas, ctx, recipe);
                }

                canvas.toBlob((blob) => resolve(blob), 'image/jpeg', 0.88);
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
