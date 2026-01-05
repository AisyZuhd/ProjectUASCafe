<?php
class Controller {
    // Fungsi untuk memanggil View
    public function view($view, $data = []) {
        require_once '../app/views/' . $view . '.php';
    }

    // Helper untuk render layout lengkap (Header + View + Footer)
    public function viewLayout($view, $data = []) {
        $this->view('templates/header', $data);
        $this->view($view, $data);
        $this->view('templates/footer');
    }

    // Fungsi untuk memanggil Model
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model;
    }
}