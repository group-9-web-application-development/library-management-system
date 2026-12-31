
<?php

class AuthController
{
    public function register()
    {
        $errors = [];
        $success = '';
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $old = $_POST;

            // Kiểm tra thông tin
            if ($fullName === '') {
                $errors[] = 'Please enter your full name.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email address.';
            }

            if ($phone === '') {
                $errors[] = 'Please enter your phone number.';
            }

            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match.';
            }

            if (empty($_POST['agree_rules'])) {
                $errors[] = 'You must agree to the library rules.';
            }

            // Lưu tài khoản
            if (empty($errors)) {

                $user = new User();

                if ($user->emailExists($email)) {
                    $errors[] = 'Email already exists.';
                } else {

                    $passwordHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $user->createMember(
                        $fullName,
                        $email,
                        $phone,
                        $passwordHash
                    );

                    $success = 'Registration successful!';
                    $old = [];
                }
            }
        }

        require APP_ROOT . '/views/auth/register.php';
    }
}
