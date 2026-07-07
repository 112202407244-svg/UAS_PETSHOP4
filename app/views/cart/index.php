<?php
$currency = static fn (float $value): string => 'Rp ' . number_format($value, 0, ',', '.');
?>
<section class="grid-two">
    <div class="panel">
        <div class="panel__header">
            <div>
                <h2>Tambah Item</h2>
                <p>Pilih produk dari database atau tambah item manual ke keranjang.</p>
            </div>
        </div>

        <?php if (!empty($products)): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <div class="product-card__body">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= $currency((float) $product['price']) ?></p>
                            <span>Berat <?= number_format((int) $product['weight']) ?> gram</span>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>index.php?url=cart/add" class="stack-sm">
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <label class="field">
                                <span>Qty</span>
                                <input type="number" name="qty" value="1" min="1">
                            </label>
                            <button type="submit" class="btn btn--primary">Tambah ke Cart</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Produk aktif belum tersedia dari database. Gunakan form manual di bawah.</p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>index.php?url=cart/add" class="form-card">
            <div class="form-grid">
                <label class="field">
                    <span>Nama Produk</span>
                    <input type="text" name="name" placeholder="Contoh: Dry Food Premium" required>
                </label>

                <label class="field">
                    <span>Harga</span>
                    <input type="number" name="price" min="1" placeholder="50000" required>
                </label>

                <label class="field">
                    <span>Qty</span>
                    <input type="number" name="qty" min="1" value="1" required>
                </label>

                <label class="field">
                    <span>Berat per Item (gram)</span>
                    <input type="number" name="weight" min="0" value="500">
                </label>
            </div>

            <button type="submit" class="btn btn--secondary">Tambah Item Manual</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel__header">
            <div>
                <h2>Keranjang Belanja</h2>
                <p>Kelola jumlah item, hapus produk, lalu lanjutkan ke checkout.</p>
            </div>
        </div>

        <?php if (!empty($items)): ?>
            <div class="cart-list">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item">
                        <div class="cart-item__content">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <p><?= $currency((float) $item['price']) ?> / item</p>
                            <span>Total berat <?= number_format((int) $item['total_weight']) ?> gram</span>
                        </div>

                        <div class="cart-item__actions">
                            <form method="POST" action="<?= BASE_URL ?>index.php?url=cart/update" class="inline-form">
                                <input type="hidden" name="item_key" value="<?= htmlspecialchars($item['item_key']) ?>">
                                <input type="number" name="qty" value="<?= (int) $item['qty'] ?>" min="0">
                                <button type="submit" class="btn btn--ghost">Update</button>
                            </form>

                            <a href="<?= BASE_URL ?>index.php?url=cart/remove/<?= rawurlencode($item['item_key']) ?>" class="btn btn--danger">
                                Hapus
                            </a>
                        </div>

                        <div class="cart-item__subtotal">
                            <strong><?= $currency((float) $item['subtotal']) ?></strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Keranjang masih kosong. Tambahkan produk terlebih dahulu.</p>
            </div>
        <?php endif; ?>

        <div class="summary-card">
            <div class="summary-card__row">
                <span>Total Item</span>
                <strong><?= number_format((int) $summary['total_items']) ?></strong>
            </div>
            <div class="summary-card__row">
                <span>Total Berat</span>
                <strong><?= number_format((int) $summary['total_weight']) ?> gram</strong>
            </div>
            <div class="summary-card__row">
                <span>Subtotal</span>
                <strong><?= $currency((float) $summary['subtotal']) ?></strong>
            </div>

            <a href="<?= BASE_URL ?>index.php?url=cart/checkout" class="btn btn--primary btn--block<?= empty($items) ? ' is-disabled' : '' ?>">
                Lanjut ke Checkout
            </a>
        </div>
    </div>
</section>
