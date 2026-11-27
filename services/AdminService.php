<?php
class AdminService {
    private $adminDAO;

    public function __construct() {
        $this->adminDAO = new AdminDAO();
    }

    public function getDashboardStats() {
        return [
            'totalUsers' => $this->adminDAO->countUsers(),
            'totalMovies' => $this->adminDAO->countMovies(),
            'totalFavorites' => $this->adminDAO->countFavorites()
        ];
    }

    public function getAllUsers() {
        return $this->adminDAO->getAllUsers();
    }

    public function deleteUser($id) {
        return $this->adminDAO->deleteUser($id);
    }

    public function deleteMovie($id) {
        return $this->adminDAO->deleteMovie($id);
    }
}