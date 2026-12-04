@php $item = $lamp ?? null; @endphp
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Kode SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ old('sku', $item?->sku) }}" placeholder="LED-001" required>
        <div class="form-text">Unik, gunakan huruf kapital, angka, atau tanda "-".</div>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Nama Lampu</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $item?->name) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Merk</label>
        <input type="text" name="brand" class="form-control" value="{{ old('brand', $item?->brand) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $item?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select">
            <option value="">Tidak Ada</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $item?->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jenis Lampu</label>
        <input type="text" name="lamp_type" class="form-control" value="{{ old('lamp_type', $item?->lamp_type) }}" placeholder="Bulb, Panel, Strip, dll.">
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Daya (Watt)</label>
        <input type="number" name="watt" class="form-control" value="{{ old('watt', $item?->watt ?? 0) }}" min="0" max="10000" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Suhu Warna (Kelvin)</label>
        <input type="number" name="kelvin" class="form-control" value="{{ old('kelvin', $item?->kelvin) }}" min="1000" max="12000" placeholder="6500">
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Warna Cahaya</label>
        <input type="text" name="light_color" class="form-control" value="{{ old('light_color', $item?->light_color) }}" placeholder="Putih 6500K">
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="unit" class="form-control" value="{{ old('unit', $item?->unit ?? 'pcs') }}" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" name="purchase_price" class="form-control" value="{{ old('purchase_price', $item?->purchase_price) }}" min="0" step="0.01" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Harga Jual</label>
        <input type="number" name="selling_price" class="form-control" value="{{ old('selling_price', $item?->selling_price) }}" min="0" step="0.01" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $item?->stock ?? 0) }}" min="0" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="minimum_stock" class="form-control" value="{{ old('minimum_stock', $item?->minimum_stock ?? 5) }}" min="0" required>
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Foto Produk</label>
        <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="col-12 mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $item?->description) }}</textarea>
    </div>
</div>
