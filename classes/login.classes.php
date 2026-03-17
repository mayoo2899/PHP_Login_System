<?php

class Login extends Dbh {

    protected function getUser(string $email): array|false {
        $sql  = "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
}
