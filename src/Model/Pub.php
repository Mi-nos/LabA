<?php

namespace App\Model;

use App\Service\Config;

class Pub
{
    private ?int $id = null;
    private ?string $subject = null;
    private ?string $content = null;
    private ?float $rating = null; // ocena 1.0 - 10.0

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Pub
    {
        $this->id = $id;

        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): Pub
    {
        $this->subject = $subject;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): Pub
    {
        $this->content = $content;

        return $this;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating($rating): Pub
    {
        if ($rating === '' || $rating === null) {
            $this->rating = null;
            return $this;
        }
        $r = (float)$rating;
        // clamp to 1..10 and round to 1 decimal as step 0.1
        if ($r < 1.0) { $r = 1.0; }
        if ($r > 10.0) { $r = 10.0; }
        $this->rating = round($r, 1);
        return $this;
    }

    public static function fromArray($array): Pub
    {
        $pub = new self();
        $pub->fill($array);

        return $pub;
    }

    public function fill($array): Pub
    {
        if (isset($array['id']) && ! $this->getId()) {
            $this->setId($array['id']);
        }
        if (isset($array['subject'])) {
            $this->setSubject($array['subject']);
        }
        if (isset($array['content'])) {
            $this->setContent($array['content']);
        }
        if (isset($array['rating'])) {
            $this->setRating($array['rating']);
        }

        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM pub';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $pubs = [];
        $postsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($postsArray as $postArray) {
            $pubs[] = self::fromArray($postArray);
        }

        return $pubs;
    }

    public static function find($id): ?Pub
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM pub WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $postArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (! $postArray) {
            return null;
        }
        $pub = Pub::fromArray($postArray);

        return $pub;
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (! $this->getId()) {
            $sql = "INSERT INTO pub (subject, content, rating) VALUES (:subject, :content, :rating)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'subject' => $this->getSubject(),
                'content' => $this->getContent(),
                'rating' => $this->getRating(),
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE pub SET subject = :subject, content = :content, rating = :rating WHERE id = :id";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':subject' => $this->getSubject(),
                ':content' => $this->getContent(),
                ':rating' => $this->getRating(),
                ':id' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = "DELETE FROM pub WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':id' => $this->getId(),
        ]);

        $this->setId(null);
        $this->setSubject(null);
        $this->setContent(null);
        $this->setRating(null);
    }
}