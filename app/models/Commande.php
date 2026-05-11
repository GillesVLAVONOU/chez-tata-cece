<?php
declare(strict_types=1);

final class Commande
{
    public static function create(array $data, array $items): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO commandes (client_nom, telephone, adresse, mode_livraison, commentaire, total, statut)
                 VALUES (:client_nom, :telephone, :adresse, :mode_livraison, :commentaire, :total, :statut)'
            );
            $stmt->execute($data);
            $commandeId = (int) $pdo->lastInsertId();

            foreach ($items as $item) {
                CommandeDetail::create($commandeId, (int) $item['id'], (int) $item['quantite'], (float) $item['prix']);
            }

            $pdo->commit();
            return $commandeId;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM commandes ORDER BY created_at DESC')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM commandes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function latestId(): int
    {
        return (int) Database::connection()
            ->query('SELECT COALESCE(MAX(id), 0) FROM commandes')
            ->fetchColumn();
    }

    public static function afterId(int $id): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, client_nom, telephone, total, statut, created_at
             FROM commandes
             WHERE id > ?
             ORDER BY id ASC
             LIMIT 10'
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public static function stats(): array
    {
        $pdo = Database::connection();
        return [
            'commandes' => (int) $pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn(),
            'revenu' => (float) $pdo->query('SELECT COALESCE(SUM(total), 0) FROM commandes')->fetchColumn(),
            'plats' => (int) $pdo->query('SELECT COUNT(*) FROM plats')->fetchColumn(),
            'attente' => (int) $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'En cours'")->fetchColumn(),
        ];
    }

    public static function updateStatus(int $id, string $status): void
    {
        $allowed = ['En cours', 'En preparation', 'Livree'];
        if (!in_array($status, $allowed, true)) {
            return;
        }

        $stmt = Database::connection()->prepare('UPDATE commandes SET statut = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }
}
