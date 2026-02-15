<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Mes Objets</h2>
        <a href="/objet/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Ajouter un objet</a>
    </div>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Aperçu</th>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Valeur Est.</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($mesObjets as $obj): ?>
                <tr>
                    <td><img src="<?= $obj['photo'] ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;"></td>
                    <td><span class="fw-bold"><?= htmlspecialchars($obj['titre']) ?></span></td>
                    <td><?= $obj['categorie_nom'] ?></td>
                    <td><?= number_format($obj['prix_estimatif'], 0, ',', ' ') ?> Ar</td>
                    <td>
                        <span class="badge <?= $obj['status'] == 'disponible' ? 'bg-success' : 'bg-warning' ?>">
                            <?= ucfirst($obj['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="/objet/edit/<?= $obj['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="/objet/delete/<?= $obj['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet objet ?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include __DIR__ . '/../layout/footer.php'; ?>