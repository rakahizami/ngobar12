<div class="row g-3">
    <div class="col-md-6">
        <label for="rayon" class="form-label">Rayon</label>
        <input id="rayon" name="rayon" class="form-control @error('rayon') is-invalid @enderror" value="{{ old('rayon', $rayon->rayon ?? '') }}" maxlength="255" required>
        @error('rayon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="ps" class="form-label">PS</label>
        <input id="ps" name="ps" class="form-control @error('ps') is-invalid @enderror" value="{{ old('ps', $rayon->ps ?? '') }}" maxlength="255" required>
        @error('ps') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="no_ps" class="form-label">No. PS</label>
        <input id="no_ps" name="no_ps" class="form-control @error('no_ps') is-invalid @enderror" value="{{ old('no_ps', $rayon->no_ps ?? '') }}" maxlength="255" required>
        @error('no_ps') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="jumlah_murid_rayon" class="form-label">Jumlah Murid Rayon</label>
        <input id="jumlah_murid_rayon" name="jumlah_murid_rayon" type="number" min="0" step="1" class="form-control @error('jumlah_murid_rayon') is-invalid @enderror" value="{{ old('jumlah_murid_rayon', $rayon->jumlah_murid_rayon ?? 0) }}" required>
        @error('jumlah_murid_rayon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('rayon.index') }}">Batal</a>
</div>
