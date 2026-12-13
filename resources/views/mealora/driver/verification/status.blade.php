
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Verifikasi Driver - MEALORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: #F4F7FC;
            color: #173B68;
        }

        .verification-card {
            width: 100%;
            max-width: 530px;
            padding: 40px 35px;
            border: 1px solid #E3ECF5;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 35px rgba(23, 59, 104, .07);
            text-align: center;
        }

        .brand {
            margin-bottom: 30px;
            color: #246DB5;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .status-icon {
            width: 85px;
            height: 85px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 22px;
            border-radius: 50%;
            font-size: 38px;
            font-weight: bold;
        }

        .pending-icon {
            background: #FFF5DC;
            color: #D69A20;
        }

        .rejected-icon {
            background: #FFF0F0;
            color: #D64545;
        }

        .active-icon {
            background: #E7F8EF;
            color: #24965B;
        }

        .status-label {
            display: inline-block;
            padding: 7px 14px;
            margin-bottom: 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .pending-label {
            background: #FFF5DC;
            color: #A87912;
        }

        .rejected-label {
            background: #FFF0F0;
            color: #C03939;
        }

        .active-label {
            background: #E7F8EF;
            color: #21834F;
        }

        h1 {
            margin-bottom: 12px;
            font-size: 23px;
            line-height: 1.4;
        }

        .description {
            margin-bottom: 25px;
            color: #8292A8;
            font-size: 14px;
            line-height: 1.7;
        }

        .information-box {
            padding: 17px;
            margin: 22px 0;
            border: 1px solid #E3ECF5;
            border-radius: 10px;
            background: #F8FAFD;
            text-align: left;
        }

        .information-box h3 {
            margin-bottom: 8px;
            font-size: 13px;
        }

        .information-box p {
            color: #61758C;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .driver-info {
            display: grid;
            gap: 10px;
            margin-top: 20px;
            text-align: left;
        }

        .driver-info div {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #EDF1F6;
            font-size: 13px;
        }

        .driver-info span:first-child {
            color: #8292A8;
        }

        .driver-info span:last-child {
            font-weight: 700;
            text-align: right;
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 44px;
            padding: 0 22px;
            margin-top: 15px;
            border: none;
            border-radius: 9px;
            background: #398FE0;
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #246DB5;
        }

        .logout-form {
            margin-top: 10px;
        }

        .logout-button {
            padding: 10px;
            border: none;
            background: transparent;
            color: #8292A8;
            font-size: 13px;
            cursor: pointer;
        }

        .logout-button:hover {
            color: #D64545;
        }

        @media (max-width: 480px) {
            .verification-card {
                padding: 30px 20px;
            }

            h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <main class="verification-card">
        <div class="brand">MEALORA</div>

        @if ($driver->status === 'pending')
            <div class="status-icon pending-icon">⌛</div>

            <span class="status-label pending-label">
                MENUNGGU VERIFIKASI
            </span>

            <h1>Halo, {{ $user->name }}!</h1>

            <p class="description">
                Pendaftaran Driver kamu berhasil dikirim.
                Saat ini tim Admin MEALORA sedang memeriksa
                informasi dan data kendaraan yang kamu daftarkan.
            </p>

            <div class="information-box">
                <h3>Apa yang harus dilakukan?</h3>
                <p>
                    Silakan menunggu proses pemeriksaan dari Admin.
                    Kamu dapat masuk kembali untuk melihat status
                    pendaftaran secara berkala.
                </p>
            </div>

        @elseif ($driver->status === 'rejected')
            <div class="status-icon rejected-icon">!</div>

            <span class="status-label rejected-label">
                PENDAFTARAN DITOLAK
            </span>

            <h1>Pendaftaran Belum Disetujui</h1>

            <p class="description">
                Mohon maaf, pendaftaran Driver kamu belum dapat
                disetujui oleh Admin MEALORA.
            </p>

            <div class="information-box">
                <h3>Alasan Penolakan</h3>
                <p>
                    {{ $driver->rejection_reason ?: 'Belum ada keterangan penolakan dari Admin.' }}
                </p>
            </div>

            <p class="description">
                Silakan hubungi Admin MEALORA untuk mendapatkan
                informasi lebih lanjut mengenai pendaftaran kamu.
            </p>

        @elseif ($driver->status === 'active')
            <div class="status-icon active-icon">✓</div>

            <span class="status-label active-label">
                AKUN DISETUJUI
            </span>

            <h1>Selamat, Akun Driver Aktif!</h1>

            <p class="description">
                Pendaftaran Driver kamu telah disetujui.
                Sekarang kamu sudah dapat masuk ke dashboard
                dan mulai menerima pesanan.
            </p>

            <a href="{{ route('driver.dashboard') }}" class="button">
                Masuk Dashboard Driver
            </a>

        @else
            <div class="status-icon pending-icon">i</div>

            <h1>Status Akun Tidak Dikenali</h1>

            <p class="description">
                Silakan hubungi Admin MEALORA untuk memeriksa
                status akun Driver kamu.
            </p>
        @endif

        <div class="driver-info">
            <div>
                <span>Nama</span>
                <span>{{ $user->name }}</span>
            </div>

            <div>
                <span>Email</span>
                <span>{{ $user->email }}</span>
            </div>

            <div>
                <span>Jenis Kendaraan</span>
                <span>
                    {{ $driver->vehicle_type === 'motorcycle' ? 'Sepeda Motor' : ($driver->vehicle_type === 'car' ? 'Mobil' : '-') }}
                </span>
            </div>

            <div>
                <span>Nomor Polisi</span>
                <span>{{ $driver->vehicle_number ?: '-' }}</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                Keluar dari Akun
            </button>
        </form>
    </main>
</body>
</html>
