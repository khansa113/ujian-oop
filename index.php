<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

class User {
    public $nama;
    public $poinMember = 0;

    function __construct($nama) {
        $this->nama = $nama;
    }
}

class Menu {
    public $namaMenu;
    public $harga;

    function __construct($namaMenu, $harga) {
        $this->namaMenu = $namaMenu;
        $this->harga = $harga;
    }
}

class Kopi extends Menu {
    public $ukuran;

    function __construct($namaMenu, $harga, $ukuran) {
        parent::__construct($namaMenu, $harga);
        $this->ukuran = $ukuran;
    }
}

class NonKopi extends Menu {
    public $rasa;

    function __construct($namaMenu, $harga, $rasa) {
        parent::__construct($namaMenu, $harga);
        $this->rasa = $rasa;
    }
}

class Voucher {
    public $kodeVoucher;
    public $diskon;

    function __construct($kodeVoucher, $diskon) {
        $this->kodeVoucher = $kodeVoucher;
        $this->diskon = $diskon;
    }
}

class Pesanan {
    public $daftarMenu = array();
    public $totalHarga = 0;

    function tambahPesanan($menu) {
        $this->daftarMenu[] = $menu;
    }

    function hitungTotal() {
        $this->totalHarga = 0;

        foreach ($this->daftarMenu as $menu) {
            $this->totalHarga += $menu->harga;
        }

        return $this->totalHarga;
    }

    function gunakanVoucher($voucher) {
        return $this->totalHarga - $voucher->diskon;
    }
}

if (!isset($_SESSION['riwayat_transaksi'])) {
    $_SESSION['riwayat_transaksi'] = array();
}

$nama = "";
$menuDipilih = "";
$hargaAwal = 0;
$totalBayar = 0;
$poin = 0;
$voucherPakai = "-";
$jam = "";

if (isset($_POST["order"])) {
    $nama = $_POST["nama"];
    $jenisMenu = $_POST["tipe"];
    $menuDipilih = $_POST["menu"];
    $ukuran = $_POST["ukuran"];
    $voucherInput = $_POST["voucher"];

    if ($jenisMenu == "Kopi") {
        if ($menuDipilih == "Americano") {
            $menu = new Kopi("Americano", 18000, $ukuran);
        } elseif ($menuDipilih == "Latte") {
            $menu = new Kopi("Latte", 22000, $ukuran);
        } else {
            $menu = new Kopi("Espresso", 15000, $ukuran);
        }
    } else {
        if ($menuDipilih == "Matcha") {
            $menu = new NonKopi("Matcha", 20000, "Matcha");
        } else {
            $menu = new NonKopi("Chocolate", 20000, "Chocolate");
        }
    }

    $user = new User($nama);
    $pesanan = new Pesanan();
    $pesanan->tambahPesanan($menu);

    $hargaAwal = $pesanan->hitungTotal();
    $totalBayar = $hargaAwal;

    if ($voucherInput == "COFFEE1500") {
        $voucher = new Voucher("COFFEE1500", 1500);
        $totalBayar = $pesanan->gunakanVoucher($voucher);
        $voucherPakai = $voucher->kodeVoucher;
    }

    $user->poinMember = floor($totalBayar / 10000);
    $poin = $user->poinMember;
    $jam = date("H:i:s");

    $_SESSION['riwayat_transaksi'][] = array(
        "waktu" => $jam,
        "nama" => $nama,
        "pesanan" => $menuDipilih,
        "total" => $totalBayar
    );
}

