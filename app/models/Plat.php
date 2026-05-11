<?php
declare(strict_types=1);

final class Plat
{
    public static function all(?int $categorieId = null, bool $onlyAvailable = true): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom FROM plats p LEFT JOIN categories c ON c.id = p.categorie_id';
        $where = [];
        $params = [];

        if ($onlyAvailable) {
            $where[] = 'p.disponible = 1';
        }

        if ($categorieId) {
            $where[] = 'p.categorie_id = ?';
            $params[] = $categorieId;
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY p.created_at DESC, p.nom ASC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function popular(int $limit = 4): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.*, c.nom AS categorie_nom FROM plats p
             LEFT JOIN categories c ON c.id = p.categorie_id
             WHERE p.disponible = 1
             ORDER BY p.id ASC LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.*, c.nom AS categorie_nom FROM plats p
             LEFT JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO plats (categorie_id, nom, description, prix, image, disponible, populaire)
             VALUES (:categorie_id, :nom, :description, :prix, :image, :disponible, :populaire)'
        );
        $stmt->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = Database::connection()->prepare(
            'UPDATE plats SET categorie_id = :categorie_id, nom = :nom, description = :description,
             prix = :prix, image = :image, disponible = :disponible, populaire = :populaire WHERE id = :id'
        );
        $stmt->execute($data);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM plats WHERE id = ?');
        $stmt->execute([$id]);
    }
}
