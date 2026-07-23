<?php
/**
 * Lightweight File-based DB Engine for fallback environment compatibility.
 * Provides identical PDO syntax for users, kategori, and produk CRUD.
 */

class FileDB {
    private $filePath;
    private $data = [];

    public function __construct($filePath) {
        $this->filePath = $filePath;
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        if (file_exists($filePath)) {
            $raw = file_get_contents($filePath);
            $this->data = json_decode($raw, true) ?: [];
        }
        $this->initDefaultData();
    }

    private function saveData() {
        file_put_contents($this->filePath, json_encode($this->data, JSON_PRETTY_PRINT));
    }

    private function initDefaultData() {
        $passHash = '$2y$10$1eSyp/M1OsqphLPDP0elLuJYMOogxS9Gb7NLUyjtG9IIfrZb4bwsy'; // admin123

        if (empty($this->data['users'])) {
            $this->data['users'] = [
                1 => ['id' => 1, 'username' => 'admin', 'password' => $passHash, 'nama_lengkap' => 'Administrator Utama', 'created_at' => date('Y-m-d H:i:s')],
                2 => ['id' => 2, 'username' => 'user2', 'password' => $passHash, 'nama_lengkap' => 'Admin Kasir', 'created_at' => date('Y-m-d H:i:s')]
            ];
        }
        if (empty($this->data['kategori'])) {
            $this->data['kategori'] = [
                1 => ['id' => 1, 'nama_kategori' => 'Aksesoris', 'created_at' => date('Y-m-d H:i:s')],
                2 => ['id' => 2, 'nama_kategori' => 'Oli', 'created_at' => date('Y-m-d H:i:s')],
                3 => ['id' => 3, 'nama_kategori' => 'Sparepart', 'created_at' => date('Y-m-d H:i:s')],
                4 => ['id' => 4, 'nama_kategori' => 'Helm', 'created_at' => date('Y-m-d H:i:s')],
                5 => ['id' => 5, 'nama_kategori' => 'Jaket', 'created_at' => date('Y-m-d H:i:s')]
            ];
        }
        if (empty($this->data['produk'])) {
            $this->data['produk'] = [
                1 => ['id' => 1, 'kode_produk' => 'P0001', 'nama_produk' => 'Helm Full Face Dark Edition', 'id_kategori' => 4, 'deskripsi' => 'Helm berkualitas tinggi dengan visor anti gores.', 'gambar' => 'helm.png', 'created_at' => date('Y-m-d H:i:s')],
                2 => ['id' => 2, 'kode_produk' => 'P0002', 'nama_produk' => 'Sarung Tangan Racing Leather', 'id_kategori' => 1, 'deskripsi' => 'Sarung tangan berbahan kulit asli nyaman dipakai.', 'gambar' => 'sarung_tangan.png', 'created_at' => date('Y-m-d H:i:s')],
                3 => ['id' => 3, 'kode_produk' => 'P0003', 'nama_produk' => 'Oli Matic Synthetic 1L', 'id_kategori' => 2, 'deskripsi' => 'Oli pelumas mesin matic performa tinggi.', 'gambar' => 'oli_matic.png', 'created_at' => date('Y-m-d H:i:s')]
            ];
        }
        $this->saveData();
    }

    public function query($sql) {
        $stmt = new FileDBStatement($this, $sql);
        $stmt->execute();
        return $stmt;
    }

    public function prepare($sql) {
        return new FileDBStatement($this, $sql);
    }

    public function exec($sql) {
        $stmt = $this->prepare($sql);
        $stmt->execute();
        return 1;
    }

    public function getTableData($table) {
        return $this->data[$table] ?? [];
    }

    public function setTableData($table, $data) {
        $this->data[$table] = $data;
        $this->saveData();
    }

    public function getNextId($table) {
        $items = $this->getTableData($table);
        if (empty($items)) return 1;
        $keys = array_keys($items);
        return max($keys) + 1;
    }
}

class FileDBStatement {
    private $db;
    private $sql;
    private $results = [];

    public function __construct($db, $sql) {
        $this->db = $db;
        $this->sql = trim($sql);
    }

