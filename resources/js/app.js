
import Alpine from 'alpinejs';

/*
|--------------------------------------------------------------------------
| Gallery Preview
|--------------------------------------------------------------------------
*/

Alpine.data('galleryPreview', (items) => ({
    items,
    activeIndex: null,

    getOverviewStyle(index) {
        const position = index - (this.items.length - 1) / 2;
        const distance = Math.abs(position);
        const scale = Math.max(
            0.72,
            1 - (Math.max(0, 3.5 - distance) * 0.075)
        );

        return [
            `transform: perspective(900px) rotateY(${position * -5}deg) scale(${scale})`,
            `z-index: ${Math.round(10 + distance)}`,
        ].join(';');
    },

    getDetailPosition(index) {
        const total = this.items.length;
        let position = index - this.activeIndex;

        if (position > total / 2) position -= total;
        if (position < -total / 2) position += total;

        return position;
    },

    getDetailStyle(index) {
        const position = this.getDetailPosition(index);

        const layouts = {
            '-4': { left: 7, width: 12, angle: -70, depth: -350, z: 5 },
            '-3': { left: 17, width: 15, angle: -65, depth: -280, z: 8 },
            '-2': { left: 28, width: 18, angle: -60, depth: -200, z: 12 },
            '-1': { left: 40, width: 22, angle: -55, depth: -120, z: 20 },
            '1': { left: 60, width: 22, angle: 55, depth: -120, z: 20 },
            '2': { left: 72, width: 18, angle: 60, depth: -200, z: 12 },
            '3': { left: 83, width: 15, angle: 65, depth: -280, z: 8 },
        };

        if (position === 0) {
            return [
                'left: 50%',
                'width: 34%',
                'height: 82%',
                'transform: translate(-50%, -50%) rotateY(0deg)',
                'filter: brightness(1)',
                'opacity: 1',
                'z-index: 30',
                'pointer-events: auto',
            ].join(';');
        }

        const layout = layouts[String(position)];

        if (!layout) {
            return 'opacity: 0; pointer-events: none;';
        }

        return [
            `left: ${layout.left}%`,
            `width: ${layout.width}%`,
            'height: 82%',
            `transform: translate(-50%, -50%) translateZ(${layout.depth}px) rotateY(${layout.angle}deg)`,
            'filter: brightness(0.65)',
            'opacity: 1',
            `z-index: ${layout.z}`,
            'pointer-events: auto',
            'cursor: pointer',
        ].join(';');
    },

    select(index) {
        this.activeIndex = index;
    },

    backToGallery() {
        this.activeIndex = null;
    },

    next() {
        this.activeIndex = (this.activeIndex + 1) % this.items.length;
    },

    previous() {
        this.activeIndex = (
            this.activeIndex - 1 + this.items.length
        ) % this.items.length;
    },
}));

/*
|--------------------------------------------------------------------------
| Hero Title
|--------------------------------------------------------------------------
| Baris pertama menggunakan warna pertama.
| Baris kedua dan seterusnya menggunakan warna kedua.
*/

Alpine.data('heroTitle', (title, firstColor, secondColor) => ({
    title,
    firstColor,
    secondColor,
    lines: [],
    observer: null,

    init() {
        this.$nextTick(() => {
            this.calculateLines();

            this.observer = new ResizeObserver(() => {
                this.calculateLines();
            });

            this.observer.observe(this.$el);

            document.fonts.ready.then(() => {
                if (this.$el.isConnected) {
                    this.calculateLines();
                }
            });
        });
    },

    calculateLines() {
        const element = this.$el;
        if (!element) return;

        const width = element.clientWidth;
        if (!width) return;

        const style = window.getComputedStyle(element);
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        if (!context) return;

        context.font = style.font;

        const letterSpacing = parseFloat(style.letterSpacing) || 0;
        const words = this.title.trim().split(/\s+/);

        const result = [];
        let currentLine = '';

        words.forEach((word) => {
            const candidate = currentLine
                ? `${currentLine} ${word}`
                : word;

            const measuredWidth =
                context.measureText(candidate).width +
                Math.max(0, candidate.length - 1) * letterSpacing;

            if (measuredWidth > width && currentLine) {
                result.push(currentLine);
                currentLine = word;
            } else {
                currentLine = candidate;
            }
        });

        if (currentLine) {
            result.push(currentLine);
        }

        this.lines = result;
    },

    destroy() {
        this.observer?.disconnect();
    },
}));

