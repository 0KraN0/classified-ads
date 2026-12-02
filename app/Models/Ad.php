<?php
declare(strict_types=1);

final class Ad
{
    public function __construct(private PDO $db) {}

    public function all(?int $categoryId = null, ?string $search = null): array
    {
        $sql = 'SELECT a.id, a.title, a.description, a.price, a.city, a.created_at,
                       c.id AS category_id, c.name AS category_name, u.name AS author_name
                FROM ads a
                INNER JOIN categories c ON c.id = a.category_id
                LEFT JOIN users u ON u.id = a.user_id';
        $conditions = [];
        $parameters = [];

        if ($categoryId !== null) {
            $conditions[] = 'a.category_id = :category_id';
            $parameters['category_id'] = $categoryId;
        }

        if ($search !== null && $search !== '') {
            // Экранируем символы LIKE, чтобы пользователь искал их буквально.
            $escapedSearch = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $conditions[] = "a.title LIKE :search ESCAPE '!'";
            $parameters['search'] = '%' . $escapedSearch . '%';
        }

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY a.created_at DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT a.id, a.title, a.description, a.price, a.city, a.created_at,
                    a.user_id, c.id AS category_id, c.name AS category_name, u.name AS author_name
             FROM ads a INNER JOIN categories c ON c.id = a.category_id
             LEFT JOIN users u ON u.id = a.user_id WHERE a.id = :id'
        );
        $statement->execute(['id' => $id]);
        $ad = $statement->fetch();
        return $ad ?: null;
    }

    public function allByUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT a.id, a.title, a.price, a.city, a.created_at, c.name AS category_name
             FROM ads a INNER JOIN categories c ON c.id = a.category_id
             WHERE a.user_id = :user_id ORDER BY a.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function findOwned(int $id, int $userId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM ads WHERE id = :id AND user_id = :user_id');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        $ad = $statement->fetch();
        return $ad ?: null;
    }

    public function create(string $title, string $description, float $price, string $city, int $categoryId, int $userId): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO ads (title, description, price, city, category_id, user_id)
             VALUES (:title, :description, :price, :city, :category_id, :user_id)'
        );
        $statement->execute([
            'title' => $title, 'description' => $description, 'price' => $price,
            'city' => $city, 'category_id' => $categoryId, 'user_id' => $userId,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, string $title, string $description, float $price, string $city, int $categoryId): bool
    {
        $statement = $this->db->prepare(
            'UPDATE ads SET title = :title, description = :description, price = :price,
             city = :city, category_id = :category_id WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'title' => $title, 'description' => $description, 'price' => $price,
            'city' => $city, 'category_id' => $categoryId, 'id' => $id, 'user_id' => $userId,
        ]);
        return $statement->rowCount() > 0;
    }

    public function delete(int $id, int $userId): bool
    {
        $statement = $this->db->prepare('DELETE FROM ads WHERE id = :id AND user_id = :user_id');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }
}
