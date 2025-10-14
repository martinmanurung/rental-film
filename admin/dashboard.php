<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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
    .card {
      background-color: #1e1e1e;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    a.btn {
      display: inline-block;
      background-color: #b71c1c;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      margin-top: 10px;
    }
    a.btn:hover {
      background-color: #e53935;
    }
  </style>
</head>
<body>
  <header>Dashboard Admin</header>
  <div class="container">
    <div class="card">
      <h3>Total Film: <span>50</span></h3>
      <h3>Total User: <span>120</span></h3>
    </div>
    <a href="films.php" class="btn">Kelola Film</a>
    <a href="users.php" class="btn">Kelola User</a>
  </div>
</body>
</html>