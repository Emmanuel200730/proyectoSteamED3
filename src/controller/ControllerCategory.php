<?php
class ControllerCategory extends Controller
{
    private static ?ControllerCategory $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryCategory();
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
        if ($object->getName() === "") throw new Exception("El nombre de la categoría es obligatorio");
        if ($object->getDescription() === "") throw new Exception("La descripción es obligatoria");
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
        require_once("./view/category/mainCategoryView.php");
    }

    public function new(): void
    {
        $this->checkAuth();
        $titleDlg = "Agregar Categoría";
        $obj = new Category();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj->setId((int)$_POST["id"]);
                $obj->setName($_POST["name"]);
                $obj->setDescription($_POST["description"]);
                $this->save($obj);
                header("Location: " . BASE_URL . "/category/main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/category/dataCategoryView.php");
    }

    public function edit(): void
    {
        $this->checkAuth();
        $titleDlg = "Editar Categoría";
        $obj = new Category();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $obj = $this->getRepository()->getById((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/category/dataCategoryView.php");
    }

    public function delete(): void
    {
        $this->checkAuth();
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {}
        header("Location: " . BASE_URL . "/category/main");
        exit;
    }
}