<?php
class User {
    public $id, $username, $email, $password, $role, $firstname, $lastname;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->username = $data['username'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password = $data['password_hash'] ?? $data['password'] ?? ''; // Attention : password_hash dans la DB
        $this->role = $data['role'] ?? 'user';
        $this->firstname = $data['firstname'] ?? '';
        $this->lastname = $data['lastname'] ?? '';
    }
}
