<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4 text-center mb-4">
                <i class="fas fa-exchange-alt text-primary"></i> Objets disponibles
            </h1>
        </div>
    </div>
    
    <!-- Barre de recherche -->
    <div class="row mb-4">
        <div class="col-12">
            <form action="/search" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" 
                           name="q" 
                           class="form-control form-control-lg" 
                           placeholder="Rechercher un objet..." 
                           value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
                
                <div class="col-md-4">
                    <select name="categorie" class="form-select form-select-lg">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" 
                                    <?= (isset($selectedCategorie) && $selectedCategorie == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if (isset($keyword) && !empty($keyword)): ?>
        <div class="alert alert-info">
            Résultats pour : <strong><?= htmlspecialchars($keyword) ?></strong>
        </div>
    <?php endif; ?>
    
    <!-- Liste des objets -->
    <div class="row">
        <?php if (empty($objets)): ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Aucun objet disponible pour le moment.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($objets as $objet): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card objet-card h-100">
                        <?php if ($objet['photo_principale']): ?>
                            <img src="<?= htmlspecialchars($objet['photo_principale']) ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($objet['titre']) ?>"
                                 style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($objet['titre']) ?></h5>
                            
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="fas fa-tag"></i> <?= htmlspecialchars($objet['categorie_nom']) ?>
                                </small>
                            </p>
                            
                            <p class="card-text text-truncate">
                                <?= htmlspecialchars(substr($objet['description'], 0, 80)) ?>...
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">
                                    <?= number_format($objet['prix_estimatif'], 0, ',', ' ') ?> Ar
                                </span>
                                
                                <span class="badge badge-disponible">
                                    <?= ucfirst($objet['statut']) ?>
                                </span>
                            </div>
                            
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> 
                                    <?= htmlspecialchars($objet['user_prenom']) ?> 
                                    <?= htmlspecialchars($objet['user_nom']) ?>
                                </small>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="/objet/<?= $objet['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Voir détails
                                </a>
                                
                                <a href="/objet/<?= $objet['id'] ?>/historique" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-history"></i> Historique
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination['total'] > 1): ?>
        <nav aria-label="Navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $pagination['total']; $i++): ?>
                    <li class="page-item <?= ($i == $pagination['current']) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= isset($selectedCategorie) ? '&categorie='.$selectedCategorie : '' ?><?= isset($keyword) ? '&q='.$keyword : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>