<?php

class Product extends Model
{
    public function getAvailableProducts(): array
    {
        try {
            return $this->db->fetchAll(
                'SELECT id, name, price, weight, stock, image, description
                 FROM products
                 WHERE is_active = 1
                 ORDER BY id DESC'
            );
        } catch (Throwable) {
            return [];
        }
    }

    public function findById(int $id): array|false
    {
        try {
            return $this->db->fetchOne(
                'SELECT id, name, price, weight, stock, image, description
                 FROM products
                 WHERE id = ? AND is_active = 1',
                [$id]
            );
        } catch (Throwable) {
            return false;
        }
    }
}
