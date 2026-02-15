<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="text-center mb-4">Admin Takalo</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="/admin/dashboard" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="/admin/categories" class="nav-link text-white active fw-bold"><i class="bi bi-tags me-2"></i> Catégories</a></li>
            <li class="nav-item"><hr class="bg-secondary"></li>
            <li class="nav-item"><a href="/logout" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Déconnexion</a></li>
        </ul>
    </div>

    <div class="flex-grow-1 bg-light p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestion des Catégories</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-circle me-2"></i> Nouvelle Catégorie
            </button>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Nom de la catégorie</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?= $cat['id'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($cat['nom']) ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary me-2" 
                                        onclick="editCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['nom']) ?>')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="/admin/categories/delete/<?= $cat['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Supprimer cette catégorie ? Cela peut affecter les objets liés.')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="/admin/categories/save" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Ajouter une catégorie</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="cat_id">
                <div class="mb-3">
                    <label class="form-label">Nom de la catégorie</label>
                    <input type="text" name="nom" id="cat_nom" class="form-control" required placeholder="Ex: Électronique, Vêtements...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
// Petite fonction JS pour réutiliser la modale en mode "Edition"
function editCategory(id, nom) {
    document.getElementById('modalTitle').innerText = "Modifier la catégorie";
    document.getElementById('cat_id').value = id;
    document.getElementById('cat_nom').value = nom;
    new bootstrap.Modal(document.getElementById('addCategoryModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>