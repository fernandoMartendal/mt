<?php

require_once __DIR__ . '/../core/Model.php';

class User extends Model {

    public function findByEmail($email) {

        $email = trim((string) $email);
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

}
