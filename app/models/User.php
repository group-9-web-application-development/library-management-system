<?php

class User extends BaseModel
{
    public function emailExists($email)
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        return (bool) $statement->fetchColumn();
    }

    public function createMember($fullName, $email, $phone, $passwordHash)
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (role_id, full_name, email, phone, password, account_status)
             VALUES (:role_id, :full_name, :email, :phone, :password, :account_status)'
        );

        $statement->execute([
            'role_id' => 2,
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password' => $passwordHash,
            'account_status' => 'ACTIVE',
        ]);
    }
}
