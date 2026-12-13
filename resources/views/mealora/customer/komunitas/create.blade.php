
@extends('mealora.customer.layouts.app')

@section('title', 'Buat Postingan Komunitas')

@section('content')
<style>
.create-community-page{max-width:900px;margin:auto;padding-bottom:45px}
.create-community-header{margin-bottom:22px}
.create-community-header a{font-size:12px;color:#64728d;text-decoration:none;font-weight:700}
.create-community-header h1{font-size:25px;font-weight:900;color:#172b59;margin:15px 0 7px}
.create-community-header p{font-size:13px;color:#64728d}
.create-community-card{background:white;border:1px solid #edf0f6;border-radius:17px;padding:27px;box-shadow:0 5px 22px rgba(28,45,85,.035)}
.create-community-card label{display:block;font-size:12px;font-weight:800;color:#263b69;margin-bottom:8px}
.create-community-card input,.create-community-card select,.create-community-card textarea{width:100%;box-sizing:border-box;border:1px solid #dfe5f0;border-radius:10px;padding:12px 14px;font-size:13px;color:#263b69;background:#fff;outline:none;margin-bottom:19px}
.create-community-card input:focus,.create-community-card select:focus,.create-community-card textarea:focus{border-color:#2455d6;box-shadow:0 0 0 3px #2455d61a}
.create-community-card textarea{min-height:190px;resize:vertical;line-height:1.7}
.create-help{font-size:11px;color:#8a94a8;margin-top:-12px;margin-bottom:18px}
.create-preview{display:none;max-width:100%;max-height:300px;object-fit:contain;border-radius:12px;margin:0 0 18px}
.create-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap}
.create-submit,.create-cancel{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:10px;padding:12px 19px;font-size:12px;font-weight:800;text-decoration:none;cursor:pointer}
.create-submit{background:#2455d6;color:white}
.create-submit:hover{background:#173fae;color:white}
.create-cancel{background:#eef2f8;color:#64728d}
.create-cancel:hover{background:#e1e7f1;color:#263b69}
.field-error{color:#dc3545;font-size:11px;margin-top:-13px;margin-bottom:14px}
@media(max-width:600px){.create-community-card{padding:18px}.create-community-header h1{font-size:21px}}
</style>

<div class="create-community-page">

    <div class="create-community-header">
        <a href="{{ url('/komunitas') }}">
            <i class="fas fa-arrow-left"></i> Kembali ke Komunitas
        </a>

        <h1>Buat Postingan Baru</h1>
        <p>Bagikan pengalaman, rekomendasi, dan cerita kulinermu bersama komunitas MEALORA.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data postingan kamu:</strong>
            <ul style="margin:8px 0 0;padding-left:20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="create-community-card">

        <form action="{{ url('/komunitas') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <label for="title">Judul Postingan</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Contoh: Rekomendasi tempat makan enak di Jakarta"
                maxlength="255"
                required
            >
            @error('title')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="">Pilih kategori postingan</option>
                @foreach([
                    'Rekomendasi Makanan',
                    'Review Kuliner',
                    'Resep',
                    'Cerita Kuliner',
                    'Eco Food'
                ] as $category)
                    <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label for="content">Isi Postingan</label>
            <textarea
                id="content"
                name="content"
                placeholder="Ceritakan pengalaman kulinermu di sini..."
                required
            >{{ old('content') }}</textarea>
            <div class="create-help">Tuliskan cerita atau pengalamanmu dengan jelas dan sopan.</div>
            @error('content')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label for="image">Foto (Opsional)</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/jpg,image/webp"
            >
            <div class="create-help">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
            @error('image')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <img id="imagePreview" class="create-preview" alt="Preview foto postingan">

            <div class="create-actions">
                <a href="{{ url('/komunitas') }}" class="create-cancel">
                    Batal
                </a>

                <button type="submit" class="create-submit">
                    <i class="fas fa-paper-plane"></i> Publikasikan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');

    if (!file) {
        preview.src = '';
        preview.style.display = 'none';
        return;
    }

    if (!file.type.startsWith('image/')) {
        alert('File harus berupa gambar.');
        event.target.value = '';
        preview.style.display = 'none';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar maksimal 2 MB.');
        event.target.value = '';
        preview.style.display = 'none';
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
});
</script>
@endsection
