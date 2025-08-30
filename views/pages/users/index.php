<div class="pagetitle">
    <h1>Utilisateur</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active">Utilisateur</li>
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
                            <h5 class="card-title">Total <span>| Utilisateur</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo $users['total']?></h6>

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
                            <h5 class="card-title">Total <span>| Administrateur </span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo $users['total_admin']?></h6>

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
                            <h5 class="card-title">Total <span>| Distributeur</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo $users['total_distributeur']?></h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="filter">
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Filter</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Today</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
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
                                data-bs-target="#largeModal">
                                Ajouter un Utilisateur
                            </button>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title d-flex justify-betwen">Utilisateurs</h5>

                            <table class="table table-borderless datatable">

                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Numero</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($users['data'])): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Aucun utilisateur trouvé.</td>
                                        </tr>
                                        <tr>
                                        <?php else: ?>
                                            <?php foreach ($users['data'] as $index => $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($index + 1) ?></td>
                                            <td><?= htmlspecialchars($user['surname']) ?>-<?= htmlspecialchars($user['name']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td><?= htmlspecialchars($user['phone']) ?></td>
                                            <td><?= htmlspecialchars($user['role']) ?></td>
                                            <td class="d-flex align-items-center justify-content-between" style="gap:10px;">
                                                <a href="/users/profil_user?id=<?= $user['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                                                <a href="/users/profil_user?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                                                <a href="/users/delete?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('etes  vous sur de vouloir supprimer cet utilisateur ?')">Supprimer</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- partie texte -->
        <div class="modal fade" id="largeModal" tabindex="-1">
            <form class="modal-dialog modal-lg" action="/users/store" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter un Utilisateur</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form>
                            <div class="row mb-3">
                                <label for="name" class="col-sm-2 col-form-label">Nom</label>
                                <div class="col-sm-10"> <input type="text" name="name" id="name" class="form-control" required></div>
                            </div>
                            <div class="row mb-3">
                                <label for="surname" class="col-sm-2 col-form-label">Prenom</label>
                                <div class="col-sm-10"> <input type="text" name="surname" id="surname" class="form-control" required></div>
                            </div>
                            <div class="row mb-3">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10"> <input type="email" name="email" id="email" class="form-control" required></div>
                            </div>
                            <div class="row mb-3">
                                <label for="password" class="col-sm-2 col-form-label">Mot de Passe</label>
                                <div class="col-sm-10"> <input type="password" name="password" id="password" class="form-control" required></div>
                            </div>
                            <div class="row mb-3">
                                <label for="phone" class="col-sm-2 col-form-label">Telephone</label>
                                <div class="col-sm-10"> <input type="text" name="phone" id="phone" class="form-control"></div>
                            </div>
                            <div class="row mb-3">
                                <label for="location" class="col-sm-2 col-form-label">Localisation</label>
                                <div class="col-sm-10"> <input type="text" name="location" id="location" class="form-control" required></div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Select Role </label>
                                <div class="col-sm-10">
                                    <select class="form-select" name="role" aria-label="Default select example">
                                        <option selected>Choose Role</option>
                                        <option value="admin">Administrateur</option>
                                        <option value="distributeur">Distribuetur</option>
                                    </select>
                                </div>
                            </div>
                        </form>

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
</section>