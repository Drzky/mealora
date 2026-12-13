
@extends('mealora.customer.layouts.app')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="address-page">

    {{-- PAGE HEADER --}}
    <div class="address-page-header">
        <div>
            <div class="address-breadcrumb">
                <a href="{{ route('customer.dashboard') }}">Beranda</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Atur Alamat</span>
            </div>

            <h1>Alamat Saya</h1>
            <p>Kelola alamat pengiriman untuk pengalaman belanja yang lebih mudah.</p>
        </div>

        <button type="button"
                class="address-add-button"
                onclick="openAddressForm()">
            <i class="fa-solid fa-plus"></i>
            Tambah Alamat Baru
        </button>
    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="address-alert success-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR MESSAGE --}}
    @if($errors->any())
        <div class="address-alert error-alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Periksa kembali data alamat kamu.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    {{-- ADDRESS SUMMARY --}}
    <div class="address-summary">
        <div class="address-summary-icon">
            <i class="fa-solid fa-location-dot"></i>
        </div>

        <div>
            <strong>{{ $addresses->count() }} Alamat Tersimpan</strong>
            <span>
                Kamu dapat menyimpan beberapa alamat dan memilihnya saat checkout.
            </span>
        </div>
    </div>


    {{-- ADDRESS LIST --}}
    <div class="address-section">

        <div class="address-section-heading">
            <div>
                <h2>Daftar Alamat Pengiriman</h2>
                <p>Pilih alamat utama atau kelola alamat yang sudah tersimpan.</p>
            </div>
        </div>


        @forelse($addresses as $address)

            <div class="address-card">

                <div class="address-card-top">

                    <div class="address-recipient">
                        <div class="recipient-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <strong>{{ $address->recipient_name ?: $user->name }}</strong>
                            <span>{{ $address->phone ?: $user->phone }}</span>
                        </div>
                    </div>

                    <div class="address-badges">

                        @if($address->is_default)
                            <span class="default-badge">
                                <i class="fa-solid fa-star"></i>
                                Alamat Utama
                            </span>
                        @endif

                        <span class="address-label-badge">
                            {{ $address->label ?: 'Alamat' }}
                        </span>

                    </div>

                </div>


                <div class="address-card-body">

                    <div class="address-detail-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div class="address-detail-text">

                        <p>{{ $address->address }}</p>

                        @if($address->detail)
                            <p>{{ $address->detail }}</p>
                        @endif

                        <p>
                            {{ $address->district ? $address->district . ', ' : '' }}
                            {{ $address->city ?: '' }}
                            {{ $address->province ? ', ' . $address->province : '' }}
                            {{ $address->postal_code ? ' ' . $address->postal_code : '' }}
                        </p>

                    </div>

                </div>


                <div class="address-card-footer">

                    <div class="address-card-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="address-text-button"
                                onclick="toggleEditForm({{ $address->id }})">
                            <i class="fa-regular fa-pen-to-square"></i>
                            Ubah
                        </button>


                        {{-- DELETE --}}
                        <form action="{{ route('customer.addresses.destroy', $address->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="address-delete-button">
                                <i class="fa-regular fa-trash-can"></i>
                                Hapus
                            </button>
                        </form>

                    </div>


                    @unless($address->is_default)

                        <form action="{{ route('customer.addresses.default', $address->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="set-default-button">
                                Jadikan Alamat Utama
                            </button>
                        </form>

                    @else

                        <span class="default-active-text">
                            <i class="fa-solid fa-check-circle"></i>
                            Digunakan sebagai alamat utama
                        </span>

                    @endunless

                </div>


                {{-- EDIT FORM --}}
                <div class="address-edit-form" id="editForm{{ $address->id }}">

                    <div class="form-heading">
                        <h3>Ubah Alamat</h3>

                        <button type="button"
                                onclick="toggleEditForm({{ $address->id }})">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <form action="{{ route('customer.addresses.update', $address->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="address-form-grid">

                            <div class="address-form-group">
                                <label>Nama Penerima</label>
                                <input type="text"
                                       name="recipient_name"
                                       value="{{ $address->recipient_name ?: $user->name }}"
                                       required>
                            </div>

                            <div class="address-form-group">
                                <label>Nomor Telepon</label>
                                <input type="text"
                                       name="phone"
                                       value="{{ $address->phone ?: $user->phone }}"
                                       required>
                            </div>

                            <div class="address-form-group">
                                <label>Label Alamat</label>
                                <select name="label" required>
                                    @foreach(['Rumah', 'Kantor', 'Apartemen', 'Kos', 'Lainnya'] as $label)
                                        <option value="{{ $label }}"
                                            {{ $address->label === $label ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="address-form-group full-width">
                                <label>Alamat Lengkap</label>
                                <textarea name="address" rows="3" required>{{ $address->address }}</textarea>
                            </div>

                            <div class="address-form-group full-width">
                                <label>Detail Alamat</label>
                                <input type="text"
                                       name="detail"
                                       value="{{ $address->detail }}"
                                       placeholder="Contoh: Blok A, lantai 2, dekat minimarket">
                            </div>

                            <div class="address-form-group">
                                <label>Kecamatan</label>
                                <input type="text"
                                       name="district"
                                       value="{{ $address->district }}">
                            </div>

                            <div class="address-form-group">
                                <label>Kota / Kabupaten</label>
                                <input type="text"
                                       name="city"
                                       value="{{ $address->city }}"
                                       required>
                            </div>

                            <div class="address-form-group">
                                <label>Provinsi</label>
                                <input type="text"
                                       name="province"
                                       value="{{ $address->province }}"
                                       required>
                            </div>

                            <div class="address-form-group">
                                <label>Kode Pos</label>
                                <input type="text"
                                       name="postal_code"
                                       value="{{ $address->postal_code }}"
                                       required>
                            </div>

                            <div class="address-form-group full-width">
                                <label class="default-checkbox">
                                    <input type="checkbox"
                                           name="is_default"
                                           value="1"
                                           {{ $address->is_default ? 'checked' : '' }}>
                                    Jadikan alamat utama
                                </label>
                            </div>

                        </div>

                        <div class="address-form-actions">
                            <button type="button"
                                    class="cancel-form-button"
                                    onclick="toggleEditForm({{ $address->id }})">
                                Batal
                            </button>

                            <button type="submit" class="save-address-button">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        @empty

            <div class="address-empty">

                <div class="empty-address-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>

                <h3>Belum Ada Alamat Tersimpan</h3>

                <p>
                    Tambahkan alamat pengiriman pertama kamu agar proses checkout
                    menjadi lebih mudah.
                </p>

                <button type="button"
                        class="address-add-button"
                        onclick="openAddressForm()">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Alamat
                </button>

            </div>

        @endforelse

    </div>


    {{-- ADD ADDRESS MODAL --}}
    <div class="address-modal" id="addressModal">

        <div class="address-modal-overlay" onclick="closeAddressForm()"></div>

        <div class="address-modal-content">

            <div class="address-modal-header">

                <div>
                    <h2>Tambah Alamat Baru</h2>
                    <p>Lengkapi informasi alamat pengiriman kamu.</p>
                </div>

                <button type="button" onclick="closeAddressForm()">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>


            <form action="{{ route('customer.addresses.store') }}"
                  method="POST">
                @csrf

                <div class="address-form-grid">

                    <div class="address-form-group">
                        <label>Nama Penerima <span>*</span></label>
                        <input type="text"
                               name="recipient_name"
                               value="{{ old('recipient_name', $user->name) }}"
                               placeholder="Nama penerima"
                               required>
                    </div>

                    <div class="address-form-group">
                        <label>Nomor Telepon <span>*</span></label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="08xxxxxxxxxx"
                               required>
                    </div>

                    <div class="address-form-group">
                        <label>Label Alamat <span>*</span></label>
                        <select name="label" required>
                            <option value="Rumah">Rumah</option>
                            <option value="Kantor">Kantor</option>
                            <option value="Apartemen">Apartemen</option>
                            <option value="Kos">Kos</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="address-form-group full-width">
                        <label>Alamat Lengkap <span>*</span></label>
                        <textarea name="address"
                                  rows="3"
                                  placeholder="Nama jalan, nomor rumah, RT/RW..."
                                  required>{{ old('address') }}</textarea>
                    </div>

                    <div class="address-form-group full-width">
                        <label>Detail Alamat</label>
                        <input type="text"
                               name="detail"
                               value="{{ old('detail') }}"
                               placeholder="Contoh: Blok A, lantai 2, dekat minimarket">
                    </div>

                    <div class="address-form-group">
                        <label>Kecamatan</label>
                        <input type="text"
                               name="district"
                               value="{{ old('district') }}"
                               placeholder="Nama kecamatan">
                    </div>

                    <div class="address-form-group">
                        <label>Kota / Kabupaten <span>*</span></label>
                        <input type="text"
                               name="city"
                               value="{{ old('city') }}"
                               placeholder="Nama kota"
                               required>
                    </div>

                    <div class="address-form-group">
                        <label>Provinsi <span>*</span></label>
                        <input type="text"
                               name="province"
                               value="{{ old('province') }}"
                               placeholder="Nama provinsi"
                               required>
                    </div>

                    <div class="address-form-group">
                        <label>Kode Pos <span>*</span></label>
                        <input type="text"
                               name="postal_code"
                               value="{{ old('postal_code') }}"
                               placeholder="Kode pos"
                               required>
                    </div>

                    <div class="address-form-group full-width">
                        <label class="default-checkbox">
                            <input type="checkbox"
                                   name="is_default"
                                   value="1"
                                   {{ $addresses->isEmpty() ? 'checked' : '' }}>
                            Jadikan alamat utama
                        </label>
                    </div>

                </div>


                <div class="address-form-actions">
                    <button type="button"
                            class="cancel-form-button"
                            onclick="closeAddressForm()">
                        Batal
                    </button>

                    <button type="submit" class="save-address-button">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Alamat
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>


<style>

/* =====================================================
   ADDRESS PAGE
===================================================== */

.address-page {
    padding: 35px 38px 55px;
    min-height: 80vh;
    color: #202B45;
    font-family: 'DM Sans', sans-serif;
}

.address-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.address-breadcrumb {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 13px;
    color: #9AA5B8;
    font-size: 11px;
}

.address-breadcrumb a {
    color: #2455D6;
}

.address-breadcrumb i {
    font-size: 8px;
}

.address-page-header h1 {
    margin: 0;
    color: #202B45;
    font-family: 'Poppins', sans-serif;
    font-size: 27px;
    font-weight: 800;
}

.address-page-header p {
    margin-top: 7px;
    color: #8490A5;
    font-size: 13px;
}

.address-add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    border: none;
    border-radius: 10px;
    background: #2455D6;
    color: white;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.address-add-button:hover,
.save-address-button:hover {
    background: #173EA9;
    transform: translateY(-1px);
}


/* ALERT */

.address-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 14px 16px;
    margin-bottom: 20px;
    border-radius: 11px;
    font-size: 12px;
}

.address-alert ul {
    margin: 7px 0 0 17px;
}

.success-alert {
    color: #137A50;
    background: #EAF9F1;
}

.error-alert {
    color: #C43D4A;
    background: #FFF0F1;
}


/* SUMMARY */

.address-summary {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    margin-bottom: 30px;
    border: 1px solid #E7EDFA;
    border-radius: 13px;
    background: #F8FAFF;
}

.address-summary-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: #2455D6;
    background: #E8EEFF;
    font-size: 17px;
}

