<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<div class="container py-4 text-light">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-info fw-bold"><i class="fa-solid fa-tags me-2"></i>Categorías</h3>
        <a href="<?= $base ?>/category/new" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>Nueva Categoría</a>
    </div>
    <div class="table-responsive card border-secondary" style="background-color:#171a21;">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($list as $item): ?>
                <tr>
                    <td><?= $item->getId() ?></td>
                    <td class="fw-bold text-white"><?= htmlspecialchars($item->getName()) ?></td>
                    <td><?= htmlspecialchars($item->getDescription()) ?></td>
                    <td class="d-flex gap-1">
                        <form action="<?= $base ?>/category/edit" method="post"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-warning btn-sm">Editar</button></form>
                        <form action="<?= $base ?>/category/delete" method="post" onsubmit="return confirm('¿Eliminar categoría?');"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-danger btn-sm">Eliminar</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
