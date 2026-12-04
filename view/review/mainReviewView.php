<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-info fw-bold"><i class="fa-solid fa-star me-2"></i>Reseñas de la Comunidad</h3>
        <a href="<?= $base ?>/review/new" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>Escribir Reseña</a>
    </div>
    <div class="table-responsive card border-secondary" style="background-color:#171a21;">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>ID</th><th>Juego</th><th>Autor</th><th>Calificación</th><th>Comentario</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($list as $item): ?>
                <tr>
                    <td><?= $item->getId() ?></td>
                    <td class="fw-bold text-white"><?= htmlspecialchars($item->getGameTitle()) ?></td>
                    <td><?= htmlspecialchars($item->getAuthor()) ?></td>
                    <td><span class="badge bg-info text-dark"><?= $item->getRating() ?> / 10</span></td>
                    <td><?= htmlspecialchars($item->getComment()) ?></td>
                    <td class="d-flex gap-1">
                        <form action="<?= $base ?>/review/edit" method="post"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-warning btn-sm">Editar</button></form>
                        <form action="<?= $base ?>/review/delete" method="post" onsubmit="return confirm('¿Eliminar reseña?');"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-danger btn-sm">Eliminar</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
