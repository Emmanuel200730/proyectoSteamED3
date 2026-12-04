<?php
class FrontController
{
    private $prefix;

    public function __construct()
    {
        // Detecta automáticamente el nombre de la carpeta en htdocs o servidor remoto
        $this->prefix = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    }

    // Función para obtener la ruta y rutear a la vista que corresponda
    public function getRoute()
    {
        $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
        $route = $this->prefix !== "" ? str_replace($this->prefix, "", $uri) : $uri;
        if ($route === "" || $route === false) {
            $route = "/";
        }

        switch ($route) {
            case "/metricas":
                require_once("./view/metricas.php");
                break;
            case "/noticias":
                require_once("./view/noticias.php");
                break;

            // Rutas de usuario (Login, Logout y gestión)
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;

            // Rutas CRUD Videojuegos (Protegido por sesión)
            case "/game/main":
                ControllerGame::getInstance()->main();
                break;
            case "/game/new":
                ControllerGame::getInstance()->new();
                break;
            case "/game/edit":
                ControllerGame::getInstance()->edit();
                break;
            case "/game/delete":
                ControllerGame::getInstance()->delete();
                break;

            // Rutas CRUD Categorías (Protegido por sesión)
            case "/category/main":
                ControllerCategory::getInstance()->main();
                break;
            case "/category/new":
                ControllerCategory::getInstance()->new();
                break;
            case "/category/edit":
                ControllerCategory::getInstance()->edit();
                break;
            case "/category/delete":
                ControllerCategory::getInstance()->delete();
                break;

            // Rutas CRUD Noticias (Protegido por sesión)
            case "/news/main":
                ControllerNews::getInstance()->main();
                break;
            case "/news/new":
                ControllerNews::getInstance()->new();
                break;
            case "/news/edit":
                ControllerNews::getInstance()->edit();
                break;
            case "/news/delete":
                ControllerNews::getInstance()->delete();
                break;

            // Rutas CRUD Reseñas
            case "/review/main":
                ControllerReview::getInstance()->main();
                break;
            case "/review/new":
                ControllerReview::getInstance()->new();
                break;
            case "/review/edit":
                ControllerReview::getInstance()->edit();
                break;
            case "/review/delete":
                ControllerReview::getInstance()->delete();
                break;

            // Vista principal por defecto
            case "/":
            default:
                require_once("./view/main.php");
                break;
        }
    }
}