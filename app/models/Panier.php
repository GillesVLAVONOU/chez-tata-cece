<?php
declare(strict_types=1);

final class Panier
{
    private const KEY = 'cart';

    public static function add(int $platId, int $quantity = 1): void
    {
        $quantity = max(1, min(20, $quantity));
        $_SESSION[self::KEY][$platId] = ($_SESSION[self::KEY][$platId] ?? 0) + $quantity;
        $_SESSION[self::KEY][$platId] = min(20, $_SESSION[self::KEY][$platId]);
    }

    public static function update(int $platId, int $quantity): void
    {
        if ($quantity <= 0) {
            self::remove($platId);
            return;
        }

        $_SESSION[self::KEY][$platId] = min(20, $quantity);
    }

    public static function remove(int $platId): void
    {
        unset($_SESSION[self::KEY][$platId]);
    }

    public static function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }

    public static function raw(): array
    {
        return $_SESSION[self::KEY] ?? [];
    }

    public static function items(): array
    {
        $cart = self::raw();
        if (!$cart) {
            return [];
        }

        $ids = array_map('intval', array_keys($cart));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::connection()->prepare("SELECT * FROM plats WHERE id IN ({$placeholders}) AND disponible = 1");
        $stmt->execute($ids);
        $plats = $stmt->fetchAll();

        $items = [];
        foreach ($plats as $plat) {
            $quantity = (int) ($cart[(int) $plat['id']] ?? 0);
            if ($quantity < 1) {
                continue;
            }
            $plat['quantite'] = $quantity;
            $plat['sous_total'] = (float) $plat['prix'] * $quantity;
            $items[] = $plat;
        }

        return $items;
    }

    public static function total(): float
    {
        return array_reduce(self::items(), static fn(float $total, array $item): float => $total + (float) $item['sous_total'], 0.0);
    }

    public static function count(): int
    {
        return array_sum(array_map('intval', self::raw()));
    }
}
