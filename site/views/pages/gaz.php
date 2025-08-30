<h2 class="text-center my-4">Tous les Gaz</h2>

<div class="container">
    <div class="row">
        <?php if (!empty($gaz)): ?>
            <?php foreach ($gaz as $g): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100 border-0">
                        <a href="/gaz/<?= strtolower($g['name']) ?>" class="text-decoration-none">
                            <?php if (!empty($g['logo'])): ?>
                                <img src="<?= htmlspecialchars($g['logo']) ?>" 
                                     class="card-img-top p-3" 
                                     alt="<?= htmlspecialchars($g['name']) ?>" 
                                     style="height:150px; object-fit:contain;">
                            <?php else: ?>
                                <!-- Fallback si pas de logo -->
                                <div class="d-flex align-items-center justify-content-center bg-light" 
                                     style="height:150px;">
                                    <span class="text-muted">Pas d'image</span>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($g['name']) ?></h5>
                            <p class="card-text text-muted">
                                <?= !empty($g['description']) 
                                    ? htmlspecialchars($g['description']) 
                                    : "Description non disponible." ?>
                            </p>
                        </div>
                        <div class="card-footer text-center bg-white border-0">
                            <a href="/gaz/<?= strtolower($g['name']) ?>" class="btn btn-outline-primary btn-sm">
                                Voir plus
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">Aucun gaz disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
