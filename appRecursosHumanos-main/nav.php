<?php
$current = basename($_SERVER['PHP_SELF']);
function active($file, $current){ return $current === $file ? 'active' : ''; }
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="home.php">System Dev</a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= active('home.php', $current) ?>" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= active('usuarios.php', $current) ?>" href="usuarios.php">Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= active('personal.php', $current) ?>" href="personal.php">Personal</a>
        </li>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="salir.php">Cerrar sesión</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
