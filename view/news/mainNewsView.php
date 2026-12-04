<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-info fw-bold"><i class="fa-solid fa-newspaper me-2"></i>Gestión de Noticias</h3>
        <a href="<?= $base ?>/news/new" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>Nueva Noticia</a>
    </div>
    <div class="table-responsive card border-secondary" style="background-color:#171a21;">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>ID</th><th>Título</th><th>Resumen</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($list as $item): ?>
                <tr>
                    <td><?= $item->getId() ?></td>
                    <td class="fw-bold text-white"><?= htmlspecialchars($item->getTitle()) ?></td>
                    <td><?= htmlspecialchars($item->getSummary()) ?></td>
                    <td><?= htmlspecialchars($item->getPublishDate()) ?></td>
                    <td class="d-flex gap-1">
                        <form action="<?= $base ?>/news/edit" method="post"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-warning btn-sm">Editar</button></form>
                        <form action="<?= $base ?>/news/delete" method="post" onsubmit="return confirm('¿Eliminar noticia?');"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-danger btn-sm">Eliminar</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
