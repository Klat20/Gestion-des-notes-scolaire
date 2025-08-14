<?php
require("partials/header.php");
       
?>
<div class="container-fluid marge">
    <div class="row">
        <div class="col-md-4">
        <h1>Entrez le matricule</h1>
                <form class="form" method="post">
                <?php   if(!empty($error)){ ?>   
                        <div class="alert alert-danger text-center" role="alert">
                        
                            <?= afficher_error($error);?>
                        
                            </div>
                    <?php  }?> 
                    <label for="nom">Matricule</label>
                    <input type="text" id="nom" name="matricule" placeholder="Entrez le matricule" required>
                    
                    <input type="submit"  name="submitMoy"  value="Moyenne">
                </form>
        </div>

<?php
  require("partials/footer.php");
?> 