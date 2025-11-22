<?php
require_once '../app/models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function login() {
        // Si ya hay sesión, ir al dashboard
        if(isset($_SESSION['user_id'])) {
            header("Location: index.php?action=dashboard");
            exit;
        }

        // Procesar POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->user->emailExists()) {
                // Verificar pass contra el hash almacenado
                if (password_verify($password, $this->user->password_hash)) {
                    $_SESSION['user_id'] = $this->user->id;
                    $_SESSION['user_name'] = $this->user->nombre_completo;
                    $_SESSION['user_rol'] = $this->user->rol;
                    
                    header("Location: index.php?action=dashboard");
                } else {
                    $error = "Contraseña incorrecta.";
                    require '../app/views/auth/login.php';
                }
            } else {
                $error = "El correo no está registrado.";
                require '../app/views/auth/login.php';
            }
        } else {
            // Mostrar vista
            require '../app/views/auth/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->nombre_completo = $_POST['nombre'];
            $this->user->email = $_POST['email'];
            $this->user->password = $_POST['password'];

            // Validación básica
            if($this->user->emailExists()){
                $error = "El correo ya está en uso.";
                require '../app/views/auth/register.php';
                return;
            }

            if($this->user->registrar()) {
                header("Location: index.php?action=login&msg=registrado");
            } else {
                $error = "Error al registrar usuario.";
                require '../app/views/auth/register.php';
            }
        } else {
            require '../app/views/auth/register.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
?>