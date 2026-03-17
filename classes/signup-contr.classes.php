<?php

class SignupContr extends Signup {

    private string $name;
    private string $email;
    private string $password;
    private string $confirmPassword;

    public function __construct(string $name, string $email, string $password, string $confirmPassword) {
        $this->name            = trim($name);
        $this->email           = trim($email);
        $this->password        = $password;
        $this->confirmPassword = $confirmPassword;
    }

    public function signupUser(): void {
        // Validate email format
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            header("Location: index.php?error=invalidemail&form=signup");
            exit();
        }

        // Passwords must match
        if ($this->password !== $this->confirmPassword) {
            header("Location: index.php?error=passwordmatch&form=signup");
            exit();
        }

        // Minimum password length
        if (strlen($this->password) < 8) {
            header("Location: index.php?error=passwordlength&form=signup");
            exit();
        }

        // Email must not already exist
        if ($this->isEmailTaken($this->email)) {
            header("Location: index.php?error=emailtaken&form=signup");
            exit();
        }

        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
        $this->createUser($this->name, $this->email, $hashedPassword);

        header("Location: index.php?error=signupsuccess&form=signup");
        exit();
    }
}
