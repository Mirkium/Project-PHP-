<?php

class Movie
{
    public int $id;
    public string $name;
    public int $publish_year;
    public int $nb_like;
    public bool $is_liked;
    public array $comments;

    public function __construct(
        int $id,
        string $name,
        int $publish_year,
        int $nb_like = 0,
        bool $is_liked = false,
        array $comments = []
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->publish_year = $publish_year;
        $this->nb_like = $nb_like;
        $this->is_liked = $is_liked;
        $this->comments = $comments;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "publish_year" => $this->publish_year,
            "nb_like" => $this->nb_like,
            "is_liked" => $this->is_liked,
            "comments" => $this->comments
        ];
    }
}