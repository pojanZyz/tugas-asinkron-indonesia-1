<?php
include 'config/koneksi.php';
include 'model/database.php';

$db = new Database($pdo);

// pastikan id ada
if (!isset($_GET['id'])) {
    die("Parameter ID tidak ditemukan!");
}

$id = $_GET['id'];
$data = $db->getById($id);

// pastikan data ada
if (!$data) {
    die("Data siswa tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $db->update($id, $name, $email, $phone);

    echo "<script>alert('Berhasil update');window.location='index.php';</script>";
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
        <h4 class="text-center mb-3">Edit Siswa</h4>
        <form action="" method="POST">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama..." value="<?= $data['name'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email..." value="<?= $data['email'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor telepon..." value="<?= $data['phone'] ?>" required>
            </div>

            <button type="submit" class="btn btn-primary btn-custom">Update</button>

        </form>
    </div>

</body>
</html>
