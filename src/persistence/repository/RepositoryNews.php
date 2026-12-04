<?php
class RepositoryNews extends Repository {
    public function __construct() { $this->table = "news"; }

    protected function toObject($row): object {
        $obj = new News();
        $obj->setId((int)$row["id"]);
        $obj->setTitle($row["title"]);
        $obj->setSummary($row["summary"]);
        $obj->setPublishDate($row["publish_date"]);
        return $obj;
    }

    protected function toArray($object): array {
        return [
            "id" => $object->getId(),
            "title" => $object->getTitle(),
            "summary" => $object->getSummary(),
            "publish_date" => $object->getPublishDate()
        ];
    }
}