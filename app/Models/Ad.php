<?php
declare(strict_types=1);

final class Ad
{
    public function __construct(private PDO $db) {}

    public function all(?int $categoryId = null): array
    {
        $sql = 'SELECT a.id, a.title, a.description, a.price, a.city, a.created_at,
                       c.id AS category_id, c.name AS category_name, u.name AS author_name
                FROM ads a
                INNER JOIN categories c ON c.id = a.category_id
                LEFT JOIN users u ON u.id = a.user_id';
        if ($categoryId !== null) {
            $sql .= ' WHERE a.category_id = :category_id';
        }
        $sql .= ' ORDER BY a.created_at DESC';

        $statement = $this->db->prepare($sql);
        if ($categoryId !== null) {
            $statement->execute(['category_id' => $categoryId]);
        } else {
            $statement->execute();
        }
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT a.id, a.title, a.description, a.price, a.city, a.created_at,
                    c.id AS category_id, c.name AS category_name, u.name AS author_name
             FROM ads a
             INNER JOIN categories c ON c.id = a.category_id
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.id = :id'
        );
        $statement->execute(['id' => $id]);
        $ad = $statement->fetch();
        return $ad ?: null;
    }

    public function create(
        string $title,
        string $description,
        float $price,
        string $city,
        int $categoryId,
        int $userId
    ): int {
        $statement = $this->db->prepare(
            'INSERT INTO ads (title, description, price, city, category_id, user_id)
             VALUES (:title, :description, :price, :city, :category_id, :user_id)'
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'price' => $price,
            'city' => $city,
            'category_id' => $categoryId,
            'user_id' => $userId,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
