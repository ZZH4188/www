<?php

require_once __DIR__ . '/../core/turnstile.php';

class LoginController extends Controller
{
    private $model;

    public function index()
    {
        if (!empty($_SESSION['staff'])) {

            header('Location: ' . BASE_URL);
            exit;

        }

        $this->view("login", []);
    }


    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                'Location: ' . BASE_URL . 'logincontroller/index'
            );

            exit;
        }

        $username = trim($_POST['username'] ?? '');

        $password = $_POST['password'] ?? '';

        $token = $_POST['cf-turnstile-response'] ?? '';


        // Check required fields
        if ($username === '' || $password === '') {

            $this->view("login", [
                'error' => 'Please enter your Staff ID and password.'
            ]);

            return;
        }


        // Verify Cloudflare CAPTCHA
        if (!verifyTurnstile($token)) {

            $this->view("login", [
                'error' => 'CAPTCHA verification failed. Please try again.'
            ]);

            return;
        }


        // Load Login Model
        $this->model = $this->model("loginmodel");

        $staff = $this->model->findStaff($username);


        // Verify username and password
        if (
            !$staff ||
            empty($staff['fld_staff_password']) ||
            !hash_equals(
                $staff['fld_staff_password'],
                md5($password)
            )
        ) {

            $this->view("login", [
                'error' => 'Invalid username or password.'
            ]);

            return;
        }


        // Verify staff role
        if (!in_array(
            $staff['fld_staff_role'],
            ['Admin', 'Normal Staff'],
            true
        )) {

            $this->view("login", [
                'error' => 'Invalid staff role.'
            ]);

            return;
        }


        session_regenerate_id(true);


        // Store authenticated staff information
        $_SESSION['staff'] = [

            'id' => $staff['fld_staff_num'],

            'name' => $staff['fld_staff_name'],

            'email' => $staff['fld_staff_email'],

            'role' => $staff['fld_staff_role']

        ];


        header('Location: ' . BASE_URL);

        exit;
    }


    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            exit;

        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );

        }

        session_destroy();

        header(
            'Location: ' . BASE_URL . 'logincontroller/index'
        );

        exit;
    }
}