<?php
class Game {
    private int $id = 0;
    private string $title = "";
    private string $genre = "";
    private string $developer = "";
    private float $price = 0.0;

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function getGenre(): string { return $this->genre; }
    public function setGenre(string $genre): void { $this->genre = $genre; }
    public function getDeveloper(): string { return $this->developer; }
    public function setDeveloper(string $developer): void { $this->developer = $developer; }
    public function getPrice(): float { return $this->price; }
    public function setPrice(float $price): void { $this->price = $price; }
}