<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <h2 class="mb-4">Mes Propositions d'Échanges</h2>

    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#recues">Reçues</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#envoyees">Envoyées</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="recues">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover align-middle bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>Objet demandé</th>
                            <th>Objet proposé par l'autre</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recues as $p): ?>
                            <tr>
                                <td><strong><?= $p['objet_demande_titre'] ?></strong></td>
                                <td><span class="text-primary"><?= $p['objet_propose_titre'] ?></span></td>
                                <td><?= $p['date_proposition'] ?></td>
                                <td>
                                    <a href="/proposition/accepter/<?= $p['id'] ?>" class="btn btn-success btn-sm">Accepter</a>
                                    <a href="/proposition/refuser/<?= $p['id'] ?>" class="btn btn-danger btn-sm">Refuser</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>