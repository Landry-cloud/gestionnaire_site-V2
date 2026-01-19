<?php
class Task {
    private $id;
    private $description;
    private $date_creation;
    private $date_modification;
    
    public function __construct($data = []) {
        if (isset($data['id'])) $this->id = $data['id'];
        if (isset($data['description'])) $this->description = $data['description'];
        if (isset($data['date_creation'])) $this->date_creation = $data['date_creation'];
        if (isset($data['date_modification'])) $this->date_modification = $data['date_modification'];
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getDescription() { return $this->description; }
    public function getDateCreation() { return $this->date_creation; }
    public function getDateModification() { return $this->date_modification; }
    
    // Setters
    public function setDescription($description) {
        $this->description = trim($description);
    }
    
    public function toArray() {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'date_creation' => $this->date_creation,
            'date_modification' => $this->date_modification
        ];
    }
}
?>