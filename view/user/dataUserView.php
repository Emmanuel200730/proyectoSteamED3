<?php
$tipoPassword = $tipoPassword ?? "password";
?>

<section id="usuarios" class="py-5 text-light" style="background-color: #1b2838;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card text-light border-secondary shadow-sm" style="background-color: #171a21;">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h2 class="h4 fw-bold text-info mb-1"><?= $titleDlg ?></h2>
                            <p class="text-secondary small mb-0">Proporciona los datos del usuario</p>
                        </div>

                        <!-- Sección de errores -->
                        <?php if (!empty($errors)) { ?>
                            <div class="alert alert-danger py-2">
                                <?php foreach ($errors as $error) { ?>
                                    <div class="small"><?= htmlspecialchars($error) ?></div>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <form method="post" action="./new">
                            <input type="hidden" id="id" name="id" value="<?= $objUser->getId() ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label small text-secondary">Nombre</label>
                                <input type="text" id="name" name="name"
                                       class="form-control bg-dark text-white border-secondary"
                                       placeholder="Proporciona el nombre"
                                       value="<?= htmlspecialchars($objUser->getName()) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label small text-secondary">Correo electrónico</label>
                                <input type="email" id="email" name="email"
                                       class="form-control bg-dark text-white border-secondary"
                                       placeholder="Proporciona el correo electrónico"
                                       value="<?= htmlspecialchars($objUser->getEmail()) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label small text-secondary">Teléfono</label>
                                <input type="text" id="phone" name="phone"
                                       class="form-control bg-dark text-white border-secondary"
                                       placeholder="Proporciona el teléfono"
                                       value="<?= htmlspecialchars($objUser->getPhone()) ?>" required>
                            </div>

                            <?php if ($tipoPassword !== "hidden") { ?>
                                <div class="mb-4">
                                    <label for="password" class="form-label small text-secondary">Contraseña</label>
                                    <input type="<?= $tipoPassword ?>" id="password" name="password"
                                           class="form-control bg-dark text-white border-secondary"
                                           placeholder="Proporciona la contraseña"
                                           value="<?= htmlspecialchars($objUser->getPassword()) ?>" required>
                                </div>
                            <?php } else { ?>
                                <input type="hidden" id="password" name="password"
                                       value="<?= htmlspecialchars($objUser->getPassword()) ?>">
                            <?php } ?>

                            <div class="d-flex justify-content-center gap-2 mt-4">
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                    Guardar
                                </button>
                                <a href="./main" class="btn btn-outline-secondary px-4">
                                    Cancelar
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>