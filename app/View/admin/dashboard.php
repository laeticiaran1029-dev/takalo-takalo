<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="text-center mb-4">Admin Takalo</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="/admin/dashboard" class="nav-link text-white active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="/admin/categories" class="nav-link text-white"><i class="bi bi-tags me-2"></i> Catégories</a></li>
            <li class="nav-item"><hr class="bg-secondary"></li>
            <li class="nav-item"><a href="/logout" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Déconnexion</a></li>
        </ul>
    </div>

    <div class="flex-grow-1 bg-light p-4">
        <h2 class="mb-4">Statistiques Générales</h2>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body py-4">
                        <h6 class="text-uppercase small fw-bold">Utilisateurs Inscrits</h6>
                        <h2 class="mb-0"><?= $stats['total_users'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body py-4">
                        <h6 class="text-uppercase small fw-bold">Échanges Effectués</h6>
                        <h2 class="mb-0"><?= $stats['total_echanges'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body py-4">
                        <h6 class="text-uppercase small fw-bold">Objets en circulation</h6>
                        <h2 class="mb-0"><?= $stats['total_objets'] ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Derniers Échanges</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Utilisateur A</th>
                                <th>Échange contre</th>
                                <th>Utilisateur B</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($derniersEchanges as $e): ?>
                            <tr>
                                <td><?= $e['date_echange'] ?></td>
                                <td><?= $e['user1'] ?> (<?= $e['objet1'] ?>)</td>
                                <td class="text-center"><i class="bi bi-arrow-left-right text-primary"></i></td>
                                <td><?= $e['user2'] ?> (<?= $e['objet2'] ?>)</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>