.address-summary strong,
.address-summary span {
    display: block;
}

.address-summary strong {
    font-size: 13px;
    font-weight: 800;
}

.address-summary span {
    margin-top: 5px;
    color: #8490A5;
    font-size: 11px;
}


/* SECTION */

.address-section-heading {
    margin-bottom: 17px;
}

.address-section-heading h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.address-section-heading p {
    margin-top: 5px;
    color: #8490A5;
    font-size: 11px;
}


/* ADDRESS CARD */

.address-card {
    padding: 21px;
    margin-bottom: 15px;
    border: 1px solid #E9EDF5;
    border-radius: 14px;
    background: white;
    box-shadow: 0 3px 13px rgba(32,55,110,.025);
}

.address-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 13px;
}

.address-recipient {
    display: flex;
    align-items: center;
    gap: 11px;
}

.recipient-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #2455D6;
    background: #EEF3FF;
}

.address-recipient strong,
.address-recipient span {
    display: block;
}

.address-recipient strong {
    font-size: 13px;
    font-weight: 800;
}

.address-recipient span {
    margin-top: 4px;
    color: #8490A5;
    font-size: 11px;
}

.address-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.default-badge,
.address-label-badge {
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 800;
}

.default-badge {
    color: #2455D6;
    background: #EEF3FF;
}

