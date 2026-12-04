<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light" style="max-width:600px;">
    <div class="card border-secondary p-4" style="background-color:#171a21;">
        <h4 class="text-info mb-3"><?= $titleDlg ?></h4>
        <form action="<?= $base ?>/game/new" method="post">
            <input type="hidden" name="id" value="<?= $obj->getId() ?>">
            <div class="mb-3"><label class="form-label">Título</label><input type="text" name="title" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getTitle()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Género</label><input type="text" name="genre" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getGenre()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Desarrollador</label><input type="text" name="developer" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getDeveloper()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Precio ($)</label><input type="number" step="0.01" name="price" class="form-control bg-dark text-white border-secondary" value="<?= $obj->getPrice() ?>" required></div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= $base ?>/game/main" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
