<?php
    include 'config/koneksi.php';

    if(!empty($_POST['search_name'])){
        $name = $_POST['search_name'];

        $result = $pdo->prepare("SELECT * FROM students WHERE name LIKE :name");
        $result->execute([':name' => "%$name%"]);
        $data = $result->fetchAll(PDO::FETCH_ASSOC);

    }else{
        $result = $pdo->prepare("SELECT * FROM students");
        $result->execute();
        $data = $result->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- link bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!--  link bootstrap icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .list-siswa{
            width: 50%;
            border: 1px solid black;
            padding: 20px;
            border-radius: 10px;
        }

        .search{
            width:25%;
            margin-bottom: 20px;
        }
        .search button{
            margin-left: 10px;
        }
    </style>
    <title>Form Siswa</title>
</head>
<body>
    <div class="container-fluid d-flex justify-content-center align-items-center">
        <form class="d-flex search" role="search" method="post">
        <input class="form-control me-2" type="search" name="search_name" placeholder="Find Your Name Dude 🥀" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
        <button class="btn btn-outline-success" type="submit"><i class="bi bi-arrow-clockwise"></i></button>
        </form>
    </div>
    <div class="list-siswa">
        <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($data as $columns){
                    echo "<tr>";
                    echo "<th scope='row'>".$columns['id']."</th>";
                    echo "<td>".$columns['name']."</td>";
                    echo "<td>".$columns['email']."</td>";
                    echo "<td>".$columns['phone']."</td>";
                    echo "</tr>";
                }      
            ?>
        </tbody>
        </table>
    </div>
</body>
</html>