.address-label-badge {
    color: #65728A;
    background: #F2F4F8;
}

.address-card-body {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 17px 0;
    margin-top: 15px;
    border-top: 1px solid #F0F2F7;
    border-bottom: 1px solid #F0F2F7;
}

.address-detail-icon {
    padding-top: 2px;
    color: #8490A5;
    font-size: 13px;
}

.address-detail-text p {
    margin: 0 0 5px;
    color: #59667F;
    font-size: 11px;
    line-height: 1.7;
}

.address-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 15px;
}

.address-card-actions {
    display: flex;
    align-items: center;
    gap: 17px;
}

.address-card-actions form {
    margin: 0;
}

.address-text-button,
.address-delete-button {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 5px 0;
    border: none;
    background: transparent;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.address-text-button {
    color: #2455D6;
}

.address-delete-button {
    color: #E05260;
}

.set-default-button {
    padding: 9px 12px;
    border: 1px solid #2455D6;
    border-radius: 8px;
    color: #2455D6;
    background: white;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.set-default-button:hover {
    background: #EEF3FF;
}

.default-active-text {
    color: #159568;
    font-size: 10px;
    font-weight: 800;
}


/* EDIT FORM */

.address-edit-form {
    display: none;
    padding-top: 20px;
    margin-top: 18px;
    border-top: 1px solid #E9EDF5;
}

.address-edit-form.show {
    display: block;
}

.form-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 17px;
}

.form-heading h3 {
    font-size: 14px;
    font-weight: 800;
}

.form-heading button {
    border: none;
    background: transparent;
    color: #8490A5;
    font-size: 17px;
    cursor: pointer;
}


/* EMPTY STATE */

.address-empty {
    padding: 55px 20px;
    border: 1px dashed #DCE4F2;
    border-radius: 14px;
    background: white;
    text-align: center;
}

.empty-address-icon {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 50%;
    color: #2455D6;
    background: #EEF3FF;
    font-size: 25px;
}

.address-empty h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.address-empty p {
    max-width: 380px;
    margin: 8px auto 20px;
    color: #8490A5;
    font-size: 11px;
    line-height: 1.7;
}


/* FORM */

.address-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.address-form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.address-form-group.full-width {
    grid-column: 1 / -1;
}

.address-form-group label {
    color: #46536B;
    font-size: 10px;
    font-weight: 800;
}

.address-form-group label span {
    color: #E05260;
}

.address-form-group input,
.address-form-group select,
.address-form-group textarea {
    width: 100%;
    min-height: 42px;
    padding: 11px 12px;
    border: 1px solid #E2E7F0;
    border-radius: 8px;
    outline: none;
    color: #202B45;
    background: #FBFCFE;
    font-family: inherit;
    font-size: 11px;
}

.address-form-group textarea {
    resize: vertical;
}

.address-form-group input:focus,
.address-form-group select:focus,
.address-form-group textarea:focus {
    border-color: #2455D6;
    background: white;
    box-shadow: 0 0 0 3px rgba(36,85,214,.07);
}

.default-checkbox {
    display: flex !important;
    align-items: center;
    gap: 9px;
    cursor: pointer;
}

.default-checkbox input {
    width: 16px;
    min-height: 16px;
    height: 16px;
    accent-color: #2455D6;
}

.address-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.cancel-form-button,
.save-address-button {
    padding: 11px 16px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.cancel-form-button {
    border: 1px solid #E2E7F0;
    color: #68758D;
    background: white;
}

.save-address-button {
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
    color: white;
    background: #2455D6;
}


/* MODAL */

.address-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 500;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.address-modal.show {
    display: flex;
}

.address-modal-overlay {
    position: absolute;
    inset: 0;
    background: rgba(17,29,57,.55);
    backdrop-filter: blur(3px);
}

.address-modal-content {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 25px;
    border-radius: 16px;
    background: white;
    box-shadow: 0 20px 70px rgba(0,0,0,.18);
}

.address-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 23px;
}

.address-modal-header h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-weight: 800;
}

