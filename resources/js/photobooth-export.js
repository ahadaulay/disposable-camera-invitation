const PHOTOBOOTH_TEMPLATES = [
    {
        id: 'strip-3x1',
        label: '3 Baris × 1 Kolom',
        badge: 'Strip Vertikal (3 Foto)',
        rows: 3,
        cols: 1,
        slots: 3,
        slotW: 520,
        slotH: 390,
        pad: 48,
        gap: 26,
        headerH: 36,
        footerH: 188,
        radius: 18,
    },
    {
        id: 'strip-1x3',
        label: '1 Baris × 3 Kolom',
        badge: 'Strip Horizontal (3 Foto)',
        rows: 1,
        cols: 3,
        slots: 3,
        slotW: 430,
        slotH: 560,
        pad: 52,
        gap: 26,
        headerH: 34,
        footerH: 176,
        radius: 18,
    },
    {
        id: 'grid-2x3-v',
        label: '2×3 Photobox',
        badge: '2 Kolom × 3 Baris (6 Foto)',
        rows: 3,
        cols: 2,
        slots: 6,
        slotW: 460,
        slotH: 575,
        pad: 52,
        gap: 26,
        headerH: 40,
        footerH: 196,
        radius: 20,
    },
    {
        id: 'grid-2x3-h',
        label: '2×3 Horizontal',
        badge: '2 Baris × 3 Kolom (6 Foto)',
        rows: 2,
        cols: 3,
        slots: 6,
        slotW: 460,
        slotH: 360,
        pad: 52,
        gap: 24,
        headerH: 36,
        footerH: 180,
        radius: 18,
    },
    {
        id: 'strip-4x1',
        label: '4-Cut Strip',
        badge: '4 Baris × 1 Kolom (4 Foto)',
        rows: 4,
        cols: 1,
        slots: 4,
        slotW: 480,
        slotH: 345,
        pad: 46,
        gap: 22,
        headerH: 36,
        footerH: 186,
        radius: 16,
    },
    {
        id: 'grid-2x2',
        label: 'Grid 2×2',
        badge: '2 Baris × 2 Kolom (4 Foto)',
        rows: 2,
        cols: 2,
        slots: 4,
        slotW: 500,
        slotH: 620,
        pad: 52,
        gap: 26,
        headerH: 38,
        footerH: 192,
        radius: 20,
    },
    {
        id: 'polaroid-1x1',
        label: 'Polaroid 1×1',
        badge: 'Frame Tunggal (1 Foto)',
        rows: 1,
        cols: 1,
        slots: 1,
        slotW: 860,
        slotH: 1080,
        pad: 62,
        gap: 0,
        headerH: 26,
        footerH: 224,
        radius: 20,
    },
    {
        id: 'grid-5x2',
        label: 'Full 10 Foto',
        badge: '5 Baris × 2 Kolom (10 Foto)',
        rows: 5,
        cols: 2,
        slots: 10,
        slotW: 430,
        slotH: 330,
        pad: 48,
        gap: 20,
        headerH: 40,
        footerH: 192,
        radius: 16,
    },
];

function buildFrameStyles(theme) {
    const accent = theme?.accent_color || '#B97A7E';
    return [
        {
            id: 'theme',
            label: 'Tema Acara',
            swatch: theme?.surface || '#FFFFFF',
            ring: accent,
            bg: theme?.surface || '#FFFFFF',
            outerBorder: theme?.card_border || '#E2E8F0',
            slotBg: theme?.bg_primary || '#F1F5F9',
            textPrimary: theme?.text_primary || '#0F172A',
            textMuted: theme?.text_muted || '#64748B',
            accent,
            sprockets: false,
        },
        {
            id: 'white',
            label: 'Putih Klasik',
            swatch: '#FFFFFF',
            ring: '#CBD5E1',
            bg: '#FFFFFF',
            outerBorder: '#E2E8F0',
            slotBg: '#F1F5F9',
            textPrimary: '#0F172A',
            textMuted: '#64748B',
            accent,
            sprockets: false,
        },
        {
            id: 'black',
            label: 'Film Hitam',
            swatch: '#111827',
            ring: '#374151',
            bg: '#111827',
            outerBorder: '#1F2937',
            slotBg: '#1F2937',
            textPrimary: '#F9FAFB',
            textMuted: '#9CA3AF',
            accent: '#F59E0B',
            sprockets: true,
        },
        {
            id: 'cream',
            label: 'Cream Estetik',
            swatch: '#FAF3EB',
            ring: '#E6D5C3',
            bg: '#FAF3EB',
            outerBorder: '#E8D8C8',
            slotBg: '#EFE5D8',
            textPrimary: '#3E2C23',
            textMuted: '#8C7365',
            accent: '#B7794B',
            sprockets: false,
        },
        {
            id: 'blush',
            label: 'Blush Rose',
            swatch: '#FFF1F4',
            ring: '#FECDD3',
            bg: '#FFF1F4',
            outerBorder: '#FCE7EB',
            slotBg: '#FFE4E8',
            textPrimary: '#4C1D2E',
            textMuted: '#9D5C72',
            accent: '#E11D48',
            sprockets: false,
        },
    ];
}

