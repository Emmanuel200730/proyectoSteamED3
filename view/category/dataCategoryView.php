<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light" style="max-width:600px;">
    <div class="card border-secondary p-4" style="background-color:#171a21;">
        <h4 class="text-info mb-3"><?= $titleDlg ?></h4>
        <form action="<?= $base ?>/category/new" method="post">
            <input type="hidden" name="id" value="<?= $obj->getId() ?>">
            <div class="mb-3"><label class="form-label">Nombre</label><input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getName()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Descripción</label><input type="text" name="description" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getDescription()) ?>" required></div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= $base ?>/category/main" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
