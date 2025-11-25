<?php
    class Database{
        protected $pdo;
        public function __construct($pdo)
        {
            $this->pdo = $pdo;
        }

        public function get(){
            $data = $this->pdo->prepare("SELECT * FROM students");
            $data->execute();
            return $data->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getByName($name){
            $data = $this->pdo->prepare("SELECT * FROM students WHERE name LIKE :name");
            $data->execute([':name' => "%$name%"]);
            return $data->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public function getById($id){
            $data = $this->pdo->prepare("SELECT * FROM students WHERE id = :id");
            $data->execute([':id' => $id]);
            return $data->fetch(PDO::FETCH_ASSOC);
        }

        public function create($name, $email, $phone){
            $data = $this->pdo->prepare("INSERT INTO students (name, email, phone) VALUES (:name, :email, :phone)");
            $data->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone
            ]);

            header("Location: index.php");
            exit;
        }

        public function update($id, $name, $email, $phone){
            $data = $this->pdo->prepare("UPDATE students SET name = :name, email = :email, phone = :phone WHERE id = :id");
            $data->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone
            ]);

            header("Location: index.php");
            exit;
        }

        public function delete($id){
            $data = $this->pdo->prepare("DELETE FROM students WHERE id = :id");
            $data->execute([':id' => $id]);

            header("Location: index.php");
            exit;
        }
    }
?>