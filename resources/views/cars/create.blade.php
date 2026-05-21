@extends('layouts.app', ['title' => 'Add New Car'])

@section('page_title', 'Add New Car')

@section('content')
<form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data" class="space-y-6" onsubmit="return validateForm(event)">
    @csrf

    {{-- Basic Information --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="info" class="w-5 h-5 text-primary"></i>
            Basic Information
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {{-- Stock Code --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Stock Code</label>
                <input type="text" name="stock_code" value="{{ old('stock_code', $stockCode) }}" readonly
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-border cursor-not-allowed opacity-70">
            </div>

            {{-- Brand --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Brand *</label>
                <select name="brand" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Brand</option>
                    @foreach (['Toyota', 'Honda', 'BMW', 'Mercedes', 'Audi', 'Ford', 'Tesla', 'Porsche', 'Mitsubishi', 'Suzuki', 'Daihatsu', 'Nissan', 'Mazda', 'Hyundai', 'Kia'] as $brand)
                        <option value="{{ $brand }}" {{ old('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
                @error('brand') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Model --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Model *</label>
                <input type="text" name="model" value="{{ old('model') }}" required placeholder="e.g. Camry"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('model') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Year --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Year *</label>
                <select name="year" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Year</option>
                    @for ($y = now()->year + 1; $y >= 1990; $y--)
                        <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                @error('year') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Price --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Price ($) *</label>
                <input type="number" name="price" value="{{ old('price') }}" required min="0" step="0.01" placeholder="0.00"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('price') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Mileage --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Mileage (km) *</label>
                <input type="number" name="mileage" value="{{ old('mileage') }}" required min="0" placeholder="0"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('mileage') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- VIN --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">VIN Number</label>
                <input type="text" name="vin" value="{{ old('vin') }}" placeholder="1HGCM82633A004352"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>

            {{-- License Plate --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">License Plate</label>
                <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="e.g. B 1234 XYZ"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>

            {{-- Condition --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Condition *</label>
                <select name="condition" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Condition</option>
                    <option value="Brand New" {{ old('condition') === 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Certified Pre-Owned" {{ old('condition') === 'Certified Pre-Owned' ? 'selected' : '' }}>Certified Pre-Owned</option>
                    <option value="Used" {{ old('condition') === 'Used' ? 'selected' : '' }}>Used</option>
                    <option value="Excellent" {{ old('condition') === 'Excellent' ? 'selected' : '' }}>Excellent</option>
                    <option value="Good" {{ old('condition') === 'Good' ? 'selected' : '' }}>Good</option>
                </select>
                @error('condition') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Specifications --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="settings" class="w-5 h-5 text-primary"></i>
            Specifications
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {{-- Color --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Exterior Color *</label>
                <select name="color" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Color</option>
                    @foreach (['White', 'Black', 'Silver', 'Gray', 'Red', 'Blue', 'Green', 'Yellow', 'Orange', 'Brown', 'Beige', 'Navy'] as $color)
                        <option value="{{ $color }}" {{ old('color') === $color ? 'selected' : '' }}>{{ $color }}</option>
                    @endforeach
                </select>
                @error('color') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Transmission --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Transmission *</label>
                <select name="transmission" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Transmission</option>
                    <option value="Automatic" {{ old('transmission') === 'Automatic' ? 'selected' : '' }}>Automatic</option>
                    <option value="Manual" {{ old('transmission') === 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="CVT" {{ old('transmission') === 'CVT' ? 'selected' : '' }}>CVT</option>
                    <option value="Semi-Automatic" {{ old('transmission') === 'Semi-Automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                </select>
                @error('transmission') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Fuel Type --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Fuel Type *</label>
                <select name="fuel_type" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Fuel Type</option>
                    <option value="Petrol" {{ old('fuel_type') === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                    <option value="Diesel" {{ old('fuel_type') === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="Electric" {{ old('fuel_type') === 'Electric' ? 'selected' : '' }}>Electric</option>
                    <option value="Hybrid" {{ old('fuel_type') === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    <option value="Plug-in Hybrid" {{ old('fuel_type') === 'Plug-in Hybrid' ? 'selected' : '' }}>Plug-in Hybrid</option>
                </select>
                @error('fuel_type') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Engine CC --}}
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Engine (cc)</label>
                <input type="number" name="engine_cc" value="{{ old('engine_cc') }}" min="0" placeholder="e.g. 2000"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="align-left" class="w-5 h-5 text-primary"></i>
            Vehicle Description
        </h2>
        <textarea name="description" rows="5" placeholder="Describe the vehicle's features, condition, history..." maxlength="2000"
            class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all resize-none"
            oninput="updateCounter(this)">{{ old('description') }}</textarea>
        <div class="flex justify-end mt-1">
            <span id="charCounter" class="text-xs text-secondary">0 / 2000</span>
        </div>
    </div>

    {{-- Photos --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="image" class="w-5 h-5 text-primary"></i>
            Media Gallery
        </h2>
        <div id="uploadArea"
            class="border-2 border-dashed border-border rounded-2xl p-8 text-center cursor-pointer hover:border-primary hover:bg-accent-blue/30 transition-all"
            onclick="document.getElementById('fileInput').click()"
            ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
            <i data-lucide="upload" class="w-10 h-10 text-secondary mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-foreground">Click to upload photos</p>
            <p class="text-xs text-secondary mt-1">PNG, JPG, WebP up to 10MB</p>
            <input type="file" id="fileInput" name="photos[]" accept="image/*" multiple class="hidden" onchange="previewImages(event)">
        </div>
        <div id="imagePreview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 mt-4"></div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('cars.index') }}" class="px-6 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Cancel</a>
        <button type="submit" id="submitBtn" class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save Vehicle
        </button>
    </div>
</form>

@push('scripts')
<script>
    const uploadedFiles = [];

    function previewImages(e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            uploadedFiles.push(file);
            renderImages();
        });
    }

    function removePhoto(index) {
        uploadedFiles.splice(index, 1);
        rebuildFileInput();
        renderImages();
    }

    function rebuildFileInput() {
        const input = document.getElementById('fileInput');
        const newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = 'photos[]';
        newInput.id = 'fileInput';
        newInput.accept = 'image/*';
        newInput.multiple = true;
        newInput.className = 'hidden';
        newInput.onchange = previewImages;
        const dt = new DataTransfer();
        uploadedFiles.forEach(f => dt.items.add(f));
        newInput.files = dt.files;
        input.replaceWith(newInput);
    }

    function renderImages() {
        const preview = document.getElementById('imagePreview');
        if (uploadedFiles.length === 0) { preview.innerHTML = ''; return; }
        preview.innerHTML = uploadedFiles.map((file, i) => `
            <div class="relative group rounded-xl overflow-hidden aspect-[4/3] bg-card-grey ring-1 ring-border">
                <img src="${URL.createObjectURL(file)}" class="w-full h-full object-cover">
                <button type="button" onclick="removePhoto(${i})"
                    class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/60 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-error">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                ${i === 0 ? '<span class="absolute bottom-2 left-2 px-2 py-0.5 bg-primary text-white text-[10px] font-semibold rounded-full">MAIN</span>' : ''}
            </div>
        `).join('');
        lucide.createIcons();
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.stopPropagation();
        document.getElementById('uploadArea').classList.add('border-primary', 'bg-accent-blue/50');
    }

    function handleDragLeave(e) {
        e.preventDefault();
        e.stopPropagation();
        document.getElementById('uploadArea').classList.remove('border-primary', 'bg-accent-blue/50');
    }

    function handleDrop(e) {
        e.preventDefault();
        e.stopPropagation();
        document.getElementById('uploadArea').classList.remove('border-primary', 'bg-accent-blue/50');
        const files = Array.from(e.dataTransfer.files);
        files.forEach(file => {
            if (file.type.startsWith('image/')) {
                uploadedFiles.push(file);
                renderImages();
            }
        });
    }

    function updateCounter(el) {
        document.getElementById('charCounter').textContent = `${el.value.length} / 2000`;
    }

    function validateForm(e) {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i> Saving...';
        lucide.createIcons();
        return true;
    }

    window.addEventListener('load', () => {
        const desc = document.querySelector('textarea[name="description"]');
        if (desc) updateCounter(desc);
    });
</script>
@endpush
@endsection
