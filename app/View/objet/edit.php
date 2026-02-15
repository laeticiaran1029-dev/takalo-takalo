<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold text-warning">Modifier : <?= htmlspecialchars($objet['titre']) ?></h4>
                </div>
                <div class="card-body p-4">
                    <form action="/objet/update/<?= $objet['id'] ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Titre</label>
                            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($objet['titre']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Catégorie</label>
                                <select name="categorie_id" class="form-select" required>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $objet['categorie_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Valeur estimée (Ar)</label>
                                <input type="number" name="prix_estimatif" class="form-control" value="<?= $objet['prix_estimatif'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($objet['description']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Photos actuelles</label>
                            <div class="d-flex gap-2 mb-2">
                                <?php foreach($photos as $p): ?>
                                    <div class="position-relative">
                                        <img src="<?= $p['url'] ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <label class="form-label small text-muted">Ajouter/Remplacer des photos :</label>
                            <input type="file" name="photos[]" class="form-control form-control-sm" multiple accept="image/*">
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/mes-objets" class="btn btn-light px-4">Annuler</a>
                            <button type="submit" class="btn btn-warning px-4">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>