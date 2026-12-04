<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = $base ?? "/proyectoUpemor";
?>

<!-- Cabecera Principal Estilo Steam con Logo UPEMOR -->
<header class="text-white py-3 border-bottom border-secondary" style="background-color: #171a21;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">

        <!-- Logo UPEMOR + Nombre -->
        <a href="<?= $base ?>/" class="d-flex align-items-center gap-3 text-decoration-none">
            <img
                src="<?= $base ?>/resources/imagenes/logo.jpeg"
                alt="Logotipo oficial UPEMOR"
                class="rounded bg-white p-1"
                style="height: 50px; width: auto;"
                onerror="this.src='https://via.placeholder.com/50?text=UPEMOR'"
            />
            <div>
                <span class="h5 mb-0 fw-bold text-white d-block">
                    UPEMOR
                </span>
                <small class="text-secondary">
                    Universidad Politécnica del Estado de Morelos
                </small>
            </div>
        </a>

        <!-- Botones de Sesión / Registro -->
        <nav aria-label="Control de usuario">
            <ul class="nav align-items-center gap-2">

                <?php if (isset($_SESSION["login"])) { ?>

                    <li class="nav-item">
                        <a href="<?= $base ?>/user/main" class="nav-link text-info fw-semibold px-2">
                            <i class="fa-solid fa-user me-1"></i>
                            <?= htmlspecialchars($_SESSION["userName"] ?? "Usuario") ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= $base ?>/user/logout" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-right-from-bracket me-1"></i>
                            Cerrar sesión
                        </a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a href="<?= $base ?>/user/login" class="btn btn-primary btn-sm fw-semibold">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>
                            Iniciar sesión
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= $base ?>/user/new" class="btn btn-outline-info btn-sm">
                            Registrarse
                        </a>
                    </li>

                <?php } ?>

            </ul>
        </nav>

    </div>
</header>