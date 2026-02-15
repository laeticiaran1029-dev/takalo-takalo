<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-7">
            <div id="carouselObjet" class="carousel slide shadow rounded overflow-hidden">
                <div class="carousel-inner">
                    <?php foreach($objet['photos'] as $index => $photo): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= $photo['url'] ?>" class="d-block w-100" style="height: 500px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselObjet" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselObjet" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
        
        <div class="col-md-5">
            <h1 class="fw-bold"><?= htmlspecialchars($objet['titre']) ?></h1>
            <p class="text-muted">Proposé par <strong><?= htmlspecialchars($objet['proprietaire_nom']) ?></strong></p>
            <hr>
            <h4>Description</h4>
            <p><?= nl2br(htmlspecialchars($objet['description'])) ?></p>
            <h3 class="text-primary mt-4">Valeur estimée : <?= number_format($objet['prix_estimatif'], 0, ',', ' ') ?> Ar</h3>
            
            <?php if(isset($_SESSION['user_id']) && $objet['user_id'] != $_SESSION['user_id']): ?>
                <div class="card mt-4 bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title">Proposer un échange</h5>
                        <form action="/proposition/create" method="POST">
                            <input type="hidden" name="objet_demande_id" value="<?= $objet['id'] ?>">
                            <input type="hidden" name="user_receveur_id" value="<?= $objet['user_id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Choisissez un de vos objets :</label>
                                <select name="objet_propose_id" class="form-select" required>
                                    <?php foreach($mesObjets as $monObj): ?>
                                        <option value="<?= $monObj['id'] ?>"><?= $monObj['titre'] ?> (<?= $monObj['prix_estimatif'] ?> Ar)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Envoyer la demande</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>