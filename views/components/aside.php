<ul class="sidebar-nav" id="sidebar-nav">

   <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
      <li class="nav-item">
         <a class="nav-link" href="/">
            <i class="bi bi-grid"></i> <span>Dashboard</span>
         </a>
      </li>

      <!-- Utilisateurs (admin seulement) -->
      <li class="nav-item">
         <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-people"></i><span>Utilisateurs</span><i class="bi bi-chevron-down ms-auto"></i>
         </a>
         <ul id="components-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li> <a href="/users/index"> <i class="bi bi-circle"></i><span>Accueil</span> </a></li>
         </ul>
      </li>
   <?php endif; ?>

   <!-- Gaz (accessible à tous) -->
   <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
         <i class="bi bi-journal-text"></i><span>Gaz</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="forms-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
         <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
            <li> <a href="/gaz/index"> <i class="bi bi-circle"></i><span>Accueil</span> </a></li>
         <?php endif; ?>
     <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'distributeur'): ?>
         <li> <a href="/gaz/index_distributeur"> <i class="bi bi-circle"></i><span>Accueil </span> </a></li>
         <?php endif; ?>

      </ul>
   </li>

</ul>