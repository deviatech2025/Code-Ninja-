<div class="pagetitle">
    <h1>Gaz</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active">Gaz</li>
        </ol>
    </nav>
</div>
<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Today</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Total <span>| Gaz</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo $gaz['total']?></h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card revenue-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Today</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Total <span>| Distributeur </span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>4</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-12">
                    <div class="card info-card customers-card">
                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Today</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Total <span>| Gaz disponible</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo $gaz['total']?></h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">

                        <!-- Bouton Ajouter un Gaz -->
                        <div class="filter mb-3">
                            <button
                                type="button"
                                class="btn btn-success"
                                data-bs-toggle="modal"
                                data-bs-target="#add-gaz">
                                Ajouter un Gaz
                            </button>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title">Listes des <span>| Gaz </span></h5>
                            <div class="row">
                                <?php if (empty($gaz['data'])): ?>
                                    <div class="col-12 text-center">
                                        <h5>Aucun gaz enregistré.</h5>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($gaz['data'] as $item): ?>
                                        <div class="col-3 mb-3" style="min-width:220px">
                                            <div class="card h-100">
                                                <img src="../../../model/public/assets/img/<?= htmlspecialchars($item['path']) ?>"
                                                    class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>" style="height: 200px;">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h5 class="card-title mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                                                        <div class="btn-group" role="group">
                                                            <a href="/gaz/edit?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm">
                                                                <i class="bi bi-pencil-fill"></i>
                                                            </a>
                                                            <a href="/gaz/delete?id=<?= $item['id'] ?>" class="btn btn-danger btn-sm"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?')">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <p class="card-text">Description: <?= htmlspecialchars($item['description']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- partie texte -->
        <div class="modal fade" id="add-gaz" tabindex="-1">
            <form class="modal-dialog modal-lg" action="/gaz/store" method="post" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un Gaz</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row mb-3">
                            <label for="name" class="col-sm-2 col-form-label">Nom du Gaz</label>
                            <div class="col-sm-10"> <input type="text" name="name" id="name" class="form-control" required></div>
                        </div>

                        <div class="row mb-3">
                            <label for="path" class="col-sm-2 col-form-label">Logo</label>
                            <div class="col-sm-10"> <input class="form-control" type="file" id="path" name="path" accept="image/*" required></div>
                        </div>

                        <div class="row mb-3">
                            <label for="price" class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10"> <textarea name="description" id="description" class="form-control" cols="30" rows="5"></textarea></div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-danger"
                            data-bs-dismiss="modal">
                            Fermer
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- modifier gaz -->
</section>