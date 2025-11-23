@extends('layouts.admin')

@section('content')
<h3>Add New Product</h3>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
    @csrf

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" required rows="4">{{ old('description') }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Price (Rp)</label>
            <input type="text" id="price_formatted" class="form-control"
                 value="{{ old('price') ? number_format(old('price'), 2, ',', '.') : '' }}" required>
                <input type="hidden" name="price" id="price" value="{{ old('price', '') }}">

        </div>
        
        <div class="col-md-4 mb-3">
            <label class="form-label">CV Percentage (%)</label>
            <input type="number" name="cv_percentage" id="cv_percentage" class="form-control"
                value="{{ old('cv_percentage') }}" required min="1" max="100" step="1.00">
            <small class="text-muted">Misal: 100 berarti 100% dari price (1 poin = Rp 1).</small>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Commissionable Value (CV)</label>
            <input type="text" id="cv_formatted" class="form-control" value="{{ old('commissionable_value') }}" readonly>
            <input type="hidden" name="commissionable_value" id="commissionable_value_hidden"
                value="{{ old('commissionable_value') }}">
            <small class="text-muted">Dihitung otomatis dari Price × Persen.</small>
        </div>
    </div>

    <div id="commissionPreview" class="border rounded p-3 bg-light mb-4">
        <strong>Preview Komisi Level:</strong><br>
        <p id="previewData">Masukkan price & persen untuk melihat preview...</p>
    </div>

   <div class="mb-3">
    <label class="form-label">Cover Image (jpg/png)</label>
    <img id="previewImg"
         src="{{ isset($product) && $product->cover_image ? asset('storage/'.$product->cover_image) : 'https://via.placeholder.com/120?text=No+Image' }}"
         width="120"
         class="mb-2 border rounded">
    <input type="file" name="cover_image" id="cover_image" class="form-control">
</div>


    <div class="mb-3">
        <label class="form-label">File PDF Product</label>
        <input type="file" name="file_path" class="form-control">
    </div>

    <button class="btn btn-primary">Save Product</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection


{{-- =============================================
     JAVASCRIPT AUTO CALCULATE CV + KOMISI LEVEL
============================================= --}}
@push('scripts')
<script>
// ========================= HELPERS =========================
function formatRupiah(value) {
    return value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
function unformatRupiah(value) {
    return value.replace(/\./g, "");
}

document.addEventListener('DOMContentLoaded', function () {
    const priceFormattedEl = document.getElementById('price_formatted');
    const priceHiddenEl = document.getElementById('price');
    const percentEl = document.getElementById('cv_percentage');
    const cvDisplayEl = document.getElementById('cv_formatted');
    const cvHiddenEl = document.getElementById('commissionable_value_hidden');
    const previewDataEl = document.getElementById('previewData');

    // =========== FORMAT HARGA SAAT DIKETIK ===========
    priceFormattedEl.addEventListener('input', function () {
        let numeric = unformatRupiah(priceFormattedEl.value);
        if (!numeric) numeric = "0";

        priceHiddenEl.value = numeric;
        priceFormattedEl.value = formatRupiah(numeric);

        updatePreview();
    });

    percentEl.addEventListener('input', updatePreview);

    // =========== PROSES HITUNG CV + KOMISI ===========
    function updatePreview() {
        const price = parseFloat(priceHiddenEl.value) || 0;
        const percent = parseFloat(percentEl.value) || 0;

        const cv = (price * percent) / 100;
        cvDisplayEl.value = formatRupiah(String(Math.round(cv)));
        cvHiddenEl.value = Math.round(cv);

        const level1 = cv * 0.20;
        const level2 = cv * 0.05;
        const level3 = cv * 0.02;
        const total  = level1 + level2 + level3;

        previewDataEl.innerHTML = `
            CV: <strong>${Math.round(cv)} poin</strong><br>
            Level 1 (20%): ${level1.toFixed(2)} poin (Rp ${Math.round(level1).toLocaleString("id-ID")})<br>
            Level 2 (5%): ${level2.toFixed(2)} poin (Rp ${Math.round(level2).toLocaleString("id-ID")})<br>
            Level 3 (2%): ${level3.toFixed(2)} poin (Rp ${Math.round(level3).toLocaleString("id-ID")})<br>
            <strong>Total dibagikan: ${total.toFixed(2)} poin (Rp ${Math.round(total).toLocaleString("id-ID")})</strong>
        `;
    }

    // preload jika ada old value
    if (priceFormattedEl.value) {
        let numeric = unformatRupiah(priceFormattedEl.value);
        priceHiddenEl.value = numeric;
        priceFormattedEl.value = formatRupiah(numeric);
    }

    updatePreview();
});


document.querySelector("form").addEventListener("submit", function () {
    // pastikan price hidden terisi angka murni sebelum submit
    let raw = unformatRupiah(priceFormattedEl.value);

    if (!raw || raw === "0") {
        alert("Price tidak boleh kosong atau 0.");
        event.preventDefault();
        return;
    }

    priceHiddenEl.value = raw;
});


document.getElementById('cover_image').addEventListener('change', function(event) {
    const reader = new FileReader();
    reader.onload = function() {
        document.getElementById('previewImg').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
});


</script>
@endpush
