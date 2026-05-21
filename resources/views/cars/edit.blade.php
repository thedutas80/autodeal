@extends('layouts.app', ['title' => 'Edit ' . $car->brand . ' ' . $car->model])

@section('page_title', 'Edit Vehicle')

@section('content')
<form method="POST" action="{{ route('cars.update', $car) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Basic Information --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="info" class="w-5 h-5 text-primary"></i>
            Basic Information
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Stock Code</label>
                <input type="text" name="stock_code" value="{{ old('stock_code', $car->stock_code) }}" readonly
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-border cursor-not-allowed opacity-70">
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Brand *</label>
                <select name="brand" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Brand</option>
                    @foreach (['Toyota', 'Honda', 'BMW', 'Mercedes', 'Audi', 'Ford', 'Tesla', 'Porsche', 'Mitsubishi', 'Suzuki', 'Daihatsu', 'Nissan', 'Mazda', 'Hyundai', 'Kia'] as $brand)
                        <option value="{{ $brand }}" {{ old('brand', $car->brand) === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
                @error('brand') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Model *</label>
                <input type="text" name="model" value="{{ old('model', $car->model) }}" required placeholder="e.g. Camry"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('model') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Year *</label>
                <select name="year" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Year</option>
                    @for ($y = now()->year + 1; $y >= 1990; $y--)
                        <option value="{{ $y }}" {{ old('year', $car->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                @error('year') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Price ($) *</label>
                <input type="number" name="price" value="{{ old('price', $car->price) }}" required min="0" step="0.01"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('price') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Mileage (km) *</label>
                <input type="number" name="mileage" value="{{ old('mileage', $car->mileage) }}" required min="0"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('mileage') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">VIN Number</label>
                <input type="text" name="vin" value="{{ old('vin', $car->vin) }}"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">License Plate</label>
                <input type="text" name="plate_number" value="{{ old('plate_number', $car->plate_number) }}"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Condition *</label>
                <select name="condition" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="Brand New" {{ old('condition', $car->condition) === 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Certified Pre-Owned" {{ old('condition', $car->condition) === 'Certified Pre-Owned' ? 'selected' : '' }}>Certified Pre-Owned</option>
                    <option value="Used" {{ old('condition', $car->condition) === 'Used' ? 'selected' : '' }}>Used</option>
                    <option value="Excellent" {{ old('condition', $car->condition) === 'Excellent' ? 'selected' : '' }}>Excellent</option>
                    <option value="Good" {{ old('condition', $car->condition) === 'Good' ? 'selected' : '' }}>Good</option>
                </select>
                @error('condition') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Status *</label>
                <select name="status" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="available" {{ old('status', $car->status) === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="reserved" {{ old('status', $car->status) === 'reserved' ? 'selected' : '' }}>Reserved</option>
                    <option value="sold" {{ old('status', $car->status) === 'sold' ? 'selected' : '' }}>Sold</option>
                </select>
                @error('status') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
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
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Color *</label>
                <select name="color" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">Select Color</option>
                    @foreach (['White', 'Black', 'Silver', 'Gray', 'Red', 'Blue', 'Green', 'Yellow', 'Orange', 'Brown', 'Beige', 'Navy'] as $color)
                        <option value="{{ $color }}" {{ old('color', $car->color) === $color ? 'selected' : '' }}>{{ $color }}</option>
                    @endforeach
                </select>
                @error('color') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Transmission *</label>
                <select name="transmission" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="Automatic" {{ old('transmission', $car->transmission) === 'Automatic' ? 'selected' : '' }}>Automatic</option>
                    <option value="Manual" {{ old('transmission', $car->transmission) === 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="CVT" {{ old('transmission', $car->transmission) === 'CVT' ? 'selected' : '' }}>CVT</option>
                    <option value="Semi-Automatic" {{ old('transmission', $car->transmission) === 'Semi-Automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                </select>
                @error('transmission') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Fuel Type *</label>
                <select name="fuel_type" required
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="Petrol" {{ old('fuel_type', $car->fuel_type) === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                    <option value="Diesel" {{ old('fuel_type', $car->fuel_type) === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="Electric" {{ old('fuel_type', $car->fuel_type) === 'Electric' ? 'selected' : '' }}>Electric</option>
                    <option value="Hybrid" {{ old('fuel_type', $car->fuel_type) === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    <option value="Plug-in Hybrid" {{ old('fuel_type', $car->fuel_type) === 'Plug-in Hybrid' ? 'selected' : '' }}>Plug-in Hybrid</option>
                </select>
                @error('fuel_type') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Engine (cc)</label>
                <input type="number" name="engine_cc" value="{{ old('engine_cc', $car->engine_cc) }}" min="0"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="align-left" class="w-5 h-5 text-primary"></i>
            Description
        </h2>
        <textarea name="description" rows="5" placeholder="Vehicle description..." maxlength="2000"
            class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all resize-none"
            oninput="updateCounter(this)">{{ old('description', $car->description) }}</textarea>
        <div class="flex justify-end mt-1">
            <span id="charCounter" class="text-xs text-secondary">{{ strlen(old('description', $car->description)) }} / 2000</span>
        </div>
    </div>

    {{-- Photos --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="image" class="w-5 h-5 text-primary"></i>
            Photos
        </h2>
        <div id="editUploadArea" class="border-2 border-dashed border-border rounded-2xl p-8 text-center cursor-pointer hover:border-primary transition-all"
            onclick="document.getElementById('editFileInput').click()">
            <i data-lucide="upload" class="w-10 h-10 text-secondary mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-foreground">Click to replace photos</p>
            <p class="text-xs text-secondary mt-1">Replaces all existing photos. PNG, JPG, WebP up to 10MB</p>
            <input type="file" id="editFileInput" name="photos[]" accept="image/*" multiple class="hidden" onchange="editPreviewImages(event)">
        </div>
        <div id="editImagePreview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 mt-4">
            @if (is_array($car->photos) && count($car->photos) > 0)
                @foreach ($car->photos as $photo)
                    <div class="relative group rounded-xl overflow-hidden aspect-[4/3] bg-card-grey ring-1 ring-border">
                        <img src="{{ Storage::url($photo) }}" class="w-full h-full object-cover">
                        <span class="absolute bottom-2 left-2 px-2 py-0.5 bg-primary text-white text-[10px] font-semibold rounded-full">EXISTING</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('cars.show', $car) }}" class="px-6 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Update Vehicle
        </button>
    </div>
</form>

@push('scripts')
<script>
    const editUploadedFiles = [];

    function editPreviewImages(e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            editUploadedFiles.push(file);
            renderEditImages();
        });
    }

    function removeEditPhoto(index) {
        editUploadedFiles.splice(index, 1);
        rebuildEditFileInput();
        renderEditImages();
    }

    function rebuildEditFileInput() {
        const input = document.getElementById('editFileInput');
        const container = input.parentNode;
        const newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = 'photos[]';
        newInput.id = 'editFileInput';
        newInput.accept = 'image/*';
        newInput.multiple = true;
        newInput.className = 'hidden';
        newInput.onchange = editPreviewImages;
        const dt = new DataTransfer();
        editUploadedFiles.forEach(f => dt.items.add(f));
        newInput.files = dt.files;
        input.replaceWith(newInput);
    }

    function renderEditImages() {
        const preview = document.getElementById('editImagePreview');
        if (editUploadedFiles.length === 0) {
            preview.innerHTML = '';
            return;
        }
        preview.innerHTML = editUploadedFiles.map((file, i) => `
            <div class="relative group rounded-xl overflow-hidden aspect-[4/3] bg-card-grey ring-1 ring-border">
                <img src="${URL.createObjectURL(file)}" class="w-full h-full object-cover">
                <button type="button" onclick="removeEditPhoto(${i})"
                    class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/60 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-error">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                ${i === 0 ? '<span class="absolute bottom-2 left-2 px-2 py-0.5 bg-primary text-white text-[10px] font-semibold rounded-full">MAIN</span>' : ''}
            </div>
        `).join('');
        lucide.createIcons();
    }

    function updateCounter(el) {
        const counter = document.getElementById('charCounter');
        if (counter) counter.textContent = `${el.value.length} / 2000`;
    }

    window.addEventListener('load', () => {
        const desc = document.querySelector('textarea[name="description"]');
        if (desc && window.updateCounter) updateCounter(desc);
    });
</script>
@endpush
@endsection
