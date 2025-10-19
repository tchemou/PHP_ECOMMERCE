<?php
class AboutController {
    public function index() {
        $data = [
            'title' => 'À propos'
        ];
        $this->view('about/index', $data);
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
