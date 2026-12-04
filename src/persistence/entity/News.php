<?php
class News {
    private int $id = 0;
    private string $title = "";
    private string $summary = "";
    private string $publish_date = "";

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function getSummary(): string { return $this->summary; }
    public function setSummary(string $summary): void { $this->summary = $summary; }
    public function getPublishDate(): string { return $this->publish_date; }
    public function setPublishDate(string $publish_date): void { $this->publish_date = $publish_date; }
}