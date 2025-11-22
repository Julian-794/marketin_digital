<?php
class HomeController {
    public function index() {
        require '../app/views/home.php';
    }

    public function dashboard() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        require '../app/views/dashboard/index.php';
    }
}
?>