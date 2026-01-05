<?php
session_start();
include 'header.php';

// Logika Tambah Produk ke Session
if(isset($_POST['add_to_cart'])){
    $_SESSION['cart'] = [
        'nama' => $_POST['nama_produk'],
        'harga' => $_POST['harga'],
        'qty' => $_POST['qty'],
        'total' => $_POST['harga'] * $_POST['qty']
    ];
}

$cart = $_SESSION['cart'] ?? null;
?>

<section class="container section">
    <div class="title-center">
        <h2>Halaman <span>Checkout</span></h2>
    </div>

    <?php if($cart): ?>
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px; background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h3><i class="fas fa-receipt"></i> Ringkasan Pesanan</h3>
            <hr style="margin: 15px 0; border: 0.5px solid #eee;">
            <p><strong>Produk:</strong> <?php echo $cart['nama']; ?></p>
            <p><strong>Harga Satuan:</strong> Rp <?php echo number_format($cart['harga'], 0, ',', '.'); ?></p>
            <p><strong>Jumlah:</strong> <?php echo $cart['qty']; ?> pcs</p>
            <hr style="margin: 15px 0; border: 0.5px solid #eee;">
            <h4 style="color: var(--primary);">Total Bayar: Rp <?php echo number_format($cart['total'], 0, ',', '.'); ?></h4>
        </div>

        <div style="flex: 1; min-width: 300px; background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h3><i class="fas fa-user-edit"></i> Data Pemesan</h3>
            <form id="formCheckout">
                <div style="margin: 10px 0;">
                    <label>Nama Lengkap:</label><br>
                    <input type="text" id="nama_pembeli" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                </div>
                <div style="margin: 10px 0;">
                    <label>Alamat Lengkap:</label><br>
                    <textarea id="alamat" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;"></textarea>
                </div>
                <div style="margin: 10px 0;">
                    <label>Metode Pembayaran:</label><br>
                    <select id="pembayaran" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                        <option value="Transfer Bank (BCA/Mandiri)">Transfer Bank</option>
                        <option value="E-Wallet (OVO/Dana/GoPay)">E-Wallet</option>
                        <option value="COD (Bayar di Tempat)">COD (Area Tertentu)</option>
                    </select>
                </div>
                <button type="button" onclick="kirimWhatsApp()" class="btn-buy" style="margin-top: 20px; width: 100%;">
                    Konfirmasi & Bayar via WA
                </button>
            </form>
        </div>
    </div>
    <?php else: ?>
        <div style="text-align: center; padding: 50px;">
            <p>Keranjang masih kosong. Silakan pilih produk terlebih dahulu.</p>
            <a href="index.php" class="btn-primary">Kembali Belanja</a>
        </div>
    <?php endif; ?>
</section>

<script>
function kirimWhatsApp() {
    const namaProduk = "<?php echo $cart['nama']; ?>";
    const total = "<?php echo number_format($cart['total'], 0, ',', '.'); ?>";
    const qty = "<?php echo $cart['qty']; ?>";
    const pembeli = document.getElementById('nama_pembeli').value;
    const alamat = document.getElementById('alamat').value;
    const metode = document.getElementById('pembayaran').value;

    if(pembeli === "" || alamat === "") {
        alert("Harap isi data diri lengkap!");
        return;
    }

    const noWA = "6282289259620";
    const pesan = "*PESANAN BARU DORMAUBI*%0A" +
                  "----------------------------------%0A" +
                  "*Produk:* " + namaProduk + "%0A" +
                  "*Jumlah:* " + qty + " pcs%0A" +
                  "*Total Harga:* Rp " + total + "%0A" +
                  "----------------------------------%0A" +
                  "*Data Pembeli*%0A" +
                  "*Nama:* " + pembeli + "%0A" +
                  "*Alamat:* " + alamat + "%0A" +
                  "*Metode Bayar:* " + metode + "%0A%0A" +
                  "Mohon segera diproses ya Min!";

    window.open("https://wa.me/" + noWA + "?text=" + pesan, '_blank');
}
</script>

<?php include 'footer.php'; ?>