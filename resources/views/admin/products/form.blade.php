@extends('layouts.admin')

@section('pagetitle', $title)

@section('content')
    <div class="max-w-3xl">
        <p class="micro-label">Peralatan</p>
        <h2 class="display-md mt-1 text-xl">{{ $title }}</h2>

        <form
            method="POST"
            action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-5 rounded-2xl border border-vapor-200 bg-white p-6"
        >
            @csrf
            @if ($product) @method('PUT') @endif

            <div>
                <label for="name" class="label">Nama peralatan</label>
                <input type="text" id="name" name="name" class="input" value="{{ old('name', $product?->name) }}" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="label">Kategori</label>
                    <select id="category_id" name="category_id" class="input" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="daily_price" class="label">Harga sewa/hari (Rp)</label>
                    <input type="number" id="daily_price" name="daily_price" class="input tabular" value="{{ old('daily_price', $product?->daily_price) }}" min="0" step="1000" required>
                    @error('daily_price')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <p class="label">Tag aktivitas</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($activities as $activity)
                        <label class="pill !cursor-pointer" @class(['pill-active' => in_array($activity->id, old('activity_ids', $product?->activities->pluck('id')->toArray() ?? []))])>
                            <input
                                type="checkbox"
                                name="activity_ids[]"
                                value="{{ $activity->id }}"
                                class="sr-only"
                                @checked(in_array($activity->id, old('activity_ids', $product?->activities->pluck('id')->toArray() ?? [])))
                            >
                            {{ $activity->name }}
                        </label>
                    @endforeach
                </div>
                @error('activity_ids')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="label">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="input" required>{{ old('description', $product?->description) }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <p class="label">Spesifikasi teknis</p>
                <div class="space-y-2" data-spec-list>
                    @php
                        $specs = old('specs', $product?->specs ?? []);
                        if (empty($specs)) {
                            $specs = [['label' => '', 'value' => ''], ['label' => '', 'value' => '']];
                        }
                    @endphp
                    @foreach ($specs as $index => $spec)
                        <div class="grid grid-cols-[1fr_1.5fr_auto] gap-2" data-spec-row>
                            <input type="text" name="specs[{{ $index }}][label]" placeholder="Label" class="input" value="{{ $spec['label'] ?? '' }}">
                            <input type="text" name="specs[{{ $index }}][value]" placeholder="Nilai" class="input" value="{{ $spec['value'] ?? '' }}">
                            <button type="button" class="btn btn-ghost btn-sm" data-spec-remove aria-label="Hapus spesifikasi">
                                <x-ui.icon name="close" size="sm"/>
                            </button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-outline btn-sm mt-2" data-spec-add>
                    <x-ui.icon name="plus" size="xs"/> Tambah spesifikasi
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="total_stock" class="label">Total stok</label>
                    <input type="number" id="total_stock" name="total_stock" class="input tabular" value="{{ old('total_stock', $product?->total_stock ?? 1) }}" min="1" required>
                    @error('total_stock')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="maintenance_stock" class="label">Stok perawatan</label>
                    <input type="number" id="maintenance_stock" name="maintenance_stock" class="input tabular" value="{{ old('maintenance_stock', $product?->maintenance_stock ?? 0) }}" min="0">
                </div>
                <div>
                    <label for="damaged_stock" class="label">Stok rusak</label>
                    <input type="number" id="damaged_stock" name="damaged_stock" class="input tabular" value="{{ old('damaged_stock', $product?->damaged_stock ?? 0) }}" min="0">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="condition_status" class="label">Kondisi</label>
                    <select id="condition_status" name="condition_status" class="input">
                        @foreach (['Excellent', 'Very Good', 'Good', 'Fair'] as $condition)
                            <option value="{{ $condition }}" @selected(old('condition_status', $product?->condition_status) === $condition)>{{ status_label($condition) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col justify-end gap-3 pb-1">
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-charcoal-900">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-forest-800" @checked(old('is_active', $product?->is_active ?? true))>
                        Aktif
                    </label>
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-charcoal-900">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded accent-forest-800" @checked(old('is_featured', $product?->is_featured ?? false))>
                        Unggulan di beranda
                    </label>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="images" class="label !mb-0">Gambar (maksimal 6, JPG/PNG/WebP). Atur 4:3 sebelum unggah.</label>
                    <span class="text-xs font-semibold tabular text-moss-500">
                        <span data-image-total>{{ $product?->images->count() ?? 0 }}</span>/6
                    </span>
                </div>
                <input
                    type="file"
                    id="images"
                    name="images[]"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="input mt-2"
                    data-image-input
                    data-existing-count="{{ $product?->images->count() ?? 0 }}"
                >
                @error('images')<p class="field-error">{{ $message }}</p>@enderror
                @error('images.*')<p class="field-error">{{ $message }}</p>@enderror

                <p class="mt-2 text-xs leading-relaxed text-moss-500">
                    File baru masuk ke antrian. Gunakan tombol Pangkas/Atur untuk membuat hasil 4:3, atau batalkan sebelum disimpan.
                </p>

                <p class="field-error mt-2 hidden" data-image-limit></p>

                <div class="mt-3 hidden gap-2 sm:grid-cols-2" data-image-queue></div>

                @if ($product?->images->isNotEmpty())
                    <div class="mt-5">
                        <p class="micro-label">Gambar tersimpan</p>
                        <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($product->images as $image)
                                <div class="relative overflow-hidden rounded-xl border border-vapor-200 bg-mist-100">
                                    <img
                                        src="{{ $image->url() }}"
                                        alt="Gambar {{ $loop->iteration }} {{ $product->name }}"
                                        class="aspect-[4/3] w-full object-cover"
                                    >
                                    @if ($loop->first)
                                        <span class="absolute left-2 top-2 rounded-full bg-forest-800 px-2.5 py-1 text-[0.625rem] font-bold uppercase tracking-wider text-white">
                                            Utama
                                        </span>
                                    @endif
                                    <button
                                        type="submit"
                                        form="delete-image-{{ $image->id }}"
                                        class="absolute bottom-2 right-2 rounded-lg bg-[#8f2f26] px-3 py-1.5 text-xs font-bold text-white shadow-card transition-colors hover:bg-[#74251e]"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex gap-3 border-t border-vapor-200 pt-5">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Batalkan</a>
                <button type="submit" class="btn btn-primary">{{ $product ? 'Simpan perubahan' : 'Buat peralatan' }}</button>
            </div>
        </form>

        @if ($product?->images->isNotEmpty())
            @foreach ($product->images as $image)
                <form
                    id="delete-image-{{ $image->id }}"
                    method="POST"
                    action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                    class="hidden"
                    onsubmit="return confirm('Hapus gambar ini?')"
                >
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>

    <div
        id="image-editor-modal"
        class="fixed inset-0 z-50 hidden"
        role="dialog"
        aria-modal="true"
        aria-labelledby="image-editor-title"
    >
        <div class="absolute inset-0 bg-alpine-950/70" data-editor-backdrop></div>
        <div class="relative flex min-h-full items-center justify-center p-3 sm:p-6">
            <div class="relative w-full max-w-3xl overflow-hidden rounded-2xl border border-vapor-200 bg-white shadow-overlay">
                <div class="flex items-start justify-between gap-4 border-b border-vapor-200 px-4 py-3 sm:px-6">
                    <div>
                        <p class="micro-label">Editor gambar</p>
                        <h2 id="image-editor-title" class="display-md mt-0.5 text-lg sm:text-xl">Pangkas &amp; atur 4:3</h2>
                    </div>
                    <button
                        type="button"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-moss-500 transition-colors hover:bg-mist-100 hover:text-charcoal-900"
                        data-editor-close
                        aria-label="Tutup editor"
                    >
                        <span aria-hidden="true" class="text-xl leading-none">&times;</span>
                    </button>
                </div>

                <div class="max-h-[calc(100dvh-1.5rem)] overflow-y-auto px-4 py-4 sm:px-6">
                    <div class="mx-auto w-full max-w-2xl overflow-hidden rounded-xl border border-vapor-200 bg-mist-100">
                        <canvas
                            id="image-editor-canvas"
                            width="1200"
                            height="900"
                            class="block aspect-[4/3] w-full touch-none select-none bg-mist-100"
                        ></canvas>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-moss-500" data-editor-hint>
                        Geser gambar untuk mengatur posisi. Gunakan slider untuk zoom 1x-3x.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="Mode editor">
                        <button type="button" class="btn btn-primary btn-sm" data-editor-mode="crop" aria-pressed="true">Pangkas</button>
                        <button type="button" class="btn btn-outline btn-sm" data-editor-mode="fit" aria-pressed="false">Fit (tanpa potong)</button>
                    </div>

                    <div class="mt-4" data-editor-crop-controls>
                        <label for="image-editor-zoom" class="label">
                            Zoom <span class="tabular text-moss-500" data-editor-zoom-label>1.0x</span>
                        </label>
                        <input
                            id="image-editor-zoom"
                            type="range"
                            min="1"
                            max="3"
                            step="0.01"
                            value="1"
                            class="w-full accent-forest-800"
                            data-editor-zoom
                        >
                    </div>

                    <div class="mt-4 hidden space-y-4" data-editor-fit-controls>
                        <div>
                            <p class="label">Warna latar</p>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    class="flex items-center gap-2 rounded-lg border-2 border-forest-800 bg-white px-3 py-2 text-xs font-semibold text-charcoal-900 transition-colors"
                                    data-editor-bg="#FFFFFF"
                                    aria-pressed="true"
                                >
                                    <span class="h-5 w-5 rounded border border-vapor-300" style="background-color: #FFFFFF"></span>
                                    Putih
                                </button>
                                <button
                                    type="button"
                                    class="flex items-center gap-2 rounded-lg border-2 border-vapor-200 bg-white px-3 py-2 text-xs font-semibold text-charcoal-900 transition-colors"
                                    data-editor-bg="#F3F5F2"
                                    aria-pressed="false"
                                >
                                    <span class="h-5 w-5 rounded border border-vapor-300" style="background-color: #F3F5F2"></span>
                                    Kabut
                                </button>
                                <button
                                    type="button"
                                    class="flex items-center gap-2 rounded-lg border-2 border-vapor-200 bg-white px-3 py-2 text-xs font-semibold text-charcoal-900 transition-colors"
                                    data-editor-bg="#1F2933"
                                    aria-pressed="false"
                                >
                                    <span class="h-5 w-5 rounded border border-vapor-300" style="background-color: #1F2933"></span>
                                    Gelap
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="image-editor-padding" class="label">
                                Padding <span class="tabular text-moss-500" data-editor-padding-label>0%</span>
                            </label>
                            <input
                                id="image-editor-padding"
                                type="range"
                                min="0"
                                max="20"
                                step="1"
                                value="0"
                                class="w-full accent-forest-800"
                                data-editor-padding
                            >
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-vapor-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-end sm:px-6">
                    <button type="button" class="btn btn-outline" data-editor-reset>Reset</button>
                    <button type="button" class="btn btn-primary" data-editor-apply>Terapkan</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="module">
            const list = document.querySelector('[data-spec-list]');
            document.querySelector('[data-spec-add]')?.addEventListener('click', () => {
                const index = list.children.length;
                const row = document.createElement('div');
                row.className = 'grid grid-cols-[1fr_1.5fr_auto] gap-2';
                row.setAttribute('data-spec-row', '');
                row.innerHTML = `
                    <input type="text" name="specs[${index}][label]" placeholder="Label" class="input">
                    <input type="text" name="specs[${index}][value]" placeholder="Nilai" class="input">
                    <button type="button" class="btn btn-ghost btn-sm" data-spec-remove aria-label="Hapus spesifikasi">×</button>
                `;
                list.appendChild(row);
            });

            list?.addEventListener('click', (event) => {
                if (event.target.closest('[data-spec-remove]')) {
                    event.target.closest('[data-spec-row]')?.remove();
                }
            });
        </script>
    @endpush

    @push('scripts')
        <script type="module">
            const imageInput = document.querySelector('[data-image-input]');
            const queueElement = document.querySelector('[data-image-queue]');
            const totalElement = document.querySelector('[data-image-total]');
            const limitElement = document.querySelector('[data-image-limit]');

            const maxImages = 6;
            const existingImageCount = imageInput ? Number(imageInput.dataset.existingCount || 0) : 0;
            const queueItems = [];

            const editorModal = document.getElementById('image-editor-modal');
            const editorCanvas = document.getElementById('image-editor-canvas');
            const editorContext = editorCanvas?.getContext('2d');
            const editorHint = document.querySelector('[data-editor-hint]');
            const editorZoomInput = document.querySelector('[data-editor-zoom]');
            const editorZoomLabel = document.querySelector('[data-editor-zoom-label]');
            const editorPaddingInput = document.querySelector('[data-editor-padding]');
            const editorPaddingLabel = document.querySelector('[data-editor-padding-label]');
            const editorCropControls = document.querySelector('[data-editor-crop-controls]');
            const editorFitControls = document.querySelector('[data-editor-fit-controls]');
            const editorModeButtons = Array.from(document.querySelectorAll('[data-editor-mode]'));
            const editorBackgroundButtons = Array.from(document.querySelectorAll('[data-editor-bg]'));
            const editorApplyButton = document.querySelector('[data-editor-apply]');

            const editorWidth = 1200;
            const editorHeight = 900;

            let editingIndex = -1;
            let editorSource = null;
            let editorMode = 'crop';
            let editorZoom = 1;
            let editorOffsetX = 0;
            let editorOffsetY = 0;
            let editorPadding = 0;
            let editorBackground = '#FFFFFF';
            let editorDrag = null;
            let editorLoadToken = 0;
            let previousBodyOverflow = '';

            function formatBytes(bytes) {
                if (!bytes) return '0 KB';
                if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} KB`;

                return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
            }

            function syncImageInput() {
                if (!imageInput) return;

                const transfer = new DataTransfer();
                queueItems.forEach((item) => transfer.items.add(item.file));
                imageInput.files = transfer.files;
            }

            function showLimitError(message) {
                if (!limitElement) return;

                limitElement.textContent = message;
                limitElement.classList.remove('hidden');
            }

            function hideLimitError() {
                limitElement?.classList.add('hidden');
            }

            function updateImageCount() {
                if (totalElement) {
                    totalElement.textContent = String(existingImageCount + queueItems.length);
                }
            }

            function renderQueue() {
                if (!queueElement) return;

                queueElement.replaceChildren();
                queueElement.classList.toggle('hidden', queueItems.length === 0);
                queueElement.classList.toggle('grid', queueItems.length > 0);

                queueItems.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'flex flex-wrap items-center gap-3 rounded-xl border border-vapor-200 bg-mist-50 p-2.5';

                    const previewWrap = document.createElement('div');
                    previewWrap.className = 'relative shrink-0';

                    const preview = document.createElement('img');
                    preview.src = item.previewUrl;
                    preview.alt = '';
                    preview.className = 'h-16 w-20 rounded-lg border border-vapor-200 bg-white object-contain';
                    previewWrap.append(preview);

                    if (existingImageCount === 0 && index === 0) {
                        const primaryBadge = document.createElement('span');
                        primaryBadge.className = 'absolute left-1 top-1 rounded-full bg-forest-800 px-2 py-0.5 text-[0.5625rem] font-bold uppercase tracking-wider text-white';
                        primaryBadge.textContent = 'Utama';
                        previewWrap.append(primaryBadge);
                    }

                    const meta = document.createElement('div');
                    meta.className = 'min-w-0 flex-1';

                    const name = document.createElement('p');
                    name.className = 'truncate text-sm font-semibold text-charcoal-900';
                    name.textContent = item.file.name;

                    const info = document.createElement('p');
                    info.className = 'mt-0.5 text-xs text-moss-500';
                    info.textContent = `${formatBytes(item.file.size)} - ${item.edited ? 'Sudah diatur 4:3' : 'Belum diatur'}`;

                    meta.append(name, info);

                    const actions = document.createElement('div');
                    actions.className = 'flex w-full gap-2 sm:w-auto';

                    const editButton = document.createElement('button');
                    editButton.type = 'button';
                    editButton.className = 'btn btn-outline btn-sm flex-1 sm:flex-none';
                    editButton.textContent = 'Pangkas/Atur';
                    editButton.addEventListener('click', () => openEditor(index));

                    const cancelButton = document.createElement('button');
                    cancelButton.type = 'button';
                    cancelButton.className = 'btn btn-ghost btn-sm';
                    cancelButton.textContent = 'Batal';
                    cancelButton.addEventListener('click', () => removeQueueItem(index));

                    actions.append(editButton, cancelButton);
                    row.append(previewWrap, meta, actions);
                    queueElement.append(row);
                });

                updateImageCount();
            }

            function removeQueueItem(index) {
                const [removed] = queueItems.splice(index, 1);

                if (removed) {
                    URL.revokeObjectURL(removed.previewUrl);
                }

                syncImageInput();
                renderQueue();
                hideLimitError();
            }

            imageInput?.addEventListener('change', () => {
                const allFiles = Array.from(imageInput.files ?? []);
                const imageFiles = allFiles.filter((file) => file.type.startsWith('image/'));

                if (imageFiles.length !== allFiles.length) {
                    showLimitError('Hanya file gambar JPG, PNG, atau WebP yang didukung.');
                }

                const remaining = Math.max(0, maxImages - existingImageCount - queueItems.length);

                if (remaining === 0) {
                    showLimitError(`Total gambar maksimal ${maxImages}. Hapus gambar lama atau batalkan salah satu antrian.`);
                    imageInput.value = '';
                    syncImageInput();

                    return;
                }

                const acceptedFiles = imageFiles.slice(0, remaining);

                if (imageFiles.length > remaining) {
                    showLimitError(`Maksimal total ${maxImages} gambar. ${imageFiles.length - remaining} file terakhir tidak ditambahkan.`);
                } else if (imageFiles.length === allFiles.length) {
                    hideLimitError();
                }

                acceptedFiles.forEach((file) => {
                    queueItems.push({
                        file,
                        previewUrl: URL.createObjectURL(file),
                        edited: false,
                    });
                });

                imageInput.value = '';
                syncImageInput();
                renderQueue();
            });

            window.addEventListener('beforeunload', () => {
                queueItems.forEach((item) => URL.revokeObjectURL(item.previewUrl));
            });

            function getCropMetrics() {
                if (!editorSource) {
                    return { scale: 1, width: 0, height: 0, maxX: 0, maxY: 0 };
                }

                const baseScale = Math.max(
                    editorWidth / editorSource.width,
                    editorHeight / editorSource.height
                );
                const scale = baseScale * editorZoom;
                const width = editorSource.width * scale;
                const height = editorSource.height * scale;

                return {
                    scale,
                    width,
                    height,
                    maxX: Math.max(0, (width - editorWidth) / 2),
                    maxY: Math.max(0, (height - editorHeight) / 2),
                };
            }

            function clampCropOffsets() {
                const metrics = getCropMetrics();

                editorOffsetX = Math.min(metrics.maxX, Math.max(-metrics.maxX, editorOffsetX));
                editorOffsetY = Math.min(metrics.maxY, Math.max(-metrics.maxY, editorOffsetY));
            }

            function drawEditor() {
                if (!editorContext || !editorCanvas) return;

                const ctx = editorContext;
                const W = editorWidth;
                const H = editorHeight;

                ctx.clearRect(0, 0, W, H);

                if (!editorSource) {
                    ctx.fillStyle = '#EEF3F0';
                    ctx.fillRect(0, 0, W, H);

                    return;
                }

                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';

                if (editorMode === 'crop') {
                    clampCropOffsets();
                    const metrics = getCropMetrics();
                    const x = W / 2 + editorOffsetX - metrics.width / 2;
                    const y = H / 2 + editorOffsetY - metrics.height / 2;

                    ctx.fillStyle = '#EEF3F0';
                    ctx.fillRect(0, 0, W, H);
                    ctx.drawImage(editorSource.image, x, y, metrics.width, metrics.height);

                    return;
                }

                ctx.fillStyle = editorBackground;
                ctx.fillRect(0, 0, W, H);

                const paddingPx = (editorPadding / 100) * Math.min(W, H) * 0.5;
                const availableWidth = W - paddingPx * 2;
                const availableHeight = H - paddingPx * 2;
                const scale = Math.min(
                    availableWidth / editorSource.width,
                    availableHeight / editorSource.height
                );
                const width = editorSource.width * scale;
                const height = editorSource.height * scale;
                const x = (W - width) / 2;
                const y = (H - height) / 2;

                ctx.drawImage(editorSource.image, x, y, width, height);
            }

            function syncEditorControls() {
                if (editorZoomInput) editorZoomInput.value = String(editorZoom);
                if (editorZoomLabel) editorZoomLabel.textContent = `${editorZoom.toFixed(1)}×`;
                if (editorPaddingInput) editorPaddingInput.value = String(editorPadding);
                if (editorPaddingLabel) editorPaddingLabel.textContent = `${editorPadding}%`;

                editorCropControls?.classList.toggle('hidden', editorMode !== 'crop');
                editorFitControls?.classList.toggle('hidden', editorMode !== 'fit');

                editorModeButtons.forEach((button) => {
                    const active = button.dataset.editorMode === editorMode;

                    button.classList.toggle('btn-primary', active);
                    button.classList.toggle('btn-outline', !active);
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                editorBackgroundButtons.forEach((button) => {
                    const active = button.dataset.editorBg === editorBackground;

                    button.classList.toggle('border-forest-800', active);
                    button.classList.toggle('border-vapor-200', !active);
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                if (editorHint) {
                    editorHint.textContent = editorMode === 'crop'
                        ? 'Geser gambar untuk mengatur posisi. Gunakan slider untuk zoom 1x-3x.'
                        : 'Seluruh gambar ditampilkan tanpa terpotong. Pilih warna latar dan padding.';
                }

                if (editorCanvas) {
                    editorCanvas.style.cursor = editorMode === 'crop' ? 'grab' : 'default';
                }
            }

            function resetEditorControls() {
                editorZoom = 1;
                editorOffsetX = 0;
                editorOffsetY = 0;
                editorPadding = 0;
                editorBackground = '#FFFFFF';
                editorDrag = null;
                syncEditorControls();
            }

            function setEditorMode(nextMode) {
                if (editorMode === nextMode) return;

                editorMode = nextMode;
                editorDrag = null;
                syncEditorControls();
                drawEditor();
            }

            function openEditor(index) {
                const item = queueItems[index];

                if (!item || !editorModal) return;

                editingIndex = index;
                const token = ++editorLoadToken;
                const image = new Image();
                image.decoding = 'async';

                image.onload = () => {
                    if (token !== editorLoadToken) return;

                    editorSource = {
                        image,
                        width: image.naturalWidth || image.width,
                        height: image.naturalHeight || image.height,
                    };
                    editorMode = 'crop';
                    resetEditorControls();
                    drawEditor();

                    previousBodyOverflow = document.body.style.overflow;
                    document.body.style.overflow = 'hidden';
                    editorModal.classList.remove('hidden');
                    document.querySelector('[data-editor-close]')?.focus();
                };

                image.onerror = () => {
                    if (token !== editorLoadToken) return;

                    showLimitError('Gambar tidak dapat diproses. Coba pilih file lain.');
                };

                image.src = item.previewUrl;
            }

            function closeEditor() {
                if (!editorModal) return;

                editorLoadToken += 1;
                editorModal.classList.add('hidden');
                document.body.style.overflow = previousBodyOverflow;
                editorDrag = null;
                editingIndex = -1;
                editorSource = null;
            }

            function exportEditorCanvas() {
                return new Promise((resolve, reject) => {
                    if (!editorCanvas) {
                        reject(new Error('Canvas tidak tersedia.'));

                        return;
                    }

                    editorCanvas.toBlob((webpBlob) => {
                        if (webpBlob && webpBlob.type === 'image/webp') {
                            resolve({ blob: webpBlob, extension: 'webp', mime: 'image/webp' });

                            return;
                        }

                        editorCanvas.toBlob((jpegBlob) => {
                            if (jpegBlob) {
                                resolve({ blob: jpegBlob, extension: 'jpg', mime: 'image/jpeg' });
                            } else {
                                reject(new Error('Gagal mengekspor gambar.'));
                            }
                        }, 'image/jpeg', 0.9);
                    }, 'image/webp', 0.9);
                });
            }

            async function applyEditor() {
                if (!editorSource || editingIndex < 0 || editingIndex >= queueItems.length) return;

                if (editorApplyButton) editorApplyButton.disabled = true;

                try {
                    drawEditor();
                    const result = await exportEditorCanvas();
                    const currentItem = queueItems[editingIndex];
                    const targetIndex = editingIndex;
                    const baseName = currentItem.file.name.replace(/\.[^.]+$/, '').trim() || 'gambar';
                    const newFile = new File([result.blob], `${baseName}.${result.extension}`, {
                        type: result.mime,
                        lastModified: Date.now(),
                    });

                    URL.revokeObjectURL(currentItem.previewUrl);
                    queueItems[targetIndex] = {
                        file: newFile,
                        previewUrl: URL.createObjectURL(newFile),
                        edited: true,
                    };

                    syncImageInput();
                    renderQueue();
                    hideLimitError();
                    closeEditor();
                } catch (error) {
                    showLimitError('Gagal memproses gambar. Coba lagi.');
                } finally {
                    if (editorApplyButton) editorApplyButton.disabled = false;
                }
            }

            editorModeButtons.forEach((button) => {
                button.addEventListener('click', () => setEditorMode(button.dataset.editorMode || 'crop'));
            });

            editorBackgroundButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    editorBackground = button.dataset.editorBg || '#FFFFFF';
                    syncEditorControls();
                    drawEditor();
                });
            });

            editorZoomInput?.addEventListener('input', () => {
                const nextZoom = Math.min(3, Math.max(1, Number(editorZoomInput.value) || 1));

                if (editorMode === 'crop' && editorZoom > 0) {
                    const ratio = nextZoom / editorZoom;
                    editorOffsetX *= ratio;
                    editorOffsetY *= ratio;
                }

                editorZoom = nextZoom;
                clampCropOffsets();
                syncEditorControls();
                drawEditor();
            });

            editorPaddingInput?.addEventListener('input', () => {
                editorPadding = Math.min(20, Math.max(0, Number(editorPaddingInput.value) || 0));
                syncEditorControls();
                drawEditor();
            });

            document.querySelector('[data-editor-reset]')?.addEventListener('click', () => {
                resetEditorControls();
                drawEditor();
            });

            editorApplyButton?.addEventListener('click', applyEditor);
            document.querySelector('[data-editor-close]')?.addEventListener('click', closeEditor);
            document.querySelector('[data-editor-backdrop]')?.addEventListener('click', closeEditor);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && editorModal && !editorModal.classList.contains('hidden')) {
                    event.preventDefault();
                    closeEditor();
                }
            });

            editorCanvas?.addEventListener('pointerdown', (event) => {
                if (editorMode !== 'crop' || !editorSource) return;
                if (event.pointerType === 'mouse' && event.button !== 0) return;

                event.preventDefault();
                const rect = editorCanvas.getBoundingClientRect();
                editorDrag = {
                    pointerId: event.pointerId,
                    x: event.clientX,
                    y: event.clientY,
                    scaleX: editorWidth / Math.max(1, rect.width),
                    scaleY: editorHeight / Math.max(1, rect.height),
                };
                editorCanvas.setPointerCapture?.(event.pointerId);
                editorCanvas.style.cursor = 'grabbing';
            });

            editorCanvas?.addEventListener('pointermove', (event) => {
                if (!editorDrag || event.pointerId !== editorDrag.pointerId || editorMode !== 'crop') return;

                editorOffsetX += (event.clientX - editorDrag.x) * editorDrag.scaleX;
                editorOffsetY += (event.clientY - editorDrag.y) * editorDrag.scaleY;
                editorDrag.x = event.clientX;
                editorDrag.y = event.clientY;
                clampCropOffsets();
                drawEditor();
            });

            function endEditorDrag(event) {
                if (!editorDrag || (event && event.pointerId !== editorDrag.pointerId)) return;

                try {
                    editorCanvas.releasePointerCapture?.(editorDrag.pointerId);
                } catch (error) {
                    // Pointer capture may already be released.
                }

                editorDrag = null;

                if (editorCanvas) {
                    editorCanvas.style.cursor = editorMode === 'crop' ? 'grab' : 'default';
                }
            }

            editorCanvas?.addEventListener('pointerup', endEditorDrag);
            editorCanvas?.addEventListener('pointercancel', endEditorDrag);
        </script>
    @endpush
@endsection
