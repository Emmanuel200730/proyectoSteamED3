<section id="usuarios" class="py-5 text-light" style="background-color: #1b2838;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card text-light border-secondary shadow-sm" style="background-color: #171a21;">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h2 class="h4 fw-bold text-info mb-1">Iniciar Sesión</h2>
                            <p class="text-secondary small mb-0">
                                Proporciona tus credenciales de acceso
                            </p>
                        </div>

                        <!-- Sección de errores -->
                        <?php if (!empty($errors)) { ?>
                            <div class="alert alert-danger py-2">
                                <?php foreach ($errors as $error) { ?>
                                    <div class="small"><?= htmlspecialchars($error) ?></div>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <form method="post" action="./login">
                            <div class="mb-3">
                                <label for="email" class="form-label small text-secondary">Correo electrónico</label>
                                <input type="email" id="email" name="email"
                                       class="form-control bg-dark text-white border-secondary"
                                       placeholder="Proporciona el correo electrónico"
                                       value="<?= htmlspecialchars($email ?? "") ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small text-secondary">Contraseña</label>
                                <input type="password" id="password" name="password"
                                       class="form-control bg-dark text-white border-secondary"
                                       placeholder="Proporciona la contraseña"
                                       value="<?= htmlspecialchars($password ?? "") ?>" required>
                            </div>

                            <div class="d-flex justify-content-center gap-2">
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                    Entrar
                                </button>
                                <a href="../" class="btn btn-outline-secondary px-4">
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
