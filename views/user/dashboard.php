<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard User</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #121212;
      color: white;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #b71c1c;
      padding: 15px;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .container {
      padding: 30px;
    }
    .menu {
      width: 200px;
      float: left;
      background-color: #1e1e1e;
      padding: 20px;
      border-radius: 10px;
      margin-right: 20px;
    }
    .menu a {
      display: block;
      color: white;
      text-decoration: none;
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 5px;
    }
    .menu a:hover {
      background-color: #b71c1c;
    }
    .content {
      overflow: hidden;
    }
  </style>
</head>
<body>
  <header>Dashboard User</header>
  <div class="container">
    <div class="menu">
      <a href="#">Lihat Film</a>
      <a href="#">Profil Saya</a>
      <a href="#">Riwayat Sewa</a>
    </div>
    <div class="content">
      <h3>Film yang Sedang Disewa:</h3>
      <p>Belum ada film yang disewa.</p>
    </div>
  </div>
</body>
</html>