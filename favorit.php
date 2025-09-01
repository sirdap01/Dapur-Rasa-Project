<?php
session_start();
$loggedIn = isset($_SESSION['username']);
$username = $loggedIn ? $_SESSION['username'] : '';

if (!$loggedIn) {
  header("Location: login_view.php");
  exit;
}

// Koneksi database
$koneksi = new mysqli("127.0.0.1:3307", "root", "", "dapur_rasa");
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil user_id berdasarkan username
$user = $koneksi->query("SELECT id FROM users WHERE username = '$username'")->fetch_assoc();
$user_id = $user['id'];

// Ambil semua resep favorit user
$query = "
  SELECT resep.*, users.username 
  FROM favorit 
  JOIN resep ON favorit.resep_id = resep.resep_id 
  JOIN users ON resep.pengguna_id = users.id 
  WHERE favorit.user_id = $user_id
";

$hasil = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Favorit Saya - DAPUR RASA</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #fffdf8;
      color: #333;
    }

    header {
      background-color: #ff7043;
      color: white;
      padding: 12px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: nowrap;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .logo {
      max-height: 50px;
      width: auto;
      border-radius: 50%;
    }

    header h1 {
      margin: 0;
      font-weight: 700;
      font-size: 1.8rem;
    }

    .nav-container {
      display: flex;
      align-items: center;
      gap: 20px;
      flex: 1;
      justify-content: flex-end;
    }

    .search-form {
      display: flex;
      align-items: center;
    }

    .search-form input {
      height: 35px;
      padding: 6px 12px;
      border: 1px solid #ccc;
      border-radius: 20px;
      outline: none;
      width: 200px;
      font-size: 14px;
    }

    .search-form button {
      height: 35px;
      padding: 6px 15px;
      background-color: #e05f33;
      color: white;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      font-weight: bold;
      font-size: 14px;
      margin-left: 8px;
    }

    .search-form button:hover {
      background-color: #d04a2a;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 25px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      font-size: 15px;
      white-space: nowrap;
      transition: opacity 0.2s;
    }

    nav a:hover {
      opacity: 0.8;
    }

    .banner {
      background-image: linear-gradient(135deg, #000000, #ff9068);
      background-size: cover;
      background-position: center;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 36px;
      font-weight: bold;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
      margin-bottom: 0;
    }

    .resep-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 0 20px 40px;
    }

    .resep-card {
      width: 300px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .resep-card:hover {
      transform: translateY(-5px) scale(1.01);
      box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    }

    .resep-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .resep-card .info {
      padding: 15px;
    }

    .resep-card h3 {
      font-size: 20px;
      margin-bottom: 10px;
      color: #ff7043;
    }

    .resep-card p {
      font-size: 14px;
      color: #777;
    }

    footer {
      background-color: #f1f1f1;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .card {
        flex-direction: column;
        height: auto;
      }

      .card img {
        width: 100%;
        height: 200px;
      }

      .card h3 {
        font-size: 22px;
        padding: 20px;
      }
    }

    @media (max-width: 480px) {
      .resep-container {
        gap: 20px;
        padding: 40px 15px;
      }

      .resep-card h3 {
        font-size: 20px;
        padding: 15px;
      }

      .resep-card img {
        height: 150px;
      }
    }

    a {
      text-decoration: none;      
      color: inherit;             
    }

    a:visited {
      color: inherit;              
    }

    .resep-card h3 a {
      color: #ff7043;              
      font-weight: bold;
    }
  </style>
</head>
<body>

<header>
  <div class="logo-container">
    <img src="image/logo.png" alt="Logo Dapur Rasa" class="logo">
    <h1>DAPUR RASA</h1>
  </div>

  <div class="nav-container">
    <form class="search-form" action="index.php" method="GET">
      <input type="text" name="q" placeholder="Cari resep..." />
      <button type="submit">Cari</button>
    </form>
    
    <nav>
      <a href="index.php">Semua</a>
      <a href="kategori.php">Kategori</a>
      <a href="addresep.php">Tambah Resep</a>
      <a href="favorit.php">Favorit</a>
      <a href="about.php">Tentang Kami</a>
      <a href="#" onclick="confirmLogout()">Logout</a>
    </nav>
  </div>
</header>

<div class="banner">
  Resep Favorit Anda
</div>

<h2 style="
  text-align: center;
  margin: 0 0 20px;
  color: white;
  font-size: 32px;
  background-color: #ff7043;
  padding: 20px 0;
  width: 100%;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
">
  Daftar Resep Favorit
</h2>

<div class="resep-container">
  <?php if ($hasil->num_rows > 0): ?>
    <?php while ($row = $hasil->fetch_assoc()): ?>
      <a href="detailresep.php?id=<?= $row['resep_id']; ?>&asal=favorit.php">
        <div class="resep-card">
          <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
          <div class="info">
            <h3><?= htmlspecialchars($row['judul']) ?></h3>
            <p>Diupload oleh: <?= htmlspecialchars($row['username']) ?></p>
          </div>
        </div>
      </a>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align: center; font-size: 18px; color: #888; padding: 30px;">
      Belum ada resep favorit yang disimpan 🥲
    </p>
  <?php endif; ?>
</div>

<footer>
  <b>Kelompok 5 - Dapur Rasa -</b>
</footer>

<script>
  function confirmLogout() {
    const confirmBox = document.createElement('div');
    confirmBox.style.position = 'fixed';
    confirmBox.style.top = '0';
    confirmBox.style.left = '0';
    confirmBox.style.width = '100%';
    confirmBox.style.height = '100%';
    confirmBox.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
    confirmBox.style.display = 'flex';
    confirmBox.style.alignItems = 'center';
    confirmBox.style.justifyContent = 'center';
    confirmBox.style.zIndex = '9999';

    confirmBox.innerHTML = `
      <div style="background-color: white; padding: 30px; border-radius: 12px; text-align: center; max-width: 300px;">
        <p style="margin-bottom: 20px;">Anda yakin ingin logout?</p>
        <button onclick="window.location.href='logout.php'" style="padding: 8px 16px; background-color: #e74c3c; color: white; border: none; border-radius: 6px; margin-right: 10px; cursor: pointer;">Logout</button>
        <button onclick="document.body.removeChild(this.parentNode.parentNode)" style="padding: 8px 16px; background-color: #95a5a6; color: white; border: none; border-radius: 6px; cursor: pointer;">Batal</button>
      </div>
    `;
    document.body.appendChild(confirmBox);
  }
</script>

</body>
</html>
