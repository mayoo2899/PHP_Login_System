<?php

class LoginContr extends Login {

    private string $email;
    private string $password;

    public function __construct(string $email, string $password) {
        $this->email    = trim($email);
        $this->password = $password;
    }

    public function loginUser(): void {
        // Validate email format
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            header("Location: index.php?error=invalidemail&form=login");
            exit();
        }

        $user = $this->getUser($this->email);

        // Invalid credentials (user not found or wrong password)
        if (!$user || !password_verify($this->password, $user['password'])) {
            header("Location: index.php?error=wronglogin&form=login");
            exit();
        }

        // Start session and store user data
        session_start();
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        header("Location: dashboard.php");
        exit();
    }
}
