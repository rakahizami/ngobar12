<div class="row g-3">
    <div class="col-md-6">
        <label for="rombel" class="form-label">Rombel</label>
        <input id="rombel" name="rombel" class="form-control @error('rombel') is-invalid @enderror" value="{{ old('rombel', $rombel->rombel ?? '') }}" maxlength="255" required>
        @error('rombel') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="jumlah_murid_rombel" class="form-label">Jumlah Murid Rombel</label>
        <input id="jumlah_murid_rombel" name="jumlah_murid_rombel" type="number" min="0" step="1" class="form-control @error('jumlah_murid_rombel') is-invalid @enderror" value="{{ old('jumlah_murid_rombel', $rombel->jumlah_murid_rombel ?? 0) }}" required>
        @error('jumlah_murid_rombel') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('rombel.index') }}">Batal</a>
</div>
