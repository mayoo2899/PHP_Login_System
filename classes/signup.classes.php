<?php

class Signup extends Dbh {

    protected function isEmailTaken(string $email): bool {
        $sql  = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }

    protected function createUser(string $name, string $email, string $hashedPassword): void {
        $sql  = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$name, $email, $hashedPassword]);
    }
}
