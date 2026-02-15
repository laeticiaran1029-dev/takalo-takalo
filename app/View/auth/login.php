<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px;">
        <div class="card-body p-5">
            <h3 class="text-center fw-bold mb-4">Connexion</h3>
            <form action="/login" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required placeholder="********">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Se connecter</button>
            </form>
            <div class="text-center mt-4">
                <p class="small text-muted">Pas encore de compte ? <a href="/register" class="text-decoration-none">S'inscrire</a></p>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>