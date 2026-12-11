<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: #ffe6f2;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #d63384;
            margin-bottom: 30px;
        }

        .menu-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .card {
            width: 250px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(255, 102, 153, 0.3);
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
            text-align: center;
        }

        .name {
            font-size: 20px;
            font-weight: bold;
            color: #c2185b;
        }

        .price {
            color: gray;
            margin-bottom: 15px;
        }

        .btn {
            background: #ff66a3;
            color: white;
            padding: 10px 20px;
            display: inline-block;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e0558c;
        }
    </style>
</head>
<body>

<h1>Daftar Menu Rumah Makan Re N Ra</h1>

<div class="menu-container">

    <!-- MENU 1 -->
    <div class="card">
        <img src="Ayam_Geprek.jpeg" alt="Ayam Geprek">
        <div class="card-content">
            <div class="name">Ayam Geprek</div>
            <div class="price">Rp 10.000</div>
            <a href="form_pemesan.php" class="btn">Pesan</a>
        </div>
    </div>

    <!-- MENU 2 -->
    <div class="card">
        <img src="Soto_Ayam.jpg" alt="Soto Ayam">
        <div class="card-content">
            <div class="name">Soto Ayam</div>
            <div class="price">Rp 12.000</div>
            <a href="form_pemesan.php" class="btn">Pesan</a>
        </div>
    </div>

    <!-- MENU 3 -->
    <div class="card">
        <img src="Es_Teh.jpg" alt="Es Teh">
        <div class="card-content">
            <div class="name">Es Teh</div>
            <div class="price">Rp 5.000</div>
            <a href="form_pemesan.php" class="btn">Pesan</a>
        </div>
    </div>
    <!-- MENU 4 -->
    <div class="card">
        <img src="Mie.jpg" alt="Es Teh">
        <div class="card-content">
            <div class="name">Mie</div>
            <div class="price">Rp 18.000</div>
            <a href="form_pemesan.php" class="btn">Pesan</a>
        </div>
    </div>
    <!-- MENU 5 -->
    <div class="card">
        <img src="Nasi_Goreng.jpg" alt="Es Teh">
        <div class="card-content">
            <div class="name">Nasi Goreng</div>
            <div class="price">Rp 22.000</div>
            <a href="form_pemesan.php" class="btn">Pesan</a>
        </div>
    </div>

</div>

</body>
</html>