<?php

class Cart extends Model
{
    private string $sessionKey = 'shopping_cart';

    public function getItems(): array
    {
        $items = [];

        foreach ($this->getCartRows() as $itemKey => $item) {
            $qty = (int) ($item['qty'] ?? 1);
            $price = (float) ($item['price'] ?? 0);
            $weight = (int) ($item['weight'] ?? 0);

            $items[] = [
                'item_key' => $itemKey,
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? 'Produk',
                'price' => $price,
                'qty' => max(1, $qty),
                'weight' => max(0, $weight),
                'image' => $item['image'] ?? '',
                'subtotal' => $price * max(1, $qty),
                'total_weight' => max(0, $weight) * max(1, $qty),
            ];
        }

        return $items;
    }

    public function getSummary(): array
    {
        $summary = [
            'total_items' => 0,
            'subtotal' => 0.0,
            'total_weight' => 0,
        ];

        foreach ($this->getItems() as $item) {
            $summary['total_items'] += $item['qty'];
            $summary['subtotal'] += $item['subtotal'];
            $summary['total_weight'] += $item['total_weight'];
        }

        return $summary;
    }

    public function addItem(array $payload): bool
    {
        $productId = isset($payload['product_id']) ? (int) $payload['product_id'] : 0;
        $qty = max(1, (int) ($payload['qty'] ?? 1));

        $item = $productId > 0 ? $this->findProductSnapshot($productId) : false;

        if ($item === false) {
            $name = trim((string) ($payload['name'] ?? ''));
            $price = (float) ($payload['price'] ?? 0);

            if ($name === '' || $price <= 0) {
                return false;
            }

            $item = [
                'product_id' => null,
                'name' => $name,
                'price' => $price,
                'weight' => max(0, (int) ($payload['weight'] ?? 0)),
                'image' => (string) ($payload['image'] ?? ''),
            ];
        }

        $itemKey = $this->createItemKey($item);
        $rows = $this->getCartRows();

        if (isset($rows[$itemKey])) {
            $rows[$itemKey]['qty'] += $qty;
        } else {
            $rows[$itemKey] = $item + ['qty' => $qty];
        }

        $this->setCartRows($rows);

        return true;
    }

    public function updateQty(string $itemKey, int $qty): bool
    {
        $rows = $this->getCartRows();

        if (!isset($rows[$itemKey])) {
            return false;
        }

        if ($qty <= 0) {
            unset($rows[$itemKey]);
        } else {
            $rows[$itemKey]['qty'] = $qty;
        }

        $this->setCartRows($rows);

        return true;
    }

    public function removeItem(string $itemKey): bool
    {
        $rows = $this->getCartRows();

        if (!isset($rows[$itemKey])) {
            return false;
        }

        unset($rows[$itemKey]);
        $this->setCartRows($rows);

        return true;
    }

    public function clear(): void
    {
        unset($_SESSION[$this->sessionKey]);
    }

    private function getCartRows(): array
    {
        return $_SESSION[$this->sessionKey] ?? [];
    }

    private function setCartRows(array $rows): void
    {
        $_SESSION[$this->sessionKey] = $rows;
    }

    private function createItemKey(array $item): string
    {
        if (!empty($item['product_id'])) {
            return 'product_' . $item['product_id'];
        }

        return 'custom_' . sha1(($item['name'] ?? '') . '|' . ($item['price'] ?? 0) . '|' . ($item['weight'] ?? 0));
    }

    private function findProductSnapshot(int $productId): array|false
    {
        try {
            $product = $this->db->fetchOne(
                'SELECT id, name, price, weight, stock, image
                 FROM products
                 WHERE id = ? AND is_active = 1',
                [$productId]
            );
        } catch (Throwable) {
            return false;
        }

        if ($product === false) {
            return false;
        }

        return [
            'product_id' => (int) $product['id'],
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'weight' => (int) $product['weight'],
            'image' => (string) ($product['image'] ?? ''),
        ];
    }
}
