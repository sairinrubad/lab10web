<?php
/**
 * Class Database - pengelola koneksi dan operasi data (MySQLi).
 *
 * Semua operasi yang menerima input memakai prepared statement.
 * Nama tabel dan kolom dibatasi lewat whitelist ($schema) karena identifier
 * tidak dapat diperlakukan sebagai parameter prepared statement.
 */
class Database
{
    protected $conn;

    // Whitelist tabel => kolom yang boleh diisi.
    private $schema = [
        "users"    => ["nama", "email"],
        "kategori" => ["nama"],
        "artikel"  => ["judul", "kategori_id", "status", "tag", "isi"]
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    // Hanya untuk SQL statis (tanpa input pengguna).
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- Operasi khusus tabel users (sesuai modul) ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /* ---------- Operasi generik (dipakai module artikel & kategori) ---------- */

    private function checkTable($table, array $data = [])
    {
        if (!isset($this->schema[$table])) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        foreach (array_keys($data) as $col) {
            if (!in_array($col, $this->schema[$table], true)) {
                throw new InvalidArgumentException("Kolom tidak diizinkan.");
            }
        }
    }

    private function types(array $values)
    {
        $types = "";
        foreach ($values as $v) {
            $types .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $types;
    }

    public function all($table, $orderBy = "id ASC")
    {
        $this->checkTable($table);
        if (!preg_match('/^[a-z_]+( (ASC|DESC))?$/i', $orderBy)) {
            throw new InvalidArgumentException("Urutan tidak valid.");
        }
        $result = $this->conn->query("SELECT * FROM `$table` ORDER BY $orderBy");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE id = ? LIMIT 1");
        $id = (int)$id;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function exists($table, $column, $value, $exceptId = 0)
    {
        $this->checkTable($table, [$column => $value]);
        $stmt = $this->conn->prepare("SELECT id FROM `$table` WHERE `$column` = ? AND id <> ? LIMIT 1");
        $value = (string)$value;
        $exceptId = (int)$exceptId;
        $stmt->bind_param("si", $value, $exceptId);
        $stmt->execute();
        $stmt->store_result();
        $found = $stmt->num_rows > 0;
        $stmt->close();
        return $found;
    }

    public function insert($table, array $data)
    {
        $this->checkTable($table, $data);
        $cols   = array_keys($data);
        $values = array_values($data);
        $sql = "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`) VALUES ("
             . implode(", ", array_fill(0, count($cols), "?")) . ")";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($this->types($values), ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function update($table, array $data, $id)
    {
        $this->checkTable($table, $data);
        $set = [];
        foreach (array_keys($data) as $col) {
            $set[] = "`$col` = ?";
        }
        $values   = array_values($data);
        $values[] = (int)$id;
        $stmt = $this->conn->prepare("UPDATE `$table` SET " . implode(", ", $set) . " WHERE id = ?");
        $stmt->bind_param($this->types($values), ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("DELETE FROM `$table` WHERE id = ?");
        $id = (int)$id;
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /* ---------- Query khusus (JOIN) tanpa input pengguna ---------- */

    public function getArtikel()
    {
        $sql = "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
                FROM artikel a
                LEFT JOIN kategori k ON k.id = a.kategori_id
                ORDER BY a.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriDenganJumlah()
    {
        $sql = "SELECT k.id, k.nama, COUNT(a.id) AS jumlah
                FROM kategori k
                LEFT JOIN artikel a ON a.kategori_id = k.id
                GROUP BY k.id, k.nama
                ORDER BY k.nama ASC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
