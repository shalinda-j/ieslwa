@props([
    'target' => 'description',   {{-- id of the textarea/input to fill --}}
    'label' => 'Auto-fill from document',
    'accept' => 'image/*,application/pdf',
    'mode' => 'append',          {{-- 'append' adds extracted text below existing; 'replace' overwrites --}}
])

{{--
    Browser-side OCR using Tesseract.js + PDF.js. Zero external API calls
    after the libraries themselves load from CDN (cached by browser).

    Usage:
      <x-ocr-uploader target="description" label="Auto-fill from PDF/image" />

    On click "Extract":
      1. Loads Tesseract.js + PDF.js (only first time)
      2. Image: feeds directly to Tesseract
      3. PDF: PDF.js rasterizes each page to canvas, Tesseract OCRs each canvas
      4. Concatenates text and inserts into <textarea id="{target}">

    All processing is local. No file leaves the browser.
--}}
<div class="ocr-uploader mt-3 border border-dashed border-brand-200 rounded-xl p-4 bg-brand-50/30"
     x-data="ocrUploader({ target: '{{ $target }}', mode: '{{ $mode }}' })"
     x-cloak>

    <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-lg bg-brand-100 text-brand-600 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-magic-wand-sparkles" aria-hidden="true"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-slate-800">{{ $label }}</p>
            <p class="text-xs text-slate-500 mt-0.5">
                Upload a photo, scan, or PDF — text is extracted in your browser. Nothing is sent to a server.
            </p>

            {{-- File picker --}}
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <label class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50 cursor-pointer transition">
                    <i class="fas fa-file-upload text-slate-500" aria-hidden="true"></i>
                    <span x-text="filename || 'Choose file'"></span>
                    <input type="file"
                           accept="{{ $accept }}"
                           class="sr-only"
                           x-ref="fileInput"
                           @change="fileChosen($event)">
                </label>

                <button type="button"
                        @click="extract()"
                        :disabled="!file || busy"
                        class="inline-flex items-center gap-2 px-4 py-1.5 bg-brand-600 hover:bg-brand-700 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    <i class="fas fa-wand-magic-sparkles" :class="{ 'animate-pulse': busy }" aria-hidden="true"></i>
                    <span x-text="busy ? 'Extracting…' : 'Extract text'"></span>
                </button>

                <button type="button"
                        x-show="file && !busy"
                        @click="reset()"
                        class="text-xs text-slate-500 hover:text-red-600 px-2">
                    <i class="fas fa-times" aria-hidden="true"></i>
                    Clear
                </button>
            </div>

            {{-- Progress --}}
            <div x-show="busy" x-transition class="mt-3" x-cloak>
                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-brand-500 to-accent-500 h-full transition-all duration-300"
                         :style="`width: ${progress}%`"></div>
                </div>
                <p class="text-xs text-slate-500 mt-1.5" x-text="statusText"></p>
            </div>

            {{-- Result preview --}}
            <div x-show="extractedText && !busy" x-transition class="mt-3" x-cloak>
                <div class="bg-white border border-slate-200 rounded-lg p-3 max-h-32 overflow-y-auto">
                    <p class="text-xs text-slate-500 font-semibold mb-1">Extracted text preview:</p>
                    <p class="text-xs text-slate-700 whitespace-pre-wrap" x-text="extractedText.substring(0, 400) + (extractedText.length > 400 ? '…' : '')"></p>
                </div>
                <p class="text-xs text-emerald-700 mt-1.5 flex items-center gap-1">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span x-text="`Inserted ${extractedText.length} characters into the ${mode === 'append' ? 'description' : 'field'}.`"></span>
                </p>
            </div>

            {{-- Error --}}
            <div x-show="error" x-transition class="mt-3 bg-red-50 border border-red-200 rounded-lg p-3" x-cloak>
                <p class="text-xs text-red-700 flex items-center gap-1.5">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <span x-text="error"></span>
                </p>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
/**
 * Browser-side OCR component (Tesseract.js v5 + PDF.js v4).
 * Both libraries are pure WebAssembly — they run entirely in the browser tab
 * after first download. No external API is contacted after the libraries load.
 */
