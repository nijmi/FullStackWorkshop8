<?php

class Student {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $sql = "SELECT * FROM students";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find($id) {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $email, $course) {
        $sql = "INSERT INTO students (name,email,course) VALUES (?,?,?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $email, $course]);
    }

    public function update($id, $name, $email, $course) {
        $sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $email, $course, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM students WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}
