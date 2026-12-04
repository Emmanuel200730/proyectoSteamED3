<?php
$base = $base ?? "/ED3";
?>

<section class="py-5 text-light" style="background-color: #1b2838;">
    <div class="container py-4">

        <!-- Banner Principal Estilo Steam -->
        <div class="card text-light border-secondary shadow-sm mb-5" style="background-color: #171a21;">
            <div class="card-body p-4 p-md-5 text-center">
                <span class="badge bg-primary mb-2 px-3 py-2">PORTAL OFICIAL</span>
                <h2 class="display-6 fw-bold text-white mb-3">
                    Bienvenido al Portal <span class="text-info">STEAM</span>
                </h2>
                <p class="lead text-secondary mx-auto mb-4" style="max-width: 650px;">
                    Selecciona una opción del menú de navegación o explora nuestras secciones principales para consultar noticias, métricas y usuarios del sistema.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?= $base ?>/noticias" class="btn btn-primary fw-semibold px-4">
                        <i class="fa-solid fa-newspaper me-1"></i> Ver Noticias
                    </a>
                    <a href="<?= $base ?>/metricas" class="btn btn-outline-info px-4">
                        <i class="fa-solid fa-chart-simple me-1"></i> Consultar Métricas
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjetas de Acceso Rápido -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-light border-secondary shadow-sm" style="background-color: #171a21;">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold text-info mb-2">
                            <i class="fa-solid fa-newspaper me-2"></i>Noticias y Eventos
                        </h3>
                        <p class="text-secondary small mb-3">
                            Mantente al día con los avisos, convocatorias y novedades de la comunidad universitaria.
                        </p>
                        <a href="<?= $base ?>/noticias" class="btn btn-outline-info btn-sm">Ir a Noticias</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-light border-secondary shadow-sm" style="background-color: #171a21;">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold text-info mb-2">
                            <i class="fa-solid fa-chart-simple me-2"></i>Indicadores y Métricas
                        </h3>
                        <p class="text-secondary small mb-3">
                            Consulta los datos estadísticos e información institucional actualizada.
                        </p>
                        <a href="<?= $base ?>/metricas" class="btn btn-outline-info btn-sm">Ver Métricas</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 text-light border-secondary shadow-sm" style="background-color: #171a21;">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold text-info mb-2">
                            <i class="fa-solid fa-users me-2"></i>Acceso de Usuarios
                        </h3>
                        <p class="text-secondary small mb-3">
                            Inicia sesión con tu cuenta o administra los usuarios registrados en el sistema.
                        </p>
                        <?php if (isset($_SESSION["login"])) { ?>
                            <a href="<?= $base ?>/user/main" class="btn btn-outline-info btn-sm">Gestionar Usuarios</a>
                        <?php } else { ?>
                            <a href="<?= $base ?>/user/login" class="btn btn-outline-info btn-sm">Iniciar Sesión</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>