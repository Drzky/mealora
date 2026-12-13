
@extends('mealora.driver.layouts.app')

@section('content')
<div class="profile-page">
    <div class="page-heading">
        <div>
            <h2>Profil Driver</h2>
            <p>Kelola informasi pribadi dan kendaraan yang digunakan untuk pengantaran.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('driver.profile.update') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="profile-grid">
            <section class="profile-card photo-card">
                <div class="card-heading">
                    <h3>Foto Profil</h3>
                    <p>Gunakan foto yang jelas agar mudah dikenali.</p>
                </div>

                <div class="photo-preview">
                    @if ($driver->photo)
                        <img
                            id="photoPreview"
                            src="{{ asset('storage/' . $driver->photo) }}"
                            alt="Foto Driver">
                    @else
                        <div class="photo-placeholder" id="photoPlaceholder">
                            <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <img id="photoPreview" src="" alt="Preview foto" style="display:none;">
                    @endif
                </div>

                <label class="upload-button" for="photoInput">
                    Pilih Foto
                </label>
                <input
                    type="file"
                    name="photo"
                    id="photoInput"
                    accept=".jpg,.jpeg,.png,.webp"
                    hidden>

                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                @error('photo')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </section>

            <section class="profile-card">
                <div class="card-heading">
                    <h3>Informasi Pribadi</h3>
                    <p>Pastikan informasi kontak selalu aktif.</p>
                </div>

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="contoh@email.com"
                        required>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $driver->phone) }}"
                        placeholder="08xxxxxxxxxx"
                        required>
                    @error('phone')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </section>

            <section class="profile-card vehicle-card">
                <div class="card-heading">
                    <h3>Informasi Kendaraan</h3>
                    <p>Data kendaraan yang digunakan untuk mengantar pesanan.</p>
                </div>

                <div class="form-group">
                    <label for="vehicle_type">Jenis Kendaraan</label>
                    <select name="vehicle_type" id="vehicle_type" required>
                        <option value="">Pilih kendaraan</option>
                        <option value="motorcycle"
                            {{ old('vehicle_type', $driver->vehicle_type) === 'motorcycle' ? 'selected' : '' }}>
                            Sepeda Motor
                        </option>
                        <option value="car"
                            {{ old('vehicle_type', $driver->vehicle_type) === 'car' ? 'selected' : '' }}>
                            Mobil
                        </option>
                    </select>
                    @error('vehicle_type')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="vehicle_number">Nomor Polisi Kendaraan</label>
                    <input
                        type="text"
                        id="vehicle_number"
                        name="vehicle_number"
                        value="{{ old('vehicle_number', $driver->vehicle_number) }}"
                        placeholder="Contoh: B 1234 ABC"
                        required>
                    @error('vehicle_number')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </section>
        </div>

        <div class="form-actions">
            <a href="{{ route('driver.dashboard') }}" class="btn-cancel">
                Batal
            </a>
            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.profile-page {
    color: #173B68;
}

.page-heading {
    margin-bottom: 22px;
}

.page-heading h2 {
    margin: 0 0 7px;
    font-size: 23px;
    font-weight: 750;
}

.page-heading p,
.card-heading p {
    margin: 0;
    color: #8292A8;
    font-size: 13px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 300px minmax(0, 1fr);
    gap: 18px;
    align-items: start;
}

.profile-card {
    background: #fff;
    border: 1px solid #E3ECF5;
    border-radius: 13px;
    padding: 22px;
    box-shadow: 0 3px 12px rgba(23, 59, 104, .035);
}

.photo-card {
    grid-row: span 2;
    text-align: center;
}

.card-heading {
    margin-bottom: 22px;
}

.card-heading h3 {
    margin: 0 0 7px;
    font-size: 16px;
    font-weight: 700;
}

.photo-preview {
    width: 130px;
    height: 130px;
    margin: 12px auto 18px;
    border-radius: 50%;
    overflow: hidden;
    background: #EAF3FC;
    border: 4px solid #E3ECF5;
}

.photo-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #398FE0, #173B68);
    color: white;
    font-size: 45px;
    font-weight: 700;
}

.upload-button {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 8px;
    background: #EAF3FC;
    color: #246DB5;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.upload-button:hover {
    background: #DCEBFA;
}

.photo-card small {
    display: block;
    margin-top: 12px;
    color: #8292A8;
    font-size: 11px;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 17px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #34516F;
    font-size: 13px;
    font-weight: 650;
}

.form-group input,
.form-group select {
    width: 100%;
    min-height: 43px;
    padding: 10px 12px;
    border: 1px solid #DCE5EF;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #173B68;
    font-size: 13px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #398FE0;
    box-shadow: 0 0 0 3px rgba(57, 143, 224, .10);
}

.field-error {
    display: block;
    margin-top: 6px;
    color: #D64545;
    font-size: 12px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-cancel,
.btn-save {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 42px;
    padding: 0 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.btn-cancel {
    border: 1px solid #DCE5EF;
    color: #61758C;
    background: white;
}

.btn-save {
    border: none;
    color: white;
    background: #398FE0;
}

.btn-save:hover {
    background: #246DB5;
}

.alert-error {
    padding: 14px 17px;
    margin-bottom: 18px;
    border: 1px solid #F3CACA;
    border-radius: 9px;
    background: #FFF5F5;
    color: #A52D2D;
    font-size: 13px;
}

.alert-error ul {
    margin: 7px 0 0;
    padding-left: 20px;
}

@media (max-width: 760px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }

    .photo-card {
        grid-row: auto;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .btn-cancel,
    .btn-save {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photoInput');
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');

    if (!input || !preview) return;

    input.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
});
</script>
@endpush
