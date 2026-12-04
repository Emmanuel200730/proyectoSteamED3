<?php
class Review {
    private int $id = 0;
    private string $game_title = "";
    private string $author = "";
    private int $rating = 10;
    private string $comment = "";

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getGameTitle(): string { return $this->game_title; }
    public function setGameTitle(string $game_title): void { $this->game_title = $game_title; }
    public function getAuthor(): string { return $this->author; }
    public function setAuthor(string $author): void { $this->author = $author; }
    public function getRating(): int { return $this->rating; }
    public function setRating(int $rating): void { $this->rating = $rating; }
    public function getComment(): string { return $this->comment; }
    public function setComment(string $comment): void { $this->comment = $comment; }
}