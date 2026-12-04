<?php $base = defined('BASE_URL') ? BASE_URL : '/proyecto'; ?>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4" style="background-color: #2a475e;">
    <div class="container">
        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-2">
                <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/"><i class="fa-solid fa-house me-1 text-info"></i>Inicio</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/noticias"><i class="fa-solid fa-newspaper me-1 text-info"></i>Noticias</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/metricas"><i class="fa-solid fa-chart-simple me-1 text-info"></i>Métricas</a></li>
                <?php if (isset($_SESSION["login"])): ?>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/game/main"><i class="fa-solid fa-gamepad me-1 text-info"></i>Juegos</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/category/main"><i class="fa-solid fa-tags me-1 text-info"></i>Categorías</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/news/main"><i class="fa-solid fa-pen-to-square me-1 text-info"></i>Admin Noticias</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/review/main"><i class="fa-solid fa-star me-1 text-info"></i>Reseñas</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= $base ?>/user/main"><i class="fa-solid fa-users me-1 text-info"></i>Usuarios</a></li>
            </ul>
        </div>
    </div>
</nav>
