
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top  ">
    <!-- <a class="navbar-brand" href="#">Etudiant</a> -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
      <li class="nav-item">
          <a class="nav-link coleut-menu hover-text-blue <?php  if(veri_acti("etudiant")==1){echo 'active';} ?> " aria-current="page" href="etudiant.php">Etudiant</a>
        </li>
        <li class="nav-item">
          <a class="nav-link coleut-menu hover-text-blue <?php  if(veri_acti("matiere")==1){echo 'active';} ?>" aria-current="page" href="matiere.php">Matiere</a>

        </li>
        <li class="nav-item">
          <a class="nav-link coleut-menu hover-text-blue <?php  if(veri_acti("note")==1){echo 'active';} ?>" href="note.php">Notes</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link coleut-menu hover-text-blue <?php  if(veri_acti("moy")==1 ||veri_acti("moyenne")==1){echo 'active';} ?>" href="moy.php" >Moyenne</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link coleut-menu " href="#" >Histogramme</a>
          <li class="nav-item">
          <a class="nav-link coleur " href="index.php" >Quitter</a>
        </li>
        </li>
      </ul>
      <form class="d-flex" method="post">
        <input class="form-control me-2" name="search" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit" name="submitsearch">Search</button>
      </form>
    </div>
  
</nav>

