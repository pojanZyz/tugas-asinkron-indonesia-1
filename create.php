<?php
    include 'config/koneksi.php';
    include 'model/database.php';

    $db = new Database($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $db->create($name, $email, $phone);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
        }
        .card {
            width: 420px;
            border-radius: 15px;
            padding: 20px 25px;
        }
        .btn-custom {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    
    <div class="card shadow">
        <h4 class="text-center mb-3">Tambah Siswa Baru</h4>
        <form action="" method="POST">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor telepon..." required>
            </div>

            <button type="submit" class="btn btn-success btn-custom">Simpan</button>

        </form>
    </div>

</body>
</html>
