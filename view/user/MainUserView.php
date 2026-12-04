<!-- Main User -->
<section id="usuarios" class="py-5 text-light" style="background-color: #1b2838;">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold text-info mb-1">Usuarios</h2>
            <p class="text-secondary small">Listado de usuarios registrados en el sistema</p>

            <div class="row justify-content-center align-items-center g-2 mt-3">
                <div class="col-md-5">
                    <input type="text" id="filter-usuarios"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="Filtrar por nombre de usuario...">
                </div>
                <div class="col-md-auto">
                    <a href="./new" class="btn btn-primary fw-semibold">
                        <i class="fa-solid fa-user-plus me-1"></i>
                        Agregar nuevo usuario
                    </a>
                </div>
            </div>

            <!-- Sección de errores -->
            <?php if (!empty($errors)) { ?>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <div class="alert alert-danger py-2 mb-0">
                            <?php foreach ($errors as $error) { ?>
                                <div class="small"><?= htmlspecialchars($error) ?></div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row g-4" id="usuarios-list">
            <?php foreach ($listUser as $user) { ?>
                <div class="col-md-4 usuario-card" data-nombre="<?= htmlspecialchars($user->getName()) ?>">
                    <div class="card h-100 text-light border-secondary shadow-sm text-center" style="background-color: #171a21;">
                        <div class="card-body p-4">
                            <div class="text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center border border-info"
                                 style="width: 60px; height: 60px; background-color: #2a475e;">
                                <i class="fa-solid fa-user fs-4"></i>
                            </div>

                            <h3 class="h5 fw-bold text-white mb-1"><?= htmlspecialchars($user->getName()) ?></h3>
                            <p class="text-secondary small mb-1"><?= htmlspecialchars($user->getEmail()) ?></p>
                            <p class="text-secondary small mb-3">
                                <i class="fa-solid fa-phone text-info me-1"></i><?= htmlspecialchars($user->getPhone()) ?>
                            </p>

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                                <button type="button"
                                        class="btn btn-outline-info btn-sm btn-usuario-info"
                                        data-usuario="<?= htmlspecialchars($user->getName()) ?>">
                                    Ver
                                </button>

                                <form method="post" action="./edit" class="m-0">
                                    <input type="hidden" name="id" value="<?= $user->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>

                                <form method="post" action="./delete" class="m-0">
                                    <input type="hidden" name="id" value="<?= $user->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>