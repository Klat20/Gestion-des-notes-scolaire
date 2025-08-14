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
                    
                    <input type="submit"  name="submitMoyenne"  value="Moyenne">
                </form>
        </div>

        <div class="col-md-8">
                <h1>Moyenne</h1>
            <table  >
                <thead>
                    <tr>
                        <th>Designations</th>
                        <th>Coefficients</th>
                        <th>Notes</th>
                        <th>Notes Ponderee</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $moy=0; 
                $cof=0;
                if(empty($execute_requette_Moyenne)){
                    ?>
                        <tr class ="ligne">Aucune Descente dans la Base de données</tr>
                      <?php 
                    }else{
                    ?>

                      <?php 
                        if (empty($execute_requette_Moyenne->nomMatiere)){ foreach ($execute_requette_Moyenne as $keydescenteAll) {
                       
                       ?>  
                
                    <tr>
                        <td><?= $keydescenteAll->nomMatiere  ;?></td>
                        <td><?= $keydescenteAll->coefficient  ;?></td>
                        <td><?= $keydescenteAll->note  ;?></td>
                        <td><?= $keydescenteAll->coefficient * $keydescenteAll->note ;?><?php $moy= $moy+  $keydescenteAll->coefficient * $keydescenteAll->note;?> <?php $cof= $cof+  $keydescenteAll->coefficient ;?></td>
                       
                    </tr>
                    <?php 
                 } } else{
                    ?> 
                    <tr>
                        <td><?= $execute_requette_Moyenne->nomMatiere  ;?></td>
                        <td><?= $execute_requette_Moyenne->coefficient  ;?></td>
                        <td><?= $execute_requette_Moyenne->note  ;?></td>
                        <td><?= $execute_requette_Moyenne->coefficient * $execute_requette_Moyenne->note ;?> <?php $moy= $moy+  $execute_requette_Moyenne->coefficient * $execute_requette_Moyenne->note;?> <?php $cof= $cof+  $execute_requette_Moyenne->coefficient ;?></td>
                       
                    </tr>
                    <?php 
                 }
                   ?>
                    <tr class="moyenne">
                        <td></td>
                        <td></td>
                        <td class="resultaMoy" >MOYENNE</td>
                        <td><?=$moy/$cof;?></td>
                        
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="resultaMoy">OBSERVATION</td>
                        <td><?php if($moy/$cof<=4){
                            echo "EXCLUS";
                        }elseif($moy/$cof>4 && $moy/$cof<10 ) {
                            echo "REDOUBLE";
                        }else{
                            echo "ADMIS";
                        } ?></td>
                        
                    </tr>
                    <?php }?>
                    <!-- Ajoutez d'autres lignes pour d'autres étudiants -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
  require("partials/footer.php");
?> 