<?php
$currency = static fn (float $value): string => 'Rp ' . number_format($value, 0, ',', '.');
?>
<section class="grid-two">
    <div class="panel">
        <div class="panel__header">
            <div>
                <h2>Form Checkout</h2>
                <p>Lengkapi data penerima, pilih tujuan, lalu hitung ongkir secara otomatis.</p>
            </div>
        </div>

        <form
            method="POST"
            action="<?= BASE_URL ?>index.php?url=cart/processCheckout"
            class="form-card"
            id="checkout-form"
            data-ongkir-search-url="<?= BASE_URL ?>index.php?url=ongkir/cari"
            data-ongkir-check-url="<?= BASE_URL ?>index.php?url=ongkir/cek"
            data-weight="<?= (int) $summary['total_weight'] ?>"
        >
            <div class="form-grid">
                <label class="field">
                    <span>Nama Penerima</span>
                    <input type="text" name="recipient" required>
                </label>

                <label class="field">
                    <span>No. Telepon</span>
                    <input type="text" name="phone" required>
                </label>

                <label class="field field--full">
                    <span>Alamat Lengkap</span>
                    <textarea name="address" rows="4" required></textarea>
                </label>

                <label class="field field--full">
                    <span>Cari Kota / Kecamatan Tujuan</span>
                    <input type="text" id="destination-search" placeholder="Ketik minimal 3 huruf" autocomplete="off" required>
                </label>

                <div id="destination-results" class="search-results field--full"></div>

                <label class="field">
                    <span>Kurir</span>
                    <select id="courier-select" name="courier_preference">
                        <option value="jne">JNE</option>
                        <option value="sicepat">SiCepat</option>
                        <option value="jnt">J&T</option>
                    </select>
                </label>

                <div class="field field--align-end">
                    <button type="button" id="check-ongkir-button" class="btn btn--secondary">
                        Cek Ongkir
                    </button>
                </div>
            </div>

            <input type="hidden" name="destination" id="destination-id" required>
            <input type="hidden" name="shipping_cost" id="shipping-cost" value="0" required>
            <input type="hidden" name="courier" id="selected-courier" required>

            <div class="shipping-box">
                <div class="shipping-box__header">
                    <h3>Opsi Pengiriman</h3>
                    <p id="shipping-status">Pilih tujuan lalu klik cek ongkir.</p>
                </div>
                <div id="shipping-options" class="shipping-options"></div>
            </div>

            <button type="submit" class="btn btn--primary">Proses Checkout</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel__header">
            <div>
                <h2>Ringkasan Pesanan</h2>
                <p>Total item, berat, dan subtotal akan dipakai saat perhitungan ongkir.</p>
            </div>
        </div>

        <div class="checkout-items">
            <?php foreach ($items as $item): ?>
                <article class="checkout-item">
                    <div>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <span><?= (int) $item['qty'] ?> x <?= $currency((float) $item['price']) ?></span>
                    </div>
                    <strong><?= $currency((float) $item['subtotal']) ?></strong>
                </article>
            <?php endforeach; ?>
        </div>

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
                <span>Subtotal Barang</span>
                <strong><?= $currency((float) $summary['subtotal']) ?></strong>
            </div>
            <div class="summary-card__row" id="shipping-summary">
                <span>Ongkir</span>
                <strong>Rp 0</strong>
            </div>
            <div class="summary-card__row summary-card__row--grand" id="grand-total-summary" data-subtotal="<?= (float) $summary['subtotal'] ?>">
                <span>Total Bayar</span>
                <strong><?= $currency((float) $summary['subtotal']) ?></strong>
            </div>
        </div>
    </div>
</section>
