<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold text-primary">Ajouter un nouvel objet</h4>
                </div>
                <div class="card-body p-4">
                    <form action="/objet/store" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Titre de l'objet</label>
                            <input type="text" name="titre" class="form-control" placeholder="Ex: iPhone 13 Pro Max" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Catégorie</label>
                                <select name="categorie_id" class="form-select" required>
                                    <option value="">Choisir une catégorie...</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Valeur estimée (Ar)</label>
                                <input type="number" name="prix_estimatif" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description détaillée</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Décrivez l'état de l'objet, ses accessoires..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Photos (Sélectionnez-en plusieurs)</label>
                            <input type="file" name="photos[]" class="form-control" multiple accept="image/*" required>
                            <div class="form-text">Vous pouvez sélectionner jusqu'à 4 photos simultanément.</div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/mes-objets" class="btn btn-light px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary px-4">Publier l'annonce</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>