if (isset($_POST["hapus"])) {
    $_SESSION['riwayat_transaksi'] = array();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopinesia</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard">
    
    <div class="panel-left">
        <div class="brand-box">
            <h1>Kopi<span>nesia</span></h1>
            <div class="tagline">Matcha & Strawberry Soft Theme</div>
        </div>

        <form method="post">
            <label>Nama Customer</label>
            <input type="text" name="nama" placeholder="Nama Customer" value="<?php echo isset($_POST['nama']) ? $_POST['nama'] : ''; ?>" required>

            <label>Pilihan Kategori</label>
            <select name="tipe" onchange="this.form.submit()">
                <option value="pilih" <?php echo (isset($_POST['tipe']) && $_POST['tipe'] == 'pilih') ? 'selected' : ''; ?>>Pilih Kategori</option>
                <option value="Kopi" <?php echo (isset($_POST['tipe']) && $_POST['tipe'] == 'Kopi') ? 'selected' : ''; ?>>☕ Kopi (Coffee Series)</option>
                <option value="Non Kopi" <?php echo (isset($_POST['tipe']) && $_POST['tipe'] == 'Non Kopi') ? 'selected' : ''; ?>>🍓 Non-Kopi (Soft Lab Series)</option>
            </select>

            <label>Pilih Varian Menu</label>
            <select name="menu">
                <?php if (isset($_POST['tipe']) && $_POST['tipe'] == 'Kopi') { ?>
                    <option value="Americano">☕ Americano</option>
                    <option value="Latte">🎨 Latte Art</option>
                <?php } elseif (isset($_POST['tipe']) && $_POST['tipe'] == 'Non Kopi') { ?>
                    <option value="Matcha">🍵 Matcha Premium</option>
                    <option value="Chocolate">🍫 Chocolate Sweetness</option>
                <?php } else { ?>
                    <option value="pilih">Pilih Jenis Dahulu</option>
                <?php } ?>
            </select>

            <label>Ukuran Gelas</label>
            <select name="ukuran">
                <option value="pilih">Pilih Ukuran</option>
                <option value="Small">✨ Small Cute Cup</option>
                <option value="Regular">☁️ Regular Cloud Size</option>
                <option value="Big">🦖 Big Giant Cup</option>
            </select>

            <label>Gunakan Voucher</label>
            <input type="text" name="voucher" placeholder="COFFEE1500" value="<?php echo isset($_POST['voucher']) ? $_POST['voucher'] : ''; ?>">

            <div class="button-group">
                <button type="submit" name="order">Order ✨</button>
                <button type="submit" name="hapus">Hapus Riwayat</button>
            </div>
        </form>
    </div>

    <div class="panel-right">
        
        <?php if(isset($_POST["order"])) { ?>
            <div>
                <h2>Order Summary</h2>
                <div class="summary-card">
                    <div class="summary-item">
                        <div class="s-label">Nama</div>
                        <div class="s-value"><?php echo $nama; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="s-label">Menu</div>
                        <div class="s-value"><?php echo $menuDipilih; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="s-label">Harga Awal</div>
                        <div class="s-value">Rp <?php echo number_format($hargaAwal,0,",","."); ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="s-label">Voucher</div>
                        <div class="s-value"><?php echo $voucherPakai; ?></div>
                    </div>
                    <div class="summary-item" style="grid-column: span 2;">
                        <div class="s-label">Poin Member</div>
                        <div class="s-value" style="color: var(--matcha-text);">+<?php echo $poin; ?> Poin</div>
                    </div>
                    <div class="summary-item full-width">
                        <div class="s-label">Total Bayar</div>
                        <div class="s-value">Rp <?php echo number_format($totalBayar,0,",","."); ?></div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php if(!empty($_SESSION['riwayat_transaksi'])) { ?>
            <div class="table-card">
                <h2>Riwayat Transaksi</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Nama</th>
                                <th>Pesanan</th>
                                <th>Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($_SESSION['riwayat_transaksi'] as $transaksi) { ?>
                            <tr>
                                <td><?php echo $transaksi['waktu']; ?></td>
                                <td><?php echo $transaksi['nama']; ?></td>
                                <td><?php echo $transaksi['pesanan']; ?></td>
                                <td style="color: var(--strawberry-text); font-weight: 700;">Rp <?php echo number_format($transaksi['total'],0,",","."); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>