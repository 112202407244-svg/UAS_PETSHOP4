<?php

class CartController extends Controller
{
    private Cart $cartModel;
    private Product $productModel;

    public function __construct()
    {
        $this->cartModel = $this->model('Cart');
        $this->productModel = $this->model('Product');
    }

    public function index(): void
    {
        $data = [
            'title' => 'Keranjang Belanja',
            'products' => $this->productModel->getAvailableProducts(),
            'items' => $this->cartModel->getItems(),
            'summary' => $this->cartModel->getSummary(),
            'success' => $this->consumeFlash('success'),
            'error' => $this->consumeFlash('error'),
        ];

        $this->view('layouts/header', $data);
        $this->view('cart/index', $data);
        $this->view('layouts/footer');
    }

    public function add(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?url=cart');
        }

        if ($this->cartModel->addItem($_POST)) {
            $this->flash('success', 'Item berhasil ditambahkan ke keranjang.');
        } else {
            $this->flash('error', 'Item gagal ditambahkan. Pastikan data produk valid.');
        }

        $this->redirect('index.php?url=cart');
    }

    public function update(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?url=cart');
        }

        $itemKey = (string) $this->input('item_key', '');
        $qty = (int) $this->input('qty', 1);

        if ($itemKey === '' || !$this->cartModel->updateQty($itemKey, $qty)) {
            $this->flash('error', 'Jumlah item tidak berhasil diperbarui.');
        } else {
            $this->flash('success', 'Jumlah item berhasil diperbarui.');
        }

        $this->redirect('index.php?url=cart');
    }

    public function remove(string $itemKey = ''): void
    {
        $itemKey = $itemKey !== '' ? $itemKey : (string) $this->input('item_key', '');

        if ($itemKey === '' || !$this->cartModel->removeItem($itemKey)) {
            $this->flash('error', 'Item tidak ditemukan.');
        } else {
            $this->flash('success', 'Item berhasil dihapus dari keranjang.');
        }

        $this->redirect('index.php?url=cart');
    }

    public function checkout(): void
    {
        $items = $this->cartModel->getItems();

        if ($items === []) {
            $this->flash('error', 'Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
            $this->redirect('index.php?url=cart');
        }

        $data = [
            'title' => 'Checkout',
            'items' => $items,
            'summary' => $this->cartModel->getSummary(),
            'error' => $this->consumeFlash('error'),
        ];

        $this->view('layouts/header', $data);
        $this->view('cart/checkout', $data);
        $this->view('layouts/footer');
    }

    public function processCheckout(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?url=cart/checkout');
        }

        $items = $this->cartModel->getItems();

        if ($items === []) {
            $this->flash('error', 'Keranjang kosong, checkout tidak dapat diproses.');
            $this->redirect('index.php?url=cart');
        }

        $recipient = trim((string) $this->input('recipient'));
        $phone = trim((string) $this->input('phone'));
        $address = trim((string) $this->input('address'));
        $destination = trim((string) $this->input('destination'));
        $courier = trim((string) $this->input('courier'));
        $shippingCost = (float) $this->input('shipping_cost', 0);

        if ($recipient === '' || $phone === '' || $address === '' || $destination === '' || $courier === '' || $shippingCost <= 0) {
            $this->flash('error', 'Lengkapi data checkout dan pilih ongkir terlebih dahulu.');
            $this->redirect('index.php?url=cart/checkout');
        }

        $summary = $this->cartModel->getSummary();
        $_SESSION['last_checkout'] = [
            'recipient' => $recipient,
            'phone' => $phone,
            'address' => $address,
            'destination' => $destination,
            'courier' => $courier,
            'shipping_cost' => $shippingCost,
            'subtotal' => $summary['subtotal'],
            'grand_total' => $summary['subtotal'] + $shippingCost,
            'checked_out_at' => date('Y-m-d H:i:s'),
            'items' => $items,
        ];

        $this->cartModel->clear();
        $this->flash('success', 'Checkout berhasil diproses. Ringkasan pesanan tersimpan di sesi.');
        $this->redirect('index.php?url=cart');
    }
}
