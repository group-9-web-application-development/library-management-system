<?php

class AuthController extends Controller
{
    public function login()
    {
        $this->view('auth/login', ['title' => 'Đăng nhập']);
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/?openRegister=1');
        }

        $errors = [];
        $old = [
            'full_name' => '',
            'email' => '',
            'phone' => '',
            'agree_rules' => false,
        ];

        if (!isset($_SESSION['register_csrf_token']) || !is_string($_SESSION['register_csrf_token'])) {
            $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['register_csrf_token'];

        $created = false;

        $submittedToken = $_POST['csrf_token'] ?? '';
        if (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken)) {
            $errors[] = 'Your session expired. Please submit the form again.';
        }

        $rawFullName = $_POST['full_name'] ?? '';
        $rawEmail = $_POST['email'] ?? '';
        $rawPhone = $_POST['phone'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $agreeRules = isset($_POST['agree_rules']) && $_POST['agree_rules'] === '1';

        $fullName = is_string($rawFullName) ? trim($rawFullName) : '';
        $email = is_string($rawEmail) ? strtolower(trim($rawEmail)) : '';
        $phone = is_string($rawPhone) ? trim($rawPhone) : '';
        $password = is_string($password) ? $password : '';
        $confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

        $nameLength = preg_match_all('/./u', $fullName, $nameCharacters);
        if ($fullName === '' || $nameLength === false || $nameLength > 100) {
            $errors[] = 'Enter a full name of no more than 100 characters.';
        }
        if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if (!preg_match('/^[0-9+() -]{7,20}$/D', $phone)) {
            $errors[] = 'Enter a valid phone number.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }
        if (!$agreeRules) {
            $errors[] = 'You must agree to the library rules.';
        }

        $old = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'agree_rules' => $agreeRules,
        ];

        if (!$errors) {
            $user = new User();

            if ($user->emailExists($email)) {
                $errors[] = 'An account with this email already exists.';
            } else {
                try {
                    $user->createMember(
                        $fullName,
                        $email,
                        $phone,
                        password_hash($password, PASSWORD_DEFAULT)
                    );
                } catch (PDOException $exception) {
                    $isDuplicateEmail = $exception->getCode() === '23000'
                        && isset($exception->errorInfo[1])
                        && (int) $exception->errorInfo[1] === 1062;

                    if (!$isDuplicateEmail) {
                        throw $exception;
                    }

                    $errors[] = 'An account with this email already exists.';
                }

                if (!$errors) {
                    $created = true;
                }
            }
        }

        if (!$created) {
            $_SESSION['registration_errors'] = $errors;
            $_SESSION['registration_old'] = $old;
            redirect('/?openRegister=1');
        }

        $_SESSION['registration_success'] = 'Your account was created. You can now sign in.';
        unset($_SESSION['register_csrf_token']);
        redirect('/?openRegister=1');
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        redirect('/');
    }
}
