<?php 
include 'header.php'; 

// Data Produk DORMAUBI sesuai file Anda
$products = [
    [
        "nama" => "Keripik Ubi Ungu", 
        "harga" => "10000", // Menggunakan angka murni untuk perhitungan matematika
        "img" => "ungu.jpeg", 
        "tag" => "Favorit"
    ],
    [
        "nama" => "Keripik Ubi Kuning", 
        "harga" => "10000", 
        "img" => "kuning.jpeg", 
        "tag" => "Renyah"
    ],
    [
        "nama" => "Varian Pedas Manis", 
        "harga" => "12000", 
        "img" => "pedas.png", 
        "tag" => "Best Seller"
    ],
    [
        "nama" => "Mix Varian", 
        "harga" => "15000", 
        "img" => "keripik.png", 
        "tag" => "Terbaru"
    ]
];
?>

<header id="home" class="hero">
    <div class="container hero-flex">
        <div class="hero-text">
            <span class="promo-badge">Gurihnya Lokal, Bangganya Nasional</span>
            <h1>Keripik Ubi Crispy <br><span>DORMAUBI</span></h1>
            <p>Usaha makanan ringan berbasis e-commerce yang menyajikan varian keripik ubi premium tanpa bahan pengawet.</p>
            <div class="hero-btns">
                <a href="#products" class="btn-primary">Lihat Produk</a>
                <a href="https://wa.me/6282289259620" class="btn-secondary" target="_blank">
                    <i class="fab fa-whatsapp"></i> Chat Admin
                </a>
            </div>
        </div>
        <div class="hero-img">
            <img src="keripik.png" alt="DORMAUBI Banner">
        </div>
    </div>
</header>

<section id="products" class="container section">
    <div class="title-center">
        <h2>Koleksi Varian <span>DORMAUBI</span></h2>
        <p>Tentukan jumlah pesanan dan lanjut ke halaman Checkout</p>
    </div>
    
    <div class="product-grid">
        <?php foreach($products as $p): ?>
        <div class="card">
            <div class="card-img">
                <span class="tag"><?php echo $p['tag']; ?></span>
                <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['nama']; ?>">
            </div>
            <div class="card-body">
                <h3><?php echo $p['nama']; ?></h3>
                <p>DORMAUBI</p>
                <div class="price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></div>
                
                <form action="checkout.php" method="POST">
                    <input type="hidden" name="nama_produk" value="<?php echo $p['nama']; ?>">
                    <input type="hidden" name="harga" value="<?php echo $p['harga']; ?>">
                    
                    <div style="margin: 10px 0; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <label style="font-size: 14px;">Jumlah:</label>
                        <input type="number" name="qty" value="1" min="1" required 
                               style="width: 60px; padding: 5px; border: 1px solid #ddd; border-radius: 5px; text-align: center;">
                    </div>
                    
                    <button type="submit" name="add_to_cart" class="btn-buy">
                        <i class="fas fa-shopping-cart"></i> Pilih & Checkout
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="about" class="container section" style="background: #fdf8ff; border-radius: 30px; margin-bottom: 50px;">
    <div class="footer-grid" style="padding: 40px;">
        <div style="text-align: center;">
            <i class="fas fa-leaf" style="font-size: 40px; color: var(--primary); margin-bottom: 15px;"></i>
            <h4>Alami</h4>
            <p>Tanpa bahan pengawet buatan.</p>
        </div>
        <div style="text-align: center;">
            <i class="fas fa-truck" style="font-size: 40px; color: var(--primary); margin-bottom: 15px;"></i>
            <h4>Pengiriman Cepat</h4>
            <p>Sistem pre-order & kirim cepat.</p>
        </div>
        <div style="text-align: center;">
            <i class="fas fa-wallet" style="font-size: 40px; color: var(--primary); margin-bottom: 15px;"></i>
            <h4>E-Payment</h4>
            <p>Bayar mudah via OVO, Dana, & Bank.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>