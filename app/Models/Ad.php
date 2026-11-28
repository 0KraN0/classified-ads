<?php
declare(strict_types=1);

final class Ad
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        $statement = $this->db->query('SELECT id, title, description, price, city, created_at FROM ads ORDER BY created_at DESC');
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, title, description, price, city, created_at FROM ads WHERE id = :id');
        $statement->execute(['id' => $id]);
        $ad = $statement->fetch();
        return $ad ?: null;
    }

    public function create(string $title, string $description, float $price, string $city): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO ads (title, description, price, city) VALUES (:title, :description, :price, :city)'
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'price' => $price,
            'city' => $city,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
