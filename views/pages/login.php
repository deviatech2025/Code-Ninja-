<?php
// La session est déjà démarrée dans index.php, donc pas besoin de la redémarrer ici
?>

<div class="container">
   <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
               <div class="logo-login py-4"> <a href="/" class=""> <img src="../../public/assets/img/logo.jpg" alt=""> </a></div>
               <div class="card mb-3">
                  <div class="card-body">
                     <div class="pt-4 pb-2">
                        <h5 class="card-title text-center pb-0 fs-4">Connexion</h5>
                        <?php if (isset($_SESSION['toast']) && $_SESSION['toast']['type'] === 'error'): ?>
                           <div class="alert alert-danger text-center"><?= $_SESSION['toast']['message'] ?></div>
                           <?php unset($_SESSION['toast']); ?>
                        <?php endif; ?>

                     </div>

                     <form class="row g-3 needs-validation" method="post" action="/log" novalidate>
                        <!-- Ajoutez ce champ hidden -->
                        <input type="hidden" name="csrf_token" value="test_token">
                        <div class="col-12">
                           <label for="email" class="form-label">Email</label>
                           <div class="input-group has-validation">
                              <span class="input-group-text" id="inputGroupPrepend">@</span>
                              <input type="email" name="email" class="form-control" id="email" required>
                              <div class="invalid-feedback">Please enter your email.</div>
                           </div>
                        </div>
                        <div class="col-12">
                           <label for="password" class="form-label">Mot de passe</label>
                           <input type="password" name="password" class="form-control" id="password" required>
                           <div class="invalid-feedback">Please enter your password!</div>
                        </div>
                        <div class="col-12">
                           <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                              <label class="form-check-label" for="rememberMe">Remember me</label>
                           </div>
                        </div>
                        <div class="col-12">
                           <button class="btn btn-primary w-100" type="submit">Login</button>
                        </div>

                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>