window.ocrUploader = function ({ target, mode }) {
    return {
        file: null,
        filename: '',
        busy: false,
        progress: 0,
        statusText: '',
        extractedText: '',
        error: '',
        mode,

        fileChosen(e) {
            const f = e.target.files[0];
            if (!f) return;
            this.file = f;
            this.filename = f.name.length > 32 ? f.name.slice(0, 30) + '…' : f.name;
            this.extractedText = '';
            this.error = '';
        },

        reset() {
            this.file = null;
            this.filename = '';
            this.extractedText = '';
            this.error = '';
            this.progress = 0;
            this.statusText = '';
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        },

        async loadTesseract() {
            if (window.Tesseract) return window.Tesseract;
            this.statusText = 'Loading OCR engine (one-time, ~3 MB)…';
            await this._loadScript('https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js');
            return window.Tesseract;
        },

        async loadPdfJs() {
            if (window.pdfjsLib) return window.pdfjsLib;
            this.statusText = 'Loading PDF engine…';
            await this._loadScript('https://cdn.jsdelivr.net/npm/pdfjs-dist@4/build/pdf.min.mjs', true);
            window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4/build/pdf.worker.min.mjs';
            return window.pdfjsLib;
        },

        _loadScript(src, isModule = false) {
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = src;
                if (isModule) s.type = 'module';
                s.onload = resolve;
                s.onerror = () => reject(new Error('Could not load ' + src));
                document.head.appendChild(s);
            });
        },

        async extract() {
            if (!this.file || this.busy) return;
            this.busy = true;
            this.progress = 0;
            this.error = '';
            this.extractedText = '';
            this.statusText = 'Preparing…';

            try {
                const isPdf = this.file.type === 'application/pdf' || this.file.name.toLowerCase().endsWith('.pdf');

                if (isPdf) {
                    const text = await this._ocrPdf(this.file);
                    this._insertText(text);
                } else {
                    const text = await this._ocrImage(this.file);
                    this._insertText(text);
                }

                this.progress = 100;
                this.statusText = 'Done.';
            } catch (e) {
                console.error('OCR failed:', e);
                this.error = e.message || 'Could not extract text. Try a clearer image or a text-based PDF.';
            } finally {
                this.busy = false;
            }
        },

        async _ocrImage(file) {
            const Tesseract = await this.loadTesseract();
            this.statusText = 'Reading image…';

            const result = await Tesseract.recognize(file, 'eng', {
                logger: (m) => {
                    if (m.status === 'recognizing text') {
                        this.progress = Math.round(m.progress * 100);
                        this.statusText = `Recognising text… ${this.progress}%`;
                    } else if (m.status) {
                        this.statusText = m.status.charAt(0).toUpperCase() + m.status.slice(1).replace(/_/g, ' ');
                    }
                },
            });

            return (result.data.text || '').trim();
        },

        async _ocrPdf(file) {
            const pdfjsLib = await this.loadPdfJs();
            const Tesseract = await this.loadTesseract();

            const buf = await file.arrayBuffer();
            const pdf = await pdfjsLib.getDocument({ data: buf }).promise;
            const maxPages = Math.min(pdf.numPages, 10);  // safety cap

            let combined = '';

            for (let i = 1; i <= maxPages; i++) {
                this.statusText = `Reading PDF page ${i} of ${maxPages}…`;
                const page = await pdf.getPage(i);

                // Try to get embedded text first (text-based PDF)
                const textContent = await page.getTextContent();
                const embedded = textContent.items.map(it => it.str).join(' ').trim();

                if (embedded.length > 50) {
                    combined += embedded + '\n\n';
                    this.progress = Math.round((i / maxPages) * 100);
                    continue;
                }

                // Otherwise rasterize + OCR (image-based / scanned PDF)
                const viewport = page.getViewport({ scale: 2.0 });
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: ctx, viewport }).promise;

                const result = await Tesseract.recognize(canvas, 'eng', {
                    logger: (m) => {
                        if (m.status === 'recognizing text') {
                            const pageContribution = (m.progress / maxPages) * 100;
                            const completedPagesContribution = ((i - 1) / maxPages) * 100;
                            this.progress = Math.round(completedPagesContribution + pageContribution);
                        }
                    },
                });

                combined += (result.data.text || '').trim() + '\n\n';
            }

            if (pdf.numPages > maxPages) {
                combined += `\n[Note: only first ${maxPages} of ${pdf.numPages} pages were processed.]\n`;
            }

            return combined.trim();
        },

        _insertText(text) {
            if (!text) {
                this.error = 'No readable text was found in that file.';
                return;
            }

            const cleaned = this._normalise(text);
            const el = document.getElementById(target);

            if (!el) {
                this.error = `Target field "#${target}" not found on this page.`;
                return;
            }

            if (this.mode === 'replace' || !el.value) {
                el.value = cleaned;
            } else {
                const sep = el.value.endsWith('\n') ? '' : '\n\n';
                el.value = el.value + sep + cleaned;
            }

            // Trigger input/change events so any character counters or Alpine listeners react
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));

            // Briefly highlight the target
            el.style.transition = 'box-shadow 0.6s ease';
            el.style.boxShadow = '0 0 0 4px rgba(35, 105, 230, 0.25)';
            setTimeout(() => { el.style.boxShadow = ''; }, 1200);

            this.extractedText = cleaned;
        },

        _normalise(text) {
            return text
                .replace(/\r\n/g, '\n')
                .replace(/[ \t]+/g, ' ')                    // collapse runs of spaces/tabs
                .replace(/\n{3,}/g, '\n\n')                  // collapse 3+ newlines to 2
                .replace(/^[ \t]+|[ \t]+$/gm, '')             // trim each line
                .trim();
        },
    };
};
</script>
@endpush
@endonce
