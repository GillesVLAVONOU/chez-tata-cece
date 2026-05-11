<?php
declare(strict_types=1);

final class CommandeDetail
{
    public static function create(int $commandeId, int $platId, int $quantity, float $price): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO commande_details (commande_id, plat_id, quantite, prix) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$commandeId, $platId, $quantity, $price]);
    }

    public static function forOrder(int $commandeId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT d.*, p.nom, p.image FROM commande_details d
             LEFT JOIN plats p ON p.id = d.plat_id WHERE d.commande_id = ?'
        );
        $stmt->execute([$commandeId]);
        return $stmt->fetchAll();
    }
}
