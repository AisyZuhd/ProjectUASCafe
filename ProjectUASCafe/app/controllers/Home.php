<?php
class Home extends Controller
{
    public function index()
    {
        // Logic no_meja session dihapus untuk memaksa input manual

        $data['judul'] = 'Home';
        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}