    public function execute($params = []) {
        $sql = $this->sql;

        // COUNT(*) queries
        if (preg_match('/SELECT\s+COUNT\(\*\)\s+(?:as\s+(\w+)\s+)?FROM\s+(\w+)/i', $sql, $m)) {
            $alias = $m[1] ?: 'cnt';
            $table = $m[2];
            $count = count($this->db->getTableData($table));
            $this->results = [[$alias => $count, 'cnt' => $count]];
            return true;
        }

        // SELECT users WHERE username = ?
        if (preg_match('/SELECT\s+.*?\s+FROM\s+users\s+WHERE\s+username\s*=\s*\?/i', $sql)) {
            $username = $params[0] ?? '';
            $users = $this->db->getTableData('users');
            $this->results = [];
            foreach ($users as $u) {
                if ($u['username'] === $username) {
                    $this->results[] = $u;
                }
            }
            return true;
        }

        // SELECT users WHERE id = ?
        if (preg_match('/SELECT\s+.*?\s+FROM\s+users\s+WHERE\s+id\s*=\s*\?/i', $sql)) {
            $id = $params[0] ?? 0;
            $users = $this->db->getTableData('users');
            $this->results = [];
            foreach ($users as $u) {
                if ($u['id'] == $id) {
                    $this->results[] = $u;
                }
            }
            return true;
        }

        // SELECT users
        if (preg_match('/SELECT\s+.*?\s+FROM\s+users(?!\s+WHERE)/i', $sql)) {
            $this->results = array_values($this->db->getTableData('users'));
            return true;
        }

        // SELECT kategori WHERE id = ?
        if (preg_match('/SELECT\s+.*?\s+FROM\s+kategori\s+WHERE\s+id\s*=\s*\?/i', $sql)) {
            $id = $params[0] ?? 0;
            $kategori = $this->db->getTableData('kategori');
            $this->results = [];
            foreach ($kategori as $k) {
                if ($k['id'] == $id) {
                    $this->results[] = $k;
                }
            }
            return true;
        }

        // SELECT kategori
        if (preg_match('/SELECT\s+.*?\s+FROM\s+kategori(?!\s+WHERE)/i', $sql)) {
            $this->results = array_values($this->db->getTableData('kategori'));
            return true;
        }

        // SELECT produk with JOIN kategori or WHERE
        if (preg_match('/SELECT\s+.*?\s+FROM\s+produk/i', $sql)) {
            $produk = $this->db->getTableData('produk');
            $kategori = $this->db->getTableData('kategori');
            $katMap = [];
            foreach ($kategori as $k) {
                $katMap[$k['id']] = $k['nama_kategori'];
            }

            $list = [];
            foreach ($produk as $p) {
                $p['nama_kategori'] = $katMap[$p['id_kategori']] ?? 'Uncategorized';
                $list[] = $p;
            }

            // Filter if WHERE id = ?
            if (preg_match('/WHERE\s+p?\.?id\s*=\s*\?/i', $sql)) {
                $id = $params[0] ?? 0;
                $filtered = [];
                foreach ($list as $p) {
                    if ($p['id'] == $id) $filtered[] = $p;
                }
                $list = $filtered;
            }
            // Filter if WHERE id_kategori = ?
            elseif (preg_match('/WHERE\s+p?\.?id_kategori\s*=\s*\?/i', $sql)) {
                $katId = $params[0] ?? 0;
                $filtered = [];
                foreach ($list as $p) {
                    if ($p['id_kategori'] == $katId) $filtered[] = $p;
                }
                $list = $filtered;
            }

            $this->results = array_values($list);
            return true;
        }

        // INSERT INTO users
        if (preg_match('/INSERT\s+INTO\s+users\s*\((.*?)\)\s*VALUES\s*\((.*?)\)/i', $sql, $m)) {
            $cols = array_map('trim', explode(',', $m[1]));
            $newId = $this->db->getNextId('users');
            $row = ['id' => $newId, 'created_at' => date('Y-m-d H:i:s')];
            foreach ($cols as $idx => $col) {
                $row[$col] = $params[$idx] ?? '';
            }
            $data = $this->db->getTableData('users');
            $data[$newId] = $row;
            $this->db->setTableData('users', $data);
            return true;
        }

        // INSERT INTO kategori
        if (preg_match('/INSERT\s+INTO\s+kategori\s*\((.*?)\)\s*VALUES\s*\((.*?)\)/i', $sql, $m)) {
            $cols = array_map('trim', explode(',', $m[1]));
            $newId = $this->db->getNextId('kategori');
            $row = ['id' => $newId, 'created_at' => date('Y-m-d H:i:s')];
            foreach ($cols as $idx => $col) {
                $row[$col] = $params[$idx] ?? '';
            }
            $data = $this->db->getTableData('kategori');
            $data[$newId] = $row;
            $this->db->setTableData('kategori', $data);
            return true;
        }

        // INSERT INTO produk
        if (preg_match('/INSERT\s+INTO\s+produk\s*\((.*?)\)\s*VALUES\s*\((.*?)\)/i', $sql, $m)) {
            $cols = array_map('trim', explode(',', $m[1]));
            $newId = $this->db->getNextId('produk');
            $row = ['id' => $newId, 'created_at' => date('Y-m-d H:i:s')];
            foreach ($cols as $idx => $col) {
                $row[$col] = $params[$idx] ?? '';
            }
            $data = $this->db->getTableData('produk');
            $data[$newId] = $row;
            $this->db->setTableData('produk', $data);
            return true;
        }

        // UPDATE produk SET ... WHERE id = ?
        if (preg_match('/UPDATE\s+produk\s+SET\s+(.*?)\s+WHERE\s+id\s*=\s*\?/i', $sql, $m)) {
            $setParts = array_map('trim', explode(',', $m[1]));
            $id = end($params);
            $data = $this->db->getTableData('produk');
            if (isset($data[$id])) {
                foreach ($setParts as $idx => $part) {
                    list($col) = array_map('trim', explode('=', $part));
                    $data[$id][$col] = $params[$idx];
                }
                $this->db->setTableData('produk', $data);
            }
            return true;
        }

        // DELETE FROM kategori WHERE id = ?
        if (preg_match('/DELETE\s+FROM\s+kategori\s+WHERE\s+id\s*=\s*\?/i', $sql)) {
            $id = $params[0] ?? 0;
            $data = $this->db->getTableData('kategori');
            unset($data[$id]);
            $this->db->setTableData('kategori', $data);
            return true;
        }

        // DELETE FROM produk WHERE id = ?
        if (preg_match('/DELETE\s+FROM\s+produk\s+WHERE\s+id\s*=\s*\?/i', $sql)) {
            $id = $params[0] ?? 0;
            $data = $this->db->getTableData('produk');
            unset($data[$id]);
            $this->db->setTableData('produk', $data);
            return true;
        }

        return true;
    }

    public function fetchAll() {
        return $this->results;
    }

    public function fetch() {
        return $this->results[0] ?? false;
    }
}
