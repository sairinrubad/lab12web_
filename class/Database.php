<?php
/**
 * Class Database - pembungkus koneksi MySQLi (Praktikum 10).
 * Properti koneksi bersifat private (enkapsulasi dipertahankan);
 * endpoint API memakai method publik di bawah ini.
 */
class Database
{
    private mysqli $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset('utf8mb4');
    }

    /** @return array<int,array<string,mixed>> */
    public function getAllArticles(): array
    {
        $result = $this->conn->query('SELECT id, judul, isi FROM artikel ORDER BY id DESC');
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getArticle(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, judul, isi FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArticle(string $judul, string $isi): int
    {
        $stmt = $this->conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)');
        $stmt->bind_param('ss', $judul, $isi);
        $stmt->execute();
        return (int) $stmt->insert_id;
    }

    /** @return int jumlah baris terpengaruh */
    public function updateArticle(int $id, string $judul, string $isi): int
    {
        $stmt = $this->conn->prepare('UPDATE artikel SET judul = ?, isi = ? WHERE id = ?');
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /** @return int jumlah baris terpengaruh */
    public function deleteArticle(int $id): int
    {
        $stmt = $this->conn->prepare('DELETE FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function findUser(string $username): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, username, nama, password_hash FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }
}
