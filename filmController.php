<?php
require_once 'config/database.php';
require_once 'models/Film.php';

class FilmController {
    private $film;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->film = new Film($db);
    }

    public function index() {
        return $this->film->readAll();
    }

    public function store($data) {
        $this->film->title = $data['title'];
        $this->film->description = $data['description'];
        $this->film->genre = $data['genre'];
        $this->film->release_year = $data['release_year'];
        $this->film->cover_image = $data['cover_image'];
        $this->film->price = $data['price'];
        $this->film->created_at = date('Y-m-d H:i:s');
        return $this->film->create();
    }

    public function update($data) {
        $this->film->id = $data['id'];
        $this->film->title = $data['title'];
        $this->film->description = $data['description'];
        $this->film->genre = $data['genre'];
        $this->film->release_year = $data['release_year'];
        $this->film->cover_image = $data['cover_image'];
        $this->film->price = $data['price'];
        return $this->film->update();
    }

    public function delete($id) {
        $this->film->id = $id;
        return $this->film->delete();
    }
}
?>
