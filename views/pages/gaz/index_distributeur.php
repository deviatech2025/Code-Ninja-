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
                                    <h6>10</h6>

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
                            <h5 class="card-title">Total Gaz <span>| Disponible </span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>10</h6>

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
                            <h5 class="card-title">Total Gaz<span>| Indispoble</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>10</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card recent-sales overflow-auto">


                        <div class="filter">
                            <!-- button -->
                            <button
                                type="button"
                                class="btn btn-success"
                                data-bs-toggle="modal"
                                data-bs-target="#add-gaz-x">
                                Ajouter un Gaz
                            </button>
                        </div>
                        <div class="card-body">

                            <h5 class="card-title">Vos gaz <span>| Today</span></h5>
                            <div class="row">
                                <?php if (empty($gaz)): ?>
                                    <h5 class="text-center">Aucun gaz enregistré.</h5>
                                <?php else: ?>
                                    <form action="/gaz/update-quantities" method="post">
                                        <div class="row">
                                            <?php foreach ($gaz as $item): ?>
                                                <div class="col-3 mb-3" style="min-width:220px">
                                                    <div class="card">
                                                        <img src="/model/public/assets/img/<?= htmlspecialchars($item['gaz_image']) ?>" class="card-img-top" style="height:200px">
                                                        <div class="card-body">
                                                            <h5 class="card-title"><?= htmlspecialchars($item['gaz_type_name']) ?></h5>
                                                            <div class="mb-2">
                                                                <label>Quantité :</label>
                                                                <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" class="form-control" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- partie texte -->
        <!-- Modal Ajouter un Gaz -->
        <div class="modal fade" id="add-gaz-x" tabindex="-1">
            <form class="modal-dialog modal-lg" action="/gaz/stores" method="post" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un Gaz</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Sélection All Gaz -->
                        <div class="row mb-3">
                            <label for="all_gaz_id" class="col-sm-2 col-form-label">Type de Gaz</label>
                            <div class="col-sm-10">
                                <select name="all_gaz_id" id="all_gaz_id" class="form-control" required>
                                    <option value="">Sélectionner le gaz</option>
                                    <?php foreach ($allgaz as $gaz): ?>
                                        <option value="<?= $gaz['id'] ?>"><?= htmlspecialchars($gaz['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Quantité -->
                        <div class="row mb-3">
                            <label for="quantity" class="col-sm-2 col-form-label">Quantité</label>
                            <div class="col-sm-10">
                                <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
                            </div>
                        </div>

                        <!-- Distributor_id caché (récupéré via le user connecté) -->
                        <input type="hidden" name="distributor_id" value="<?= $distributorId ?? null ?>">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </form>
        </div>



        <!-- modifier gaz -->
</section>