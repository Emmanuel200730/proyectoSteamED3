<?php
class ControllerNews extends Controller
{
    private static ?ControllerNews $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryNews();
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
        if ($object->getSummary() === "") throw new Exception("El resumen es obligatorio");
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
        require_once("./view/news/mainNewsView.php");
    }

    public function new(): void
    {
        $this->checkAuth();
        $titleDlg = "Publicar Noticia";
        $obj = new News();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj->setId((int)$_POST["id"]);
                $obj->setTitle($_POST["title"]);
                $obj->setSummary($_POST["summary"]);
                $obj->setPublishDate($_POST["publish_date"]);
                $this->save($obj);
                header("Location: " . BASE_URL . "/news/main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/news/dataNewsView.php");
    }

    public function edit(): void
    {
        $this->checkAuth();
        $titleDlg = "Editar Noticia";
        $obj = new News();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj = $this->getRepository()->getById((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/news/dataNewsView.php");
    }

    public function delete(): void
    {
        $this->checkAuth();
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {}
        header("Location: " . BASE_URL . "/news/main");
        exit;
    }
}