function drawRoundedRect(ctx, x, y, w, h, r) {
    const radius = Math.min(r, w / 2, h / 2);
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + w - radius, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + radius);
    ctx.lineTo(x + w, y + h - radius);
    ctx.quadraticCurveTo(x + w, y + h, x + w - radius, y + h);
    ctx.lineTo(x + radius, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
}

function drawCoverImageInSlot(ctx, img, x, y, w, h, radius) {
    ctx.save();
    drawRoundedRect(ctx, x, y, w, h, radius);
    ctx.clip();

    const scale = Math.max(w / img.naturalWidth, h / img.naturalHeight);
    const dw = img.naturalWidth * scale;
    const dh = img.naturalHeight * scale;
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.drawImage(img, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
    ctx.restore();
}

window.snapmomenPhotobooth = function (config) {
    const photos = Array.isArray(config.photos) ? config.photos : [];
    const frames = buildFrameStyles(config.theme || {});

    const pickDefaultTemplate = () => {
        if (photos.length === 1) return 'polaroid-1x1';
        if (photos.length === 2 || photos.length === 4) return 'grid-2x2';
        if (photos.length >= 6) return 'grid-2x3-v';
        return 'strip-3x1';
    };

    return {
        photos,
        templates: PHOTOBOOTH_TEMPLATES,
        frames,
        selectedTemplateId: pickDefaultTemplate(),
        selectedFrameId: 'theme',
        slotPhotoIds: [],
        activeSlotIndex: 0,
        showGuestName: true,
        showEventDate: true,
        rendering: false,
        exporting: false,
        canShareFile: false,
        slotRects: [],
        imageCache: {},

        get currentTemplate() {
            return this.templates.find((t) => t.id === this.selectedTemplateId) || this.templates[0];
        },

        get currentFrame() {
            return this.frames.find((f) => f.id === this.selectedFrameId) || this.frames[0];
        },

        async init() {
            this.canShareFile = Boolean(navigator.share && navigator.canShare);
            this.fillSlotsAuto();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => this.renderCanvas());
            }
            await this.renderCanvas();
        },

        selectTemplate(templateId) {
            this.selectedTemplateId = templateId;
            this.activeSlotIndex = 0;
            this.syncSlotLength();
            this.renderCanvas();
        },

        selectFrame(frameId) {
            this.selectedFrameId = frameId;
            this.renderCanvas();
        },

        fillSlotsAuto() {
            const total = this.currentTemplate.slots;
            if (this.photos.length === 0) {
                this.slotPhotoIds = Array(total).fill(null);
                return;
            }
            this.slotPhotoIds = Array.from({ length: total }, (_, idx) => {
                return this.photos[idx % this.photos.length].id;
            });
            this.activeSlotIndex = 0;
        },

        syncSlotLength() {
            const total = this.currentTemplate.slots;
            if (this.photos.length === 0) {
                this.slotPhotoIds = Array(total).fill(null);
                return;
            }
            const next = [];
            for (let i = 0; i < total; i++) {
                const existing = this.slotPhotoIds[i];
                const valid = this.photos.some((p) => p.id === existing);
                next.push(valid ? existing : this.photos[i % this.photos.length].id);
            }
            this.slotPhotoIds = next;
        },

        assignPhotoToActiveSlot(photoId) {
            if (!this.slotPhotoIds.length) return;
            this.slotPhotoIds[this.activeSlotIndex] = photoId;
            this.slotPhotoIds = [...this.slotPhotoIds];
            this.activeSlotIndex = (this.activeSlotIndex + 1) % this.currentTemplate.slots;
            this.renderCanvas();
        },

        photoNumberForSlot(slotIdx) {
            const id = this.slotPhotoIds[slotIdx];
            const found = this.photos.find((p) => p.id === id);
            return found ? `#${found.number}` : '-';
        },

        onCanvasTap(event) {
            const canvas = this.$refs.boothCanvas;
            if (!canvas || !this.slotRects.length) return;
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / Math.max(1, rect.width);
            const scaleY = canvas.height / Math.max(1, rect.height);
            const x = (event.clientX - rect.left) * scaleX;
            const y = (event.clientY - rect.top) * scaleY;

            const hit = this.slotRects.find((s) => x >= s.x && x <= s.x + s.w && y >= s.y && y <= s.y + s.h);
            if (hit) {
                this.activeSlotIndex = hit.index;
            }
        },

        loadPhotoImage(photo) {
            if (!photo) return Promise.resolve(null);
            if (this.imageCache[photo.id]) {
                return Promise.resolve(this.imageCache[photo.id]);
            }

            const tryLoad = (url) =>
                new Promise((resolve, reject) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = reject;
                    img.src = url;
                });

            return tryLoad(photo.fullUrl)
                .catch(() => tryLoad(photo.thumbUrl))
                .then((img) => {
                    this.imageCache[photo.id] = img;
                    return img;
                })
                .catch(() => null);
        },

        async renderCanvas() {
            const canvas = this.$refs.boothCanvas;
            if (!canvas) return;

            this.rendering = true;
            try {
                const tpl = this.currentTemplate;
                const frame = this.currentFrame;

                const sprocketMargin = frame.sprockets && tpl.cols === 1 ? 26 : 0;
                const padX = tpl.pad + sprocketMargin;
                const padTop = tpl.pad + tpl.headerH;

                const W = padX * 2 + tpl.cols * tpl.slotW + (tpl.cols - 1) * tpl.gap;
                const H = padTop + tpl.rows * tpl.slotH + (tpl.rows - 1) * tpl.gap + tpl.footerH;

                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                // 1. Background Frame
                ctx.fillStyle = frame.bg;
                ctx.fillRect(0, 0, W, H);

                // Subtle Outer Border
                ctx.strokeStyle = frame.outerBorder;
                ctx.lineWidth = 4;
                ctx.strokeRect(2, 2, W - 4, H - 4);

                // Inner Decorative Hairline
                drawRoundedRect(ctx, 18, 18, W - 36, H - 36, 20);
                ctx.strokeStyle = frame.accent;
                ctx.globalAlpha = 0.22;
                ctx.lineWidth = 2;
                ctx.stroke();
                ctx.globalAlpha = 1;

                // Optional Cinema Film Sprocket Holes on Dark Film Strips
                if (sprocketMargin > 0) {
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.16)';
                    for (let sy = 42; sy < H - 42; sy += 46) {
                        drawRoundedRect(ctx, 18, sy, 16, 24, 4);
                        ctx.fill();
                        drawRoundedRect(ctx, W - 34, sy, 16, 24, 4);
                        ctx.fill();
                    }
                }

                // Top Mini Event Label
                ctx.fillStyle = frame.accent;
                ctx.font = `600 20px 'Instrument Sans', system-ui, sans-serif`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                const topLabel = (config.eventName || 'SNAPMOMEN PHOTOBOOTH').toUpperCase();
                ctx.fillText(topLabel, W / 2, tpl.pad + 8);

                // 2. Load & Draw Photo Slots
                const rects = [];
                for (let r = 0; r < tpl.rows; r++) {
                    for (let c = 0; c < tpl.cols; c++) {
                        const slotIndex = r * tpl.cols + c;
                        const sx = padX + c * (tpl.slotW + tpl.gap);
                        const sy = padTop + r * (tpl.slotH + tpl.gap);
                        rects.push({ index: slotIndex, x: sx, y: sy, w: tpl.slotW, h: tpl.slotH });

                        drawRoundedRect(ctx, sx, sy, tpl.slotW, tpl.slotH, tpl.radius);
                        ctx.fillStyle = frame.slotBg;
                        ctx.fill();

                        const photoId = this.slotPhotoIds[slotIndex];
                        const photoObj = this.photos.find((p) => p.id === photoId);
                        const img = await this.loadPhotoImage(photoObj);

                        if (img) {
                            drawCoverImageInSlot(ctx, img, sx, sy, tpl.slotW, tpl.slotH, tpl.radius);
                        } else {
                            ctx.fillStyle = frame.textMuted;
                            ctx.font = `600 22px 'Instrument Sans', system-ui, sans-serif`;
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(`Foto ${slotIndex + 1}`, sx + tpl.slotW / 2, sy + tpl.slotH / 2);
                        }

                        // Subtle frame stroke around each slot
                        drawRoundedRect(ctx, sx, sy, tpl.slotW, tpl.slotH, tpl.radius);
                        ctx.strokeStyle = frame.outerBorder;
                        ctx.lineWidth = 2;
                        ctx.stroke();
                    }
                }
                this.slotRects = rects;

                // 3. Footer Couple Signature & Event Metadata
                const gridBottom = padTop + tpl.rows * tpl.slotH + (tpl.rows - 1) * tpl.gap;
                const centerX = W / 2;

                // Decorative Divider Diamond
                const divY = gridBottom + 36;
                ctx.strokeStyle = frame.outerBorder;
                ctx.lineWidth = 1.8;
                ctx.beginPath();
                ctx.moveTo(centerX - Math.min(160, W * 0.25), divY);
                ctx.lineTo(centerX - 18, divY);
                ctx.moveTo(centerX + 18, divY);
                ctx.lineTo(centerX + Math.min(160, W * 0.25), divY);
                ctx.stroke();

                ctx.save();
                ctx.fillStyle = frame.accent;
                ctx.translate(centerX, divY);
                ctx.rotate(Math.PI / 4);
                ctx.fillRect(-5, -5, 10, 10);
                ctx.restore();

                // Couple Names Heading
                const headingFont = ((config.theme?.font_heading || 'Georgia, serif').split(',')[0] || 'Georgia').replace(/['"]/g, '');
                const coupleFontSize = W < 700 ? 38 : 46;
                ctx.font = `700 ${coupleFontSize}px "${headingFont}", Georgia, serif`;
                ctx.fillStyle = frame.textPrimary;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
                ctx.fillText(config.coupleNames || 'SnapMomen', centerX, divY + 56, W - 90);

                // Meta Subline (Date + Guest Name)
                const metaParts = [];
                if (this.showEventDate && config.eventDate) {
                    metaParts.push(config.eventDate);
                }
                if (this.showGuestName && config.guestName) {
                    metaParts.push(`Foto oleh ${config.guestName}`);
                }

                if (metaParts.length > 0) {
                    ctx.font = `500 21px 'Instrument Sans', system-ui, sans-serif`;
                    ctx.fillStyle = frame.textMuted;
                    ctx.fillText(metaParts.join('  •  '), centerX, divY + 94, W - 90);
                }
            } finally {
                this.rendering = false;
            }
        },

        canvasToBlob() {
            return new Promise((resolve) => {
                const canvas = this.$refs.boothCanvas;
                if (!canvas) return resolve(null);
                canvas.toBlob((blob) => resolve(blob), 'image/png');
            });
        },

        async downloadPhotobooth() {
            if (this.exporting) return;
            this.exporting = true;
            try {
                await this.renderCanvas();
                const blob = await this.canvasToBlob();
                if (!blob) return;

                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `photobooth-${config.slug || 'acara'}-${this.selectedTemplateId}.png`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(() => URL.revokeObjectURL(url), 3000);
            } finally {
                this.exporting = false;
            }
        },

        async sharePhotobooth() {
            if (this.exporting || !navigator.share) return;
            this.exporting = true;
            try {
                await this.renderCanvas();
                const blob = await this.canvasToBlob();
                if (!blob) return;

                const filename = `photobooth-${config.slug || 'acara'}-${this.selectedTemplateId}.png`;
                const file = new File([blob], filename, { type: 'image/png' });

                if (navigator.canShare && navigator.canShare({ files: [file] })) {
                    await navigator.share({
                        title: `Photobooth ${config.coupleNames || ''}`,
                        files: [file],
                    });
                } else {
                    await this.downloadPhotobooth();
                }
            } catch (err) {
                // User cancelled share sheet
            } finally {
                this.exporting = false;
            }
        },
    };
};
