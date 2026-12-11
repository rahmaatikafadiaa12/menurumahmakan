<?php
include "koneksi.php";

$nama = $_POST['nama'];
$hp = $_POST['hp'];
$menu = $_POST['menu'];
$jumlah = $_POST['jumlah'];
$catatan = $_POST['catatan'];

$query = "INSERT INTO pesanan (nama, hp, menu, jumlah, catatan)
          VALUES ('$nama', '$hp', '$menu', '$jumlah', '$catatan')";

if (mysqli_query($koneksi, $query)) {
    // Tampilan sukses tanpa tombol
    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>
            body {
                background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
            }
            .alert-box {
                background: white;
                padding: 50px 40px;
                border-radius: 20px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 500px;
                width: 90%;
            }
            h2 {
                color: #d81b60;
                font-weight: 700;
                margin-bottom: 20px;
            }
            p {
                color: #555;
                font-size: 18px;
                line-height: 1.6;
                margin-bottom: 0;
            }
        </style>
    </head>
    <body>
        <div class='alert-box'>
            <h2>PESANAN BERHASIL!</h2>
            <p>Silahkan tunggu di tempat,<br>terima kasih sudah memesan makanan di Rumah Makan Re N Ra.</p>
        </div>
    </body>
    </html>
    ";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>