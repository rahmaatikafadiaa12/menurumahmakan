<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan Renara</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            /* Background gradasi pink lembut */
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            max-width: 500px;
            width: 90%;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #d81b60; /* Warna pink gelap untuk teks */
        }
        /* Memberi jarak antar kolom agar tidak mepet */
        .mb-4 {
            margin-bottom: 1.5rem !important;
        }
        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #f06292;
            padding: 12px;
        }
        /* Efek saat kolom input diklik */
        .form-control:focus {
            border-color: #d81b60;
            box-shadow: 0 0 0 0.25rem rgba(216, 27, 96, 0.25);
        }
        .btn-pesan {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            background-color: #f06292;
            border: none;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-pesan:hover {
            background-color: #d81b60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.3);
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Rumah Makan Re N Ra</h2>

        <form action="proses.php" method="POST">

            <!-- Nama -->
            <div class="mb-4">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>

            <!-- Nomor HP -->
            <div class="mb-4">
                <label class="form-label">Nomor Whatsapp</label>
                <input type="text" name="hp" class="form-control" placeholder="0812xxxxxxx" required>
            </div>

            <!-- Menu -->
            <div class="mb-4">
                <label class="form-label">Pilih Menu</label>
                <select name="menu" class="form-select form-control" required>
                    <option value="">-- Pilih Menu --</option>
                    <option value="Nasi Goreng">Nasi Goreng</option>
                    <option value="Ayam Geprek">Ayam Geprek</option>
                    <option value="Mie Goreng">Mie Goreng</option>
                    <option value="Soto Ayam">Soto Ayam</option>
                    <option value="Es Teh">Es Teh</option>
                </select>
            </div>

            <!-- Jumlah -->
            <div class="mb-4">
                <label class="form-label">Jumlah Pesanan</label>
                <input type="number" name="jumlah" class="form-control" min="1" placeholder="0" required>
            </div>

            <!-- Catatan -->
            <div class="mb-4">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: tidak pedas, dibungkus..."></textarea>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-pesan">
                PESAN SEKARANG
            </button>

        </form>
    </div>

</body>
</html>