.address-modal-header p {
    margin-top: 5px;
    color: #8490A5;
    font-size: 11px;
}

.address-modal-header button {
    width: 33px;
    height: 33px;
    border: none;
    border-radius: 8px;
    color: #8490A5;
    background: #F3F5F9;
    cursor: pointer;
}


/* RESPONSIVE */

@media (max-width: 768px) {

    .address-page {
        padding: 25px 17px 40px;
    }

    .address-page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .address-page-header h1 {
        font-size: 22px;
    }

    .address-add-button {
        width: 100%;
    }

    .address-card {
        padding: 16px;
    }

    .address-card-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .address-form-grid {
        grid-template-columns: 1fr;
    }

    .address-form-group.full-width {
        grid-column: auto;
    }

    .address-modal-content {
        padding: 19px;
    }

}

</style>


<script>

/* TAMBAH ALAMAT */

function openAddressForm() {
    document.getElementById('addressModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeAddressForm() {
    document.getElementById('addressModal').classList.remove('show');
    document.body.style.overflow = '';
}


/* EDIT ALAMAT */

function toggleEditForm(id) {
    const form = document.getElementById('editForm' + id);

    if (!form) return;

    form.classList.toggle('show');
}


/* ESCAPE KEY */

document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {
        closeAddressForm();
    }

});


/* VALIDATION ERROR: BUKA MODAL KEMBALI */

@if($errors->any() && old('_token'))

    document.addEventListener('DOMContentLoaded', function() {
        openAddressForm();
    });

@endif

</script>

@endsection
