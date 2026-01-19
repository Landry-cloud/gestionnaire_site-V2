<?php
require_once 'Task.php';

class TaskManager {
    private $pdo;
    
    public function __construct() {
        $this->pdo = Database::getInstance();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM taches ORDER BY date_creation DESC";
        $stmt = $this->pdo->query($sql);
        $tasks = [];
        
        while ($row = $stmt->fetch()) {
            $tasks[] = new Task($row);
        }
        
        return $tasks;
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM taches WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        if ($row = $stmt->fetch()) {
            return new Task($row);
        }
        
        return null;
    }
    
    public function add($description) {
        $sql = "INSERT INTO taches (description) VALUES (:description)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':description' => $description]);
        
        return $this->pdo->lastInsertId();
    }
    
    public function update($id, $description) {
        $sql = "UPDATE taches SET description = :description WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            ':description' => $description,
            ':id' => $id
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM taches WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
    
    public function getTaskCount() {
        $sql = "SELECT COUNT(*) as count FROM taches";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch()['count'];
    }
}
?>