window.snapmomenPosterExporter = function (config) {
    return {
        exporting: false,
        headline: config.headline || 'Scan QR Code & Abadikan Momen',
        subtext: config.subtext || (config.enableVideo
            ? `Rekam video ucapan singkat & ambil hingga ${config.maxPhotos} foto candid langsung dari HP Anda.`
            : `Ambil hingga ${config.maxPhotos} foto candid langsung dari browser HP Anda — tanpa instal aplikasi.`),
        paperSize: config.size || 'a4',

        printPoster() {
            window.print();
        },

        async downloadPng() {
            if (this.exporting) return;
            this.exporting = true;

            try {
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }

                const W = 1240;
                const H = 1754;
                const canvas = document.createElement('canvas');
                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                const t = config.theme;

                // 1. Background
                ctx.fillStyle = t.bg_primary;
                ctx.fillRect(0, 0, W, H);

                // 2. Theme Background Accents
                this.drawThemeDecorations(ctx, W, H, config.themeKey, t);

                // 3. Main Card Surface
                const pad = 76;
                this.roundRect(ctx, pad, pad, W - pad * 2, H - pad * 2, 42);
                ctx.fillStyle = t.surface;
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = t.card_border;
                ctx.stroke();

                // Inner subtle frame line
                this.roundRect(ctx, pad + 20, pad + 20, W - (pad + 20) * 2, H - (pad + 20) * 2, 30);
                ctx.lineWidth = 1.5;
                ctx.strokeStyle = t.accent_soft;
                ctx.stroke();

                let cursorY = 175;

                // 4. Event Name Pill
                ctx.font = `600 26px 'Instrument Sans', sans-serif`;
                const badgeText = (config.eventName || 'ACARA').toUpperCase();
                const badgeWidth = Math.min(W - 260, ctx.measureText(badgeText).width + 72);
                this.roundRect(ctx, (W - badgeWidth) / 2, cursorY - 34, badgeWidth, 52, 26);
                ctx.fillStyle = t.accent_soft;
                ctx.fill();
                ctx.fillStyle = t.accent_color;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(badgeText, W / 2, cursorY - 8);

                cursorY += 74;

                // 5. Couple Cover Photo (if available)
                if (config.coverUrl) {
                    const photoSize = 310;
                    const px = (W - photoSize) / 2;
                    const py = cursorY;

                    try {
                        const coverImg = await this.loadImage(config.coverUrl);

                        // Outer ring
                        ctx.save();
                        this.clipPortraitShape(ctx, px - 10, py - 10, photoSize + 20, t.portrait_shape);
                        ctx.fillStyle = t.accent_soft;
                        ctx.fill();
                        ctx.restore();

                        // Photo clipped
                        ctx.save();
                        this.clipPortraitShape(ctx, px, py, photoSize, t.portrait_shape);
                        this.drawCoverImage(ctx, coverImg, px, py, photoSize, photoSize);
                        ctx.restore();

                        cursorY += photoSize + 64;
                    } catch (e) {
                        cursorY += 20;
                    }
                } else {
                    cursorY += 30;
                }

                // 6. Couple Names
                const headingFont = (t.font_heading || 'Georgia, serif').split(',')[0].replace(/['"]/g, '');
                ctx.font = `700 74px "${headingFont}", Georgia, serif`;
                ctx.fillStyle = t.text_primary;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
                cursorY = this.drawWrappedText(ctx, config.coupleNames, W / 2, cursorY, W - 260, 86);

                // 7. Event Date
                if (config.eventDate) {
                    cursorY += 12;
                    ctx.font = `500 30px 'Instrument Sans', sans-serif`;
                    ctx.fillStyle = t.text_muted;
                    ctx.fillText(config.eventDate, W / 2, cursorY);
                    cursorY += 46;
                }

                // Divider line with center diamond
                ctx.strokeStyle = t.card_border;
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(W / 2 - 220, cursorY);
                ctx.lineTo(W / 2 - 24, cursorY);
                ctx.moveTo(W / 2 + 24, cursorY);
                ctx.lineTo(W / 2 + 220, cursorY);
                ctx.stroke();

                ctx.fillStyle = t.accent_color;
                ctx.save();
                ctx.translate(W / 2, cursorY);
                ctx.rotate(Math.PI / 4);
                ctx.fillRect(-7, -7, 14, 14);
                ctx.restore();

                cursorY += 64;

                // 8. Scan Headline & Subtext
                ctx.font = `700 38px "${headingFont}", Georgia, serif`;
                ctx.fillStyle = t.text_primary;
                cursorY = this.drawWrappedText(ctx, this.headline, W / 2, cursorY, W - 280, 48);

                cursorY += 8;
                ctx.font = `400 26px 'Instrument Sans', sans-serif`;
                ctx.fillStyle = t.text_muted;
                cursorY = this.drawWrappedText(ctx, this.subtext, W / 2, cursorY, W - 300, 38);

                cursorY += 32;

                // 9. QR Code Box
                const qrBoxSize = 420;
                const qrX = (W - qrBoxSize) / 2;
                const qrY = Math.min(cursorY, H - 595);

                this.roundRect(ctx, qrX, qrY, qrBoxSize, qrBoxSize, 32);
                ctx.fillStyle = '#FFFFFF';
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = t.accent_color;
                ctx.stroke();

                if (config.qrPngDataUri) {
                    const qrImg = await this.loadImage(config.qrPngDataUri);
                    ctx.drawImage(qrImg, qrX + 28, qrY + 28, qrBoxSize - 56, qrBoxSize - 56);
                }

                // 10. Footer badges & URL
                let footY = qrY + qrBoxSize + 58;
                ctx.font = `600 26px 'Instrument Sans', sans-serif`;
                ctx.fillStyle = t.accent_color;
                const metaLine = config.enableVideo
                    ? `Kuota ${config.maxPhotos} Foto / Tamu  •  Video Ucapan  •  Tanpa Instal Aplikasi`
                    : `Kuota ${config.maxPhotos} Foto / Tamu  •  Tanpa Login & Tanpa Instal Aplikasi`;
                ctx.fillText(metaLine, W / 2, footY);

                footY += 46;
                ctx.font = `500 24px 'Instrument Sans', sans-serif`;
                ctx.fillStyle = t.text_muted;
                ctx.fillText(config.shortUrl, W / 2, footY);

                // Export & download
                const dataUrl = canvas.toDataURL('image/png');
                const a = document.createElement('a');
                a.href = dataUrl;
                a.download = `poster-${config.slug}.png`;
                document.body.appendChild(a);
                a.click();
                a.remove();
            } finally {
                this.exporting = false;
            }
        },

        drawThemeDecorations(ctx, W, H, key, t) {
            ctx.save();
            if (key === 'adat-mandailing') {
                // Bindu Matoga triangles top & bottom
                const step = 62;
                for (let x = 0; x < W; x += step) {
                    ctx.fillStyle = '#A91D2A';
                    ctx.beginPath();
                    ctx.moveTo(x, 0);
                    ctx.lineTo(x + step, 0);
                    ctx.lineTo(x + step / 2, 48);
                    ctx.closePath();
                    ctx.fill();

                    ctx.strokeStyle = '#E0A83A';
                    ctx.lineWidth = 2.5;
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.moveTo(x, H);
                    ctx.lineTo(x + step, H);
                    ctx.lineTo(x + step / 2, H - 48);
                    ctx.closePath();
                    ctx.fill();
                    ctx.stroke();
                }
            } else if (key === 'adat-jawa') {
                // Subtle Batik Kawung grid
                ctx.strokeStyle = 'rgba(212, 167, 74, 0.16)';
                ctx.lineWidth = 2;
                for (let y = 0; y < H; y += 88) {
                    for (let x = 0; x < W; x += 88) {
                        ctx.beginPath();
                        ctx.ellipse(x + 44, y + 22, 14, 22, 0, 0, Math.PI * 2);
                        ctx.ellipse(x + 44, y + 66, 14, 22, 0, 0, Math.PI * 2);
                        ctx.ellipse(x + 22, y + 44, 22, 14, 0, 0, Math.PI * 2);
                        ctx.ellipse(x + 66, y + 44, 22, 14, 0, 0, Math.PI * 2);
                        ctx.stroke();
                    }
                }
            } else if (key === 'adat-aceh') {
                // Kasab Pucok Reubong border bottom & top
                const step = 52;
                ctx.strokeStyle = 'rgba(223, 180, 72, 0.55)';
                ctx.lineWidth = 3;
                for (let x = 0; x < W; x += step) {
                    ctx.beginPath();
                    ctx.moveTo(x, H);
                    ctx.lineTo(x + step / 2, H - 42);
                    ctx.lineTo(x + step, H);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.moveTo(x, 0);
                    ctx.lineTo(x + step / 2, 42);
                    ctx.lineTo(x + step, 0);
                    ctx.stroke();
                }
            } else if (key === 'random-geometric') {
                ctx.fillStyle = 'rgba(217, 93, 57, 0.22)';
                ctx.beginPath();
                ctx.arc(110, 120, 110, 0, Math.PI);
                ctx.fill();

                ctx.fillStyle = 'rgba(233, 180, 76, 0.30)';
                ctx.beginPath();
                ctx.moveTo(1110, 60);
                ctx.lineTo(1210, 210);
                ctx.lineTo(1030, 195);
                ctx.closePath();
                ctx.fill();

                ctx.fillStyle = 'rgba(61, 153, 145, 0.22)';
                ctx.beginPath();
                ctx.arc(1150, 1620, 95, 0, Math.PI * 2);
                ctx.fill();

                ctx.strokeStyle = 'rgba(233, 180, 76, 0.45)';
                ctx.lineWidth = 8;
                ctx.beginPath();
                ctx.arc(110, 1620, 76, 0, Math.PI * 2);
                ctx.stroke();
            } else {
                // Soft ambient radial glow for floral, classic, sage, pastel, luxury, simple
                const grad = ctx.createRadialGradient(W / 2, 160, 20, W / 2, 160, 560);
                grad.addColorStop(0, t.accent_soft);
                grad.addColorStop(1, 'transparent');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, W, H);
            }
            ctx.restore();
        },

        clipPortraitShape(ctx, x, y, size, shape) {
            ctx.beginPath();
            if (shape && shape.includes('rounded-t-full')) {
                const r = size / 2;
                ctx.moveTo(x, y + size - 36);
                ctx.lineTo(x, y + r);
                ctx.arc(x + r, y + r, r, Math.PI, 0, false);
                ctx.lineTo(x + size, y + size - 36);
                ctx.quadraticCurveTo(x + size, y + size, x + size - 36, y + size);
                ctx.lineTo(x + 36, y + size);
                ctx.quadraticCurveTo(x, y + size, x, y + size - 36);
            } else if (shape && (shape.includes('rounded-2xl') || shape.includes('rounded-3xl'))) {
                this.roundRect(ctx, x, y, size, size, 48);
                return;
            } else {
                ctx.arc(x + size / 2, y + size / 2, size / 2, 0, Math.PI * 2);
            }
            ctx.closePath();
            ctx.clip();
        },

        drawCoverImage(ctx, img, x, y, w, h) {
            const scale = Math.max(w / img.width, h / img.height);
            const dw = img.width * scale;
            const dh = img.height * scale;
            ctx.drawImage(img, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
        },

        roundRect(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        },

        drawWrappedText(ctx, text, x, y, maxWidth, lineHeight) {
            const words = String(text || '').split(/\s+/);
            let line = '';
            let currentY = y;

            for (let i = 0; i < words.length; i++) {
                const testLine = line ? `${line} ${words[i]}` : words[i];
                if (ctx.measureText(testLine).width > maxWidth && line) {
                    ctx.fillText(line, x, currentY);
                    line = words[i];
                    currentY += lineHeight;
                } else {
                    line = testLine;
                }
            }
            if (line) {
                ctx.fillText(line, x, currentY);
                currentY += lineHeight;
            }
            return currentY;
        },

        loadImage(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = src;
            });
        },
    };
};
