<?php
class RepositoryReview extends Repository {
    public function __construct() { $this->table = "review"; }

    protected function toObject($row): object {
        $obj = new Review();
        $obj->setId((int)$row["id"]);
        $obj->setGameTitle($row["game_title"]);
        $obj->setAuthor($row["author"]);
        $obj->setRating((int)$row["rating"]);
        $obj->setComment($row["comment"]);
        return $obj;
    }

    protected function toArray($object): array {
        return [
            "id" => $object->getId(),
            "game_title" => $object->getGameTitle(),
            "author" => $object->getAuthor(),
            "rating" => $object->getRating(),
            "comment" => $object->getComment()
        ];
    }
}