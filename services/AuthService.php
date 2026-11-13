<?php
class AuthService {
    private $userDAO;
    public function __construct() { $this->userDAO = new UserDAO(); }

    public function login($email, $password) {
        $user = $this->userDAO->findByEmail($email);
        // On vérifie avec password_hash (le nom de votre colonne)
        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['firstname'] = $user->firstname;
            $_SESSION['role'] = $user->role;
            return true;
        }
        return false;
    }

    public function register($username, $firstname, $lastname, $email, $password) {
        if ($this->userDAO->findByEmail($email)) return false;

        $user = new User([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => 'user'
        ]);
        return $this->userDAO->create($user);
    }

    public function logout() { session_destroy(); }
    public function isLoggedIn() { return isset($_SESSION['user_id']); }
}