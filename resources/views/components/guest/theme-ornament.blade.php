@props(['themeKey' => 'classic-romantic'])

<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    @if ($themeKey === 'classic-romantic')
        <div class="absolute -left-16 -top-16 h-56 w-56 rounded-full opacity-25 blur-2xl" style="background: radial-gradient(circle, #D4A373 0%, transparent 70%);"></div>
        <div class="absolute -bottom-20 -right-16 h-64 w-64 rounded-full opacity-25 blur-2xl" style="background: radial-gradient(circle, #B97A7E 0%, transparent 70%);"></div>
        <svg class="absolute right-4 top-4 h-16 w-16 opacity-20" viewBox="0 0 80 80" fill="none" stroke="currentColor" style="color: var(--accent-color);">
            <path d="M10 10 H70 V70" stroke-width="1.2" />
            <path d="M22 10 C32 24 56 48 70 58" stroke-width="1" stroke-dasharray="3 3" />
        </svg>
    @elseif ($themeKey === 'garden-sage')
        <svg class="absolute -left-6 -top-6 h-36 w-36 opacity-15" viewBox="0 0 120 120" fill="currentColor" style="color: var(--accent-color);">
            <path d="M20 90 C25 45 55 20 100 15 C85 55 60 80 20 90 Z" />
            <path d="M12 65 C15 38 35 20 65 16 C55 42 38 58 12 65 Z" opacity="0.6" />
        </svg>
        <svg class="absolute -bottom-8 -right-6 h-40 w-40 rotate-180 opacity-15" viewBox="0 0 120 120" fill="currentColor" style="color: var(--accent-color);">
            <path d="M20 90 C25 45 55 20 100 15 C85 55 60 80 20 90 Z" />
        </svg>
    @elseif ($themeKey === 'modern-minimalist')
        <div class="absolute inset-x-6 top-4 h-px opacity-20" style="background-color: var(--text-primary);"></div>
        <div class="absolute inset-x-6 bottom-4 h-px opacity-20" style="background-color: var(--text-primary);"></div>
    @elseif ($themeKey === 'cheerful-pastel')
        <div class="absolute -left-10 top-10 h-36 w-36 rounded-full opacity-35 blur-xl" style="background-color: #FFD6C9;"></div>
        <div class="absolute -right-10 bottom-12 h-40 w-40 rounded-full opacity-35 blur-xl" style="background-color: #FFE5B4;"></div>
        <svg class="absolute right-6 top-8 h-8 w-8 opacity-40" viewBox="0 0 24 24" fill="currentColor" style="color: var(--accent-color);">
            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" />
        </svg>
    @elseif ($themeKey === 'luxury-night')
        <div class="absolute left-1/2 -top-24 h-72 w-72 -translate-x-1/2 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #D4AF37 0%, transparent 70%);"></div>
        <svg class="absolute left-4 top-4 h-12 w-12 opacity-35" viewBox="0 0 48 48" fill="none" stroke="currentColor" style="color: var(--accent-color);">
            <path d="M2 24V2H24" stroke-width="1.2" />
            <path d="M8 18V8H18" stroke-width="1" />
        </svg>
        <svg class="absolute bottom-4 right-4 h-12 w-12 rotate-180 opacity-35" viewBox="0 0 48 48" fill="none" stroke="currentColor" style="color: var(--accent-color);">
            <path d="M2 24V2H24" stroke-width="1.2" />
            <path d="M8 18V8H18" stroke-width="1" />
        </svg>
    @elseif ($themeKey === 'floral-bloom')
        <div class="absolute -left-16 -top-16 h-60 w-60 rounded-full opacity-35 blur-2xl" style="background: radial-gradient(circle, #F4B8C8 0%, transparent 70%);"></div>
        <div class="absolute -bottom-20 -right-14 h-64 w-64 rounded-full opacity-30 blur-2xl" style="background: radial-gradient(circle, #E79AB2 0%, transparent 70%);"></div>
        <!-- Rangkaian bunga & kelopak sudut kiri atas -->
        <svg class="absolute -left-2 -top-2 h-36 w-36 opacity-30" viewBox="0 0 140 140" fill="none" style="color: var(--accent-color);">
            <circle cx="42" cy="42" r="10" fill="currentColor" opacity="0.45" />
            <ellipse cx="42" cy="22" rx="9" ry="15" fill="currentColor" opacity="0.35" />
            <ellipse cx="42" cy="62" rx="9" ry="15" fill="currentColor" opacity="0.35" />
            <ellipse cx="22" cy="42" rx="15" ry="9" fill="currentColor" opacity="0.35" />
            <ellipse cx="62" cy="42" rx="15" ry="9" fill="currentColor" opacity="0.35" />
            <path d="M56 54 C76 62 92 84 102 114" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
            <path d="M76 72 C88 64 102 64 112 70 C102 78 88 80 76 72 Z" fill="#7FA087" opacity="0.45" />
            <path d="M84 92 C72 96 62 104 58 114 C70 112 80 104 84 92 Z" fill="#7FA087" opacity="0.45" />
        </svg>
        <!-- Rangkaian bunga sudut kanan bawah -->
        <svg class="absolute -bottom-2 -right-2 h-36 w-36 rotate-180 opacity-30" viewBox="0 0 140 140" fill="none" style="color: var(--accent-color);">
            <circle cx="42" cy="42" r="10" fill="currentColor" opacity="0.45" />
            <ellipse cx="42" cy="22" rx="9" ry="15" fill="currentColor" opacity="0.35" />
            <ellipse cx="42" cy="62" rx="9" ry="15" fill="currentColor" opacity="0.35" />
            <ellipse cx="22" cy="42" rx="15" ry="9" fill="currentColor" opacity="0.35" />
            <ellipse cx="62" cy="42" rx="15" ry="9" fill="currentColor" opacity="0.35" />
            <path d="M56 54 C76 62 92 84 102 114" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
            <path d="M76 72 C88 64 102 64 112 70 C102 78 88 80 76 72 Z" fill="#7FA087" opacity="0.45" />
        </svg>
    @elseif ($themeKey === 'adat-jawa')
        <!-- Pola Batik Kawung lembut di latar -->
        <svg class="absolute inset-0 h-full w-full opacity-[0.08]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="snap-kawung-pattern" width="44" height="44" patternUnits="userSpaceOnUse">
                    <ellipse cx="22" cy="11" rx="7" ry="11" fill="none" stroke="#D4A74A" stroke-width="1.2" />
                    <ellipse cx="22" cy="33" rx="7" ry="11" fill="none" stroke="#D4A74A" stroke-width="1.2" />
                    <ellipse cx="11" cy="22" rx="11" ry="7" fill="none" stroke="#D4A74A" stroke-width="1.2" />
                    <ellipse cx="33" cy="22" rx="11" ry="7" fill="none" stroke="#D4A74A" stroke-width="1.2" />
                    <circle cx="22" cy="22" r="2.2" fill="#D4A74A" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#snap-kawung-pattern)" />
        </svg>
        <div class="absolute left-1/2 -top-20 h-64 w-64 -translate-x-1/2 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #D4A74A 0%, transparent 70%);"></div>
        <!-- Siluet Gunungan (Kayon) emas halus -->
        <svg class="absolute left-1/2 top-2 h-24 w-24 -translate-x-1/2 opacity-20" viewBox="0 0 100 120" fill="none" stroke="#D4A74A">
            <path d="M50 6 C68 28 84 64 88 106 H12 C16 64 32 28 50 6 Z" stroke-width="1.5" />
            <path d="M50 18 V106" stroke-width="1.2" />
            <path d="M50 40 C36 46 28 60 26 76 M50 40 C64 46 72 60 74 76" stroke-width="1.1" />
            <path d="M50 62 C38 68 32 82 32 96 M50 62 C62 68 68 82 68 96" stroke-width="1.1" />
            <circle cx="50" cy="34" r="3" fill="#D4A74A" />
        </svg>
        <!-- Sudut ukiran patra emas -->
        <svg class="absolute left-3 top-3 h-12 w-12 opacity-35" viewBox="0 0 48 48" fill="none" stroke="#D4A74A">
            <path d="M4 32 V4 H32" stroke-width="1.5" />
            <path d="M10 24 C10 14 14 10 24 10" stroke-width="1.2" />
        </svg>
        <svg class="absolute bottom-3 right-3 h-12 w-12 rotate-180 opacity-35" viewBox="0 0 48 48" fill="none" stroke="#D4A74A">
            <path d="M4 32 V4 H32" stroke-width="1.5" />
            <path d="M10 24 C10 14 14 10 24 10" stroke-width="1.2" />
        </svg>
    @elseif ($themeKey === 'adat-mandailing')
        <!-- Semburat Merah Na Rara & Emas -->
        <div class="absolute left-1/2 -top-24 h-72 w-72 -translate-x-1/2 rounded-full opacity-25 blur-3xl" style="background: radial-gradient(circle, #B91C2C 0%, transparent 70%);"></div>
        <!-- Pita motif Bindu Matoga (Pucuk Rebung) atas & bawah -->
        <svg class="absolute inset-x-0 top-0 h-5 w-full opacity-65" preserveAspectRatio="none" viewBox="0 0 240 20">
            <defs>
                <pattern id="snap-bindu-top" width="24" height="20" patternUnits="userSpaceOnUse">
                    <polygon points="0,0 24,0 12,18" fill="#A91D2A" />
                    <polygon points="4,0 20,0 12,13" fill="none" stroke="#E0A83A" stroke-width="1.2" />
                </pattern>
            </defs>
            <rect width="240" height="20" fill="url(#snap-bindu-top)" />
        </svg>
        <svg class="absolute inset-x-0 bottom-0 h-5 w-full rotate-180 opacity-65" preserveAspectRatio="none" viewBox="0 0 240 20">
            <rect width="240" height="20" fill="url(#snap-bindu-top)" />
        </svg>
        <!-- Siluet Mahkota Bulang bertingkat halus -->
        <svg class="absolute left-1/2 top-5 h-16 w-44 -translate-x-1/2 opacity-25" viewBox="0 0 180 64" fill="none" stroke="#E0A83A">
            <path d="M14 54 C46 58 134 58 166 54 L154 38 C126 44 54 44 26 38 Z" stroke-width="1.4" />
            <path d="M30 34 C58 40 122 40 150 34 L140 20 C116 26 64 26 40 20 Z" stroke-width="1.3" />
            <path d="M50 18 C70 22 110 22 130 18 L120 7 C102 12 78 12 60 7 Z" stroke-width="1.2" />
        </svg>
    @elseif ($themeKey === 'adat-aceh')
        <!-- Semburat Kasab Emas di atas beludru zamrud -->
        <div class="absolute left-1/2 -top-24 h-72 w-72 -translate-x-1/2 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #DFB448 0%, transparent 70%);"></div>
        <!-- Ornamen Filigran Pinto Aceh di puncak -->
        <svg class="absolute left-1/2 top-2 h-20 w-40 -translate-x-1/2 opacity-25" viewBox="0 0 160 80" fill="none" stroke="#DFB448">
            <path d="M20 72 C24 34 48 12 80 8 C112 12 136 34 140 72" stroke-width="1.5" />
            <path d="M36 72 C40 42 56 24 80 20 C104 24 120 42 124 72" stroke-width="1.2" stroke-dasharray="3 2" />
            <path d="M62 42 C68 30 92 30 98 42 C92 54 68 54 62 42 Z" stroke-width="1.2" />
            <circle cx="80" cy="42" r="3" fill="#DFB448" />
        </svg>
        <!-- Kelopak Bungong Jeumpa sudut -->
        <svg class="absolute left-3 top-3 h-14 w-14 opacity-30" viewBox="0 0 60 60" fill="none" stroke="#DFB448">
            <path d="M30 8 C36 18 36 28 30 34 C24 28 24 18 30 8 Z" stroke-width="1.2" />
            <path d="M8 30 C18 24 28 24 34 30 C28 36 18 36 8 30 Z" stroke-width="1.2" />
            <circle cx="30" cy="30" r="3" fill="#C23B3B" stroke="#DFB448" stroke-width="1" />
        </svg>
        <svg class="absolute right-3 top-3 h-14 w-14 -scale-x-100 opacity-30" viewBox="0 0 60 60" fill="none" stroke="#DFB448">
            <path d="M30 8 C36 18 36 28 30 34 C24 28 24 18 30 8 Z" stroke-width="1.2" />
            <path d="M8 30 C18 24 28 24 34 30 C28 36 18 36 8 30 Z" stroke-width="1.2" />
            <circle cx="30" cy="30" r="3" fill="#C23B3B" stroke="#DFB448" stroke-width="1" />
        </svg>
        <!-- Pita Pucok Reubong emas bawah -->
        <svg class="absolute inset-x-0 bottom-0 h-4 w-full opacity-45" preserveAspectRatio="none" viewBox="0 0 240 16">
            <defs>
                <pattern id="snap-reubong-aceh" width="20" height="16" patternUnits="userSpaceOnUse">
                    <path d="M0 16 L10 2 L20 16" fill="none" stroke="#DFB448" stroke-width="1.3" />
                    <path d="M5 16 L10 8 L15 16" fill="#C23B3B" opacity="0.65" />
                </pattern>
            </defs>
            <rect width="240" height="16" fill="url(#snap-reubong-aceh)" />
        </svg>
    @elseif ($themeKey === 'simple-geometric')
        <svg class="absolute -right-8 -top-8 h-40 w-40 opacity-15" viewBox="0 0 160 160" fill="none" stroke="currentColor" style="color: var(--accent-color);">
            <circle cx="80" cy="80" r="64" stroke-width="1.5" />
            <rect x="46" y="46" width="68" height="68" transform="rotate(45 80 80)" stroke-width="1.2" />
        </svg>
        <svg class="absolute -bottom-10 -left-10 h-44 w-44 opacity-15" viewBox="0 0 160 160" fill="none" stroke="currentColor" style="color: var(--accent-color);">
            <rect x="24" y="24" width="112" height="112" rx="16" stroke-width="1.5" />
            <line x1="24" y1="80" x2="136" y2="80" stroke-width="1" stroke-dasharray="4 4" />
            <line x1="80" y1="24" x2="80" y2="136" stroke-width="1" stroke-dasharray="4 4" />
        </svg>
    @elseif ($themeKey === 'random-geometric')
        <!-- Komposisi geometris acak bergaya playful modern -->
        <svg class="absolute inset-0 h-full w-full opacity-45" viewBox="0 0 360 640" preserveAspectRatio="xMidYMid slice" fill="none">
            <!-- Setengah lingkaran terracotta -->
            <path d="M-10 70 A48 48 0 0 1 86 70 Z" fill="#D95D39" opacity="0.22" transform="rotate(-18 38 70)" />
            <!-- Segitiga mustard -->
            <polygon points="310,34 348,96 278,92" fill="#E9B44C" opacity="0.32" />
            <!-- Lingkaran teal lembut -->
            <circle cx="322" cy="215" r="24" fill="#3D9991" opacity="0.22" />
            <!-- Outline diamond charcoal -->
            <rect x="24" y="250" width="28" height="28" transform="rotate(35 38 264)" stroke="#1F2421" stroke-width="2" opacity="0.2" />
            <!-- Kapsul miring -->
            <rect x="268" y="455" width="76" height="24" rx="12" transform="rotate(-24 306 467)" fill="#D95D39" opacity="0.2" />
            <!-- Lingkaran outline kuning & titik -->
            <circle cx="52" cy="540" r="34" stroke="#E9B44C" stroke-width="3" opacity="0.35" />
            <circle cx="96" cy="572" r="9" fill="#3D9991" opacity="0.32" />
            <circle cx="295" cy="560" r="14" fill="#2B4162" opacity="0.18" />
            <polygon points="46,162 66,174 44,188" fill="#2B4162" opacity="0.18" />
        </svg>
    @endif
</div>
