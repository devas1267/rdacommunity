@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Edit Product</h3>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" required rows="4">{{ $product->description }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Price (Rp)</label>
            <input type="text" id="price_formatted" class="form-control"
                value="{{ number_format($product->price, 0, ',', '.') }}" required>
            <input type="hidden" name="price" id="price" value="{{ $product->price }}">
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">CV Percentage (%)</label>
            <input type="number" name="cv_percentage" id="cv_percentage" class="form-control"
                value="{{ $product->cv_percentage }}" required min="1" max="100" step="1.00">
            <small class="text-muted">Misal: 100 berarti 100% dari price (1 poin = Rp 1).</small>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Commissionable Value (CV)</label>
            <input type="text" id="cv_formatted" class="form-control"
                value="{{ number_format($product->commissionable_value, 0, ',', '.') }}" readonly>
            <input type="hidden" name="commissionable_value" id="commissionable_value_hidden"
                value="{{ $product->commissionable_value }}">
            <small class="text-muted">Dihitung otomatis dari Price × Persen.</small>
        </div>
    </div>

    <div id="commissionPreview" class="border rounded p-3 bg-light mb-4">
        <strong>Preview Komisi Level:</strong><br>
        <p id="previewData">Data preview akan muncul otomatis...</p>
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
        <label class="form-label d-block">Product File (PDF)</label>
        @if($product->pdf_file)
            <a href="{{ asset('storage/'.$product->pdf_file) }}" target="_blank">Download Current File</a><br>
        @else
            <p class="text-muted">No file</p>
        @endif
        <input type="file" name="pdf_file" class="form-control">
    </div>

    <button class="btn btn-primary">Update Product</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection

{{-- =============================================
     JAVASCRIPT AUTO CALCULATE CV + KOMISI LEVEL
============================================= --}}
@push('scripts')
<script>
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

    priceFormattedEl.addEventListener('input', function () {
        let numeric = unformatRupiah(priceFormattedEl.value);
        if (!numeric) numeric = "0";
        priceHiddenEl.value = numeric;
        priceFormattedEl.value = formatRupiah(numeric);
        updatePreview();
    });

    percentEl.addEventListener('input', updatePreview);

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

    updatePreview();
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