/*
|--------------------------------------------------------------------------
| Hero Title Settings
|--------------------------------------------------------------------------
| Pengaturan ukuran, perataan, dua warna, dan pemilihan warna kata.
| Komponen ini digunakan kembali pada halaman CMS yang membutuhkan
| pengaturan styling judul Hero.
*/

Alpine.data('heroTitleSettings', (config) => ({
    titleInputId: config.titleInputId,

    colorFirst: config.firstColor,
    colorSecond: config.secondColor,

    segments: Array.isArray(config.segments)
        ? config.segments
        : (() => {
            try {
                return JSON.parse(config.segments || '[]');
            } catch {
                return [];
            }
        })(),

    colors: [
        '#FFFFFF',
        '#000000',
        '#1F2937',
        '#374151',
        '#6B7280',
        '#18366F',
        '#2563EB',
        '#0EA5E9',
        '#16A34A',
        '#EAB308',
        '#EA580C',
        '#DC2626',
        '#9333EA',
        '#EC4899',
    ],

    openFirst: false,
    openSecond: false,

    selectedStart: 0,
    selectedEnd: 0,
    selectedText: '',

    selectionHandler: null,

    init() {
        this.selectionHandler = () => {
            this.captureSelection();
        };

        document.addEventListener(
            'selectionchange',
            this.selectionHandler
        );
    },

    captureSelection() {
        const input = document.getElementById(this.titleInputId);

        if (!input || document.activeElement !== input) {
            return;
        }

        const start = input.selectionStart;
        const end = input.selectionEnd;

        if (start === null || end === null) {
            return;
        }

        this.selectedStart = start;
        this.selectedEnd = end;

        this.selectedText = start === end
            ? ''
            : input.value.substring(start, end);
    },

    applyColor(colorType) {
        const input = document.getElementById(this.titleInputId);

        if (!input || this.selectedStart === this.selectedEnd) {
            return;
        }

        const start = this.selectedStart;
        const end = this.selectedEnd;

        const updated = [];

        this.segments.forEach((segment) => {
            if (segment.end <= start || segment.start >= end) {
                updated.push(segment);
                return;
            }

            if (segment.start < start) {
                updated.push({
                    start: segment.start,
                    end: start,
                    color: segment.color,
                });
            }

            if (segment.end > end) {
                updated.push({
                    start: end,
                    end: segment.end,
                    color: segment.color,
                });
            }
        });

        updated.push({
            start,
            end,
            color: colorType,
        });

        updated.sort((a, b) => a.start - b.start);

        const merged = [];

        updated.forEach((segment) => {
            const previous = merged[merged.length - 1];

            if (
                previous &&
                previous.end === segment.start &&
                previous.color === segment.color
            ) {
                previous.end = segment.end;
            } else {
                merged.push({ ...segment });
            }
        });

        this.segments = merged;
    },

    removeFormatting() {
        this.segments = [];
        this.selectedStart = 0;
        this.selectedEnd = 0;
        this.selectedText = '';
    },

    destroy() {
        if (this.selectionHandler) {
            document.removeEventListener(
                'selectionchange',
                this.selectionHandler
            );
        }
    },
}));

/*
|--------------------------------------------------------------------------
| Alpine Initialization
|--------------------------------------------------------------------------
*/

window.Alpine = Alpine;

Alpine.start();
