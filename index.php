<?php
include 'config/koneksi.php';
include 'model/database.php';

$db = new Database($pdo);
if (!empty($_POST['search_name'])) {
    $name = $_POST['search_name'];
    $data = $db->getByName($name);
} else {
    $data = $db->get();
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
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .list-siswa {
            width: 60%;
            border: 1px solid black;
            padding: 20px;
            border-radius: 10px;
        }

        .search {
            width: 28%;
            margin-bottom: 20px;
        }

        .search button,
        .search a {
            margin-left: 10px;
        }
    </style>
    <title>Form Siswa</title>
</head>

<body>
    <div class="container-fluid d-flex justify-content-center align-items-center">
        <form class="d-flex search" role="search" method="post">
            <input class="form-control me-2" type="search" name="search_name" placeholder="Find Your Name Dude 🥀" aria-label="Search" />
            <button class="btn btn-outline-success" type="submit">Search</button>
            <button class="btn btn-outline-success" type="submit"><i class="bi bi-arrow-clockwise"></i></button>
            <a class="btn btn-outline-success" href=" create.php"><i class=" bi bi-plus-square"></i></a>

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
                    <th scope="col">Created At</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($data as $columns) {
                    echo "<tr>";
                    echo "<th scope='row'>" . $columns['id'] . "</th>";
                    echo "<td>" . $columns['name'] . "</td>";
                    echo "<td>" . $columns['email'] . "</td>";
                    echo "<td>" . $columns['phone'] . "</td>";
                    echo "<td>" . $columns['createdAt'] . "</td>";
                    echo "<td> 
                    <a class='btn btn-outline-primary' href='update.php?id=" . $columns['id'] . "'><i class='bi bi-pencil-square'></i></a>
                    <a class='btn btn-outline-danger' href='delete.php?id=" . $columns['id'] . "' onclick=\"return confirm('Are you sure you want to delete this item?')\"><i class='bi bi-trash'></i></a>
                    </td>";

                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>