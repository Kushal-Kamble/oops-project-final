<?php
// ============================================
// classes/BaseModel.php
//
// OOPS CONCEPT 1 - ENCAPSULATION:
//   private $conn → bahar se direct access nahi
//
// OOPS CONCEPT 2 - ABSTRACTION:
//   getAll(), getById() etc. simple methods hain
//   Andar ka complex SQL hidden hai
//
// OOPS CONCEPT 3 - INHERITANCE (parent):
//   Student aur Payment dono is class ko extend karenge
//   Matlab dono ko ye sab methods FREE milenge
// ============================================

abstract class BaseModel {

    // ENCAPSULATION: private = sirf is class ke andar access hoga
    private $conn;

    // protected $table = child class mein set karenge (jaise 'students', 'payments')
    protected $table;

    // Constructor: jab bhi new ChildClass($conn) hoga, ye chalega
    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    // Protected: child classes use kar sakti hain, bahar nahi
    protected function getConn(): mysqli {
        return $this->conn;
    }

    // -----------------------------------------------
    // ABSTRACTION: Simple method, andar SQL hidden hai
    // -----------------------------------------------

    // Sab records laao
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ID se ek record laao
    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Delete karo
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Count karo
    public function count(): int {
        $r = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        return (int) $r->fetch_assoc()['total'];
    }
}