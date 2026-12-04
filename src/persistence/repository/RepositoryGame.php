<?php
class RepositoryGame extends Repository {
    public function __construct() { $this->table = "game"; }

    protected function toObject($row): object {
        $obj = new Game();
        $obj->setId((int)$row["id"]);
        $obj->setTitle($row["title"]);
        $obj->setGenre($row["genre"]);
        $obj->setDeveloper($row["developer"]);
        $obj->setPrice((float)$row["price"]);
        return $obj;
    }

    protected function toArray($object): array {
        return [
            "id" => $object->getId(),
            "title" => $object->getTitle(),
            "genre" => $object->getGenre(),
            "developer" => $object->getDeveloper(),
            "price" => $object->getPrice()
        ];
    }
}