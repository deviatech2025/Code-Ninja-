<div class="pagetitle">
   <h1>Profile</h1>
   <nav>
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="/">Home</a></li>
         <li class="breadcrumb-item">Users</li>
         <li class="breadcrumb-item active">Profile</li>
      </ol>
   </nav>
</div>
<section class="section profile">
   <div class="row">
      <div class="col-xl-4">
         <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
               <i class="bi bi-person" style="font-size: 4rem;" alt="Profile"></i>
               <h2><?= $user['name'] ?> <?= $user['surname'] ?></h2>
               <div class="social-links mt-2"> <a href="#" class="twitter"><i class="bi bi-twitter"></i></a> <a href="#"
                     class="facebook"><i class="bi bi-facebook"></i></a> <a href="#" class="instagram"><i
                        class="bi bi-instagram"></i></a> <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
               </div>
            </div>
         </div>
      </div>
      <div class="col-xl-8">
         <div class="card">
            <div class="card-body pt-3">
               <ul class="nav nav-tabs nav-tabs-bordered">
                  <li class="nav-item"> <button class="nav-link active" data-bs-toggle="tab"
                        data-bs-target="#profile-overview">Overview</button></li>
                  <li class="nav-item"> <button class="nav-link" data-bs-toggle="tab"
                        data-bs-target="#profile-edit">Edit Profile</button></li>
                  <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'distributeur'): ?>

                     <li class="nav-item"> <button class="nav-link" data-bs-toggle="tab"
                           data-bs-target="#profile-settings">Distributeur informations</button></li>
                  <?php endif; ?>

                  <li class="nav-item"> <button class="nav-link" data-bs-toggle="tab"
                        data-bs-target="#profile-change-password">Change Password</button></li>
               </ul>
               <div class="tab-content pt-2">
                  <div class="tab-pane fade show active profile-overview" id="profile-overview">
                     <h5 class="card-title">Profile Details</h5>
                     <div class="row">
                        <div class="col-lg-3 col-md-4 label ">Full Name</div>
                        <div class="col-lg-9 col-md-8"><?= $user['name'] ?> <?= $user['surname'] ?></div>
                     </div>
                     <div class="row">
                        <div class="col-lg-3 col-md-4 label">Email</div>
                        <div class="col-lg-9 col-md-8"><?= $user['email'] ?></div>
                     </div>

                     <div class="row">
                        <div class="col-lg-3 col-md-4 label">Phone</div>
                        <div class="col-lg-9 col-md-8"><?= $user['phone'] ?></div>
                     </div>
                     <div class="row">
                        <div class="col-lg-3 col-md-4 label">Address</div>
                        <div class="col-lg-9 col-md-8"><?= $user['location'] ?></div>
                     </div>
                     <div class="row">
                        <div class="col-lg-3 col-md-4 label">Role</div>
                        <div class="col-lg-9 col-md-8"><?= $user['role'] ?></div>
                     </div>
                  </div>
                  <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                     <form action="/users/update" method="post">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <div class="row mb-3">
                           <label for="name" class="col-md-4 col-lg-3 col-form-label">Name</label>
                           <div class="col-md-8 col-lg-9"> <input name="name" type="text" class="form-control" id="name"
                                 value="<?= $user['name'] ?>" required></div>
                        </div>
                        <div class="row mb-3">
                           <label for="surname" class="col-md-4 col-lg-3 col-form-label">SurName</label>
                           <div class="col-md-8 col-lg-9"> <input name="surname" type="text" class="form-control"
                                 id="surname" value="<?= $user['surname'] ?>" required></div>
                        </div>
                        <div class="row mb-3">
                           <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                           <div class="col-md-8 col-lg-9"> <input name="email" type="email" class="form-control"
                                 id="email" value="<?= $user['email'] ?>" required></div>
                        </div>
                        <div class="row mb-3">
                           <label for="phone" class="col-md-4 col-lg-3 col-form-label">Phone</label>
                           <div class="col-md-8 col-lg-9"> <input name="phone" type="text" class="form-control"
                                 id="phone" value="<?= $user['phone'] ?>" required></div>
                        </div>
                        <div class="row mb-3">
                           <label for="location" class="col-md-4 col-lg-3 col-form-label">Address</label>
                           <div class="col-md-8 col-lg-9"> <input name="location" type="text" class="form-control"
                                 value="<?= $user['location'] ?>" required></div>
                        </div>
                        <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                           <div class="row mb-3">
                              <label class="col-sm-2 col-form-label">Role </label>
                              <div class="col-sm-10">
                                 <select class="form-select" name="role" aria-label="Default select example">
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur
                                    </option>
                                    <option value="distributeur" <?= $user['role'] === 'distributeur' ? 'selected' : '' ?>>
                                       Distributeur</option>

                                 </select>
                              </div>
                           </div>
                        <?php endif; ?>

                        <div class="text-center"> <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                     </form>
                  </div>
                  <div class="tab-pane fade pt-3" id="profile-settings">
                     <form method="post" action="/distributors/store" id="distributorForm"> <input type="hidden"
                           name="user_id" value="<?= $userId ?>">
                        <div class="row mb-3"> <label for="name" class="col-md-4 col-lg-3 col-form-label">Nom du
                              distributeur</label>
                           <div class="col-md-8 col-lg-9"> <input name="name" type="text" class="form-control" id="name"
                                 required> </div>
                        </div>
                        <div class="row mb-3"> <label for="phone" class="col-md-4 col-lg-3 col-form-label">Numero de
                              Telephone</label>
                           <div class="col-md-8 col-lg-9"> <input name="phone" type="text" class="form-control"
                                 id="phone" value="" required> </div>
                        </div>
                        <div class="row mb-3"> <label for="geo_location"
                              class="col-md-4 col-lg-3 col-form-label">Localisation (Latitude,Longitude)</label>
                           <div class="col-md-8 col-lg-9"> <input type="text" name="location" id="geo_location"
                                 class="form-control" placeholder="Latitude,Longitude" required> </div>
                           <div class="text-center"> <button type="submit" class="btn btn-primary">Save Changes</button>
                           </div>
                     </form>
                     <script>
                        document.addEventListener('DOMContentLoaded', function() {
                           const geoInput = document.getElementById('geo_location');
                           if (!geoInput.value && navigator.geolocation) {
                              navigator.geolocation.getCurrentPosition(function(position) {
                                 geoInput.value = position.coords.latitude + ',' + position.coords.longitude;
                                 console.log('Localisation préremplie:', geoInput.value);
                              }, function(error) {
                                 console.warn('Erreur géolocalisation:', error);
                                 geoInput.value = 'error';
                              }, {
                                 enableHighAccuracy: true,
                                 timeout: 10000,
                                 maximumAge: 60000
                              });
                           }
                        });
                     </script>



                  </div>
                  <div class="tab-pane fade pt-3" id="profile-change-password">
                     <form action="/users/update" method="POST">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <div class="row mb-3">
                           <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current
                              Password</label>
                           <div class="col-md-8 col-lg-9"> <input name="password" type="password" class="form-control"
                                 id="currentPassword"></div>
                        </div>
                        <div class="row mb-3">
                           <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                           <div class="col-md-8 col-lg-9"> <input name="newpassword" type="password"
                                 class="form-control" id="newPassword"></div>
                        </div>
                        <div class="row mb-3">
                           <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New
                              Password</label>
                           <div class="col-md-8 col-lg-9"> <input name="renewpassword" type="password"
                                 class="form-control" id="renewPassword"></div>
                        </div>
                        <div class="text-center"> <button type="submit" class="btn btn-primary">Change Password</button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>