<?php
class ControllerGame extends Controller
{
    private static ?ControllerGame $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryGame();
    }

    private function checkAuth(): void
    {
        if (!isset($_SESSION["login"])) {
            header("Location: " . BASE_URL . "/user/login");
            exit;
        }
    }

    protected function validate($object): bool
    {
        if ($object->getTitle() === "") throw new Exception("El título es obligatorio");
        if ($object->getGenre() === "") throw new Exception("El género es obligatorio");
        if ($object->getDeveloper() === "") throw new Exception("El desarrollador es obligatorio");
        return true;
    }

    public function main(): void
    {
        $this->checkAuth();
        $list = [];
        $errors = [];
        try {
            $list = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/game/mainGameView.php");
    }

    public function new(): void
    {
        $this->checkAuth();
        $titleDlg = "Agregar Videojuego";
        $obj = new Game();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj->setId((int)$_POST["id"]);
                $obj->setTitle($_POST["title"]);
                $obj->setGenre($_POST["genre"]);
                $obj->setDeveloper($_POST["developer"]);
                $obj->setPrice((float)$_POST["price"]);
                $this->save($obj);
                header("Location: " . BASE_URL . "/game/main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/game/dataGameView.php");
    }

    public function edit(): void
    {
        $this->checkAuth();
        $titleDlg = "Editar Videojuego";
        $obj = new Game();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj = $this->getRepository()->getById((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/game/dataGameView.php");
    }

    public function delete(): void
    {
        $this->checkAuth();
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            // Log automático en repositorio
        }
        header("Location: " . BASE_URL . "/game/main");
        exit;
    }
}