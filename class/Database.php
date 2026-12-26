<?php
class Database
{
    private $conn;

    public function __construct()
    {
        $configPath = __DIR__ . '/../config.php';
        if (file_exists($configPath)) {
            require $configPath;
        } else {
            throw new Exception('File config.php tidak ditemukan.');
        }

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            throw new Exception('Koneksi database gagal: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    // --- Method Praktikum 10 (CRUD Artikel & Users) ---
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT * FROM artikel ORDER BY id DESC");
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function insertArtikel($judul, $isi)
    {
        return $this->insertArticle($judul, $isi);
    }

    public function updateArtikel($id, $judul, $isi)
    {
        return $this->updateArticle($id, $judul, $isi);
    }

    public function deleteArtikel($id)
    {
        return $this->deleteArticle($id);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function close()
    {
        $this->conn->close();
    }

    // --- Method Praktikum 11 (Autentikasi) ---
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // --- Method Praktikum 12 (REST API Artikel) ---
    public function getAllArticles()
    {
        $sql = "SELECT id, judul, isi, tanggal FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }
    // --- Method Praktikum 13 (Pagination & Pencarian AJAX) ---
    public function countArtikelByKeyword($keyword = '')
    {
        $like = '%' . $keyword . '%';
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?");
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $stmt->close();
        return $total;
    }

    public function getArtikelPaginated($keyword = '', $limit = 10, $offset = 0)
    {
        $like = '%' . $keyword . '%';
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi, tanggal FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();
        return $items;
    }
}
?>