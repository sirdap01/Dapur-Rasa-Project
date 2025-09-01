<?php
include 'koneksi.php';

// Ambil data akun
$pending = mysqli_query($conn, "SELECT * FROM users WHERE status = 'pending' ORDER BY id ASC");
$approved = mysqli_query($conn, "SELECT * FROM users WHERE status = 'approved' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Data Akun - Dapur Rasa</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: Arial, sans-serif;
      display: flex;
      min-height: 100vh;
      background-color: #fff8dc;
    }

    .sidebar {
  width: 220px;
  background-color: #ff7043;
  padding: 20px;
  color: white;
  flex-shrink: 0;
}

    .sidebar .logo {
  display: flex;
  align-items: center;
  margin-bottom: 30px;
  gap: 10px; /* Beri jarak antara gambar dan teks */
}

.sidebar .logo img {
  width: 40px;
  height: 40px;
}    

    .sidebar h2 {
  font-size: 18px;
  margin: 0;
  color: white;
}

    .sidebar nav a {
  display: block;
  color: white;
  text-decoration: none;
  margin: 10px 0;
  padding: 10px;
  border-radius: 6px;
  transition: background-color 0.2s;
}

    .sidebar nav a:hover,
.sidebar nav a.active {
  background-color: rgba(255, 255, 255, 0.2);
}

    .main-content {
      flex-grow: 1;
      padding: 40px;
      color: #333;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
    }

    h2 {
      margin: 30px 0 10px;
      color: #ff7043;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 40px;
    }

    th, td {
      padding: 12px 16px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #ff7043;
      color: white;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .aksi a {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 5px;
      font-size: 14px;
      color: white;
      margin-right: 5px;
    }

    .btn-terima { background-color: #28a745; }
    .btn-terima:hover { background-color: #218838; }

    .btn-tolak { background-color: #dc3545; }
    .btn-tolak:hover { background-color: #c82333; }

    .btn-hapus { background-color: #6c757d; }
    .btn-hapus:hover { background-color: #5a6268; }

    footer {
      text-align: center;
      font-size: 14px;
      background-color: #f1f1f1;
      padding: 15px;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<aside class="sidebar">
  <div class="logo">
    <img src="image/logo.png" alt="Logo">
    <h2>Dapur Rasa</h2>
  </div>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="data_resep.php">Data Resep</a>
    <a href="datauser.php" class="active">Data Akun</a>
    <a href="logout.php">Logout</a>
  </nav>
</aside>

<main class="main-content">
  <h1>Manajemen Akun</h1>

  <!-- Tabel akun pending -->
  <h2>Akun Menunggu Persetujuan</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($pending)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= $row['role'] ?></td>
          <td class="aksi">
            <a href="terima_user.php?id=<?= $row['id'] ?>" class="btn-terima">Terima</a>
            <a href="tolak_user.php?id=<?= $row['id'] ?>" class="btn-tolak" onclick="return confirm('Tolak akun ini?')">Tolak</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Tabel akun disetujui -->
  <h2>Akun Disetujui</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($approved)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= $row['role'] ?></td>
          <td class="aksi">
            <a href="hapus_user.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus akun ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <footer>
    <b>Panel Admin - Dapur Rasa</b>
  </footer>
</main>

</body>
</html>
