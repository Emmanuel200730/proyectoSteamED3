<?php
/*
Este archivo tiene como finalidad realizar la carga de todas las clases necesarias para
ejecutar el proyecto
*/

/* Cargar utilidades */
require_once("./src/utils/SimpleLogger.php");

/* Cargando persistencia */
require_once("./src/persistence/MyConnection.php");

/* Cargando entidades */
require_once("./src/persistence/entity/User.php");
require_once("./src/persistence/entity/Category.php");
require_once("./src/persistence/entity/Game.php");
require_once("./src/persistence/entity/News.php");
require_once("./src/persistence/entity/Review.php");

/* Cargando repositorios */
require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositoryUser.php");
require_once("./src/persistence/repository/RepositoryCategory.php");
require_once("./src/persistence/repository/RepositoryGame.php");
require_once("./src/persistence/repository/RepositoryNews.php");
require_once("./src/persistence/repository/RepositoryReview.php");

/* Cargando controladores */
require_once("./src/controller/Controller.php");
require_once("./src/controller/ControllerUser.php");
require_once("./src/controller/ControllerCategory.php");
require_once("./src/controller/ControllerGame.php");
require_once("./src/controller/ControllerNews.php");
require_once("./src/controller/ControllerReview.php");

/* Cargamos controlador de vistas */
require_once("./src/FrontController.php");

/*
El segundo objetivo de este archivo es crear las instancias de las clases que vamos a
estar ocupando
*/

/* Cargar instancia de utilerías */
SimpleLogger::getInstance()->info("Se ha creado el logger con éxito", []);

/* Cargar la instancia de persistencia */
MyConnection::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con éxito", []);

/* Cargando instancias de controladores de vista */
$frontController = new FrontController();
SimpleLogger::getInstance()->info("Se ha creado el frontController con éxito", []);