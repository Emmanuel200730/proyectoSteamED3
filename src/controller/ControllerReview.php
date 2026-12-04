<?php
class ControllerReview extends Controller
{
    private static ?ControllerReview $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryReview();
    }

    protected function validate($object): bool
    {
        if ($object->getGameTitle() === "") throw new Exception("El juego es obligatorio");
        if ($object->getAuthor() === "") throw new Exception("El autor es obligatorio");
        if ($object->getComment() === "") throw new Exception("El comentario es obligatorio");
        return true;
    }

    public function main(): void
    {
        $list = [];
        $errors = [];
        try {
            $list = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/mainReviewView.php");
    }

    public function new(): void
    {
        $titleDlg = "Escribir Reseña";
        $obj = new Review();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj->setId((int)$_POST["id"]);
                $obj->setGameTitle($_POST["game_title"]);
                $obj->setAuthor($_POST["author"]);
                $obj->setRating((int)$_POST["rating"]);
                $obj->setComment($_POST["comment"]);
                $this->save($obj);
                header("Location: " . BASE_URL . "/review/main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/dataReviewView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar Reseña";
        $obj = new Review();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj = $this->getRepository()->getById((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/dataReviewView.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {}
        header("Location: " . BASE_URL . "/review/main");
        exit;
    }
}