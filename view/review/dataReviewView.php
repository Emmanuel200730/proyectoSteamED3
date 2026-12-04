<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light" style="max-width:600px;">
    <div class="card border-secondary p-4" style="background-color:#171a21;">
        <h4 class="text-info mb-3"><?= $titleDlg ?></h4>
        <form action="<?= $base ?>/review/new" method="post">
            <input type="hidden" name="id" value="<?= $obj->getId() ?>">
            <div class="mb-3"><label class="form-label">Videojuego</label><input type="text" name="game_title" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getGameTitle()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Autor</label><input type="text" name="author" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($obj->getAuthor()) ?>" required></div>
            <div class="mb-3"><label class="form-label">Calificación (1-10)</label><input type="number" min="1" max="10" name="rating" class="form-control bg-dark text-white border-secondary" value="<?= $obj->getRating() ?>" required></div>
            <div class="mb-3"><label class="form-label">Comentario</label><textarea name="comment" class="form-control bg-dark text-white border-secondary" required><?= htmlspecialchars($obj->getComment()) ?></textarea></div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= $base ?>/review/main" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
