<?php
require("partials/header.php");
       
?>
<div class="container-fluid marge">
    <div class="row">
        <div class="col-md-4">
            <h1>Ajouter d'un Matière</h1>
                <form class="form" method="post">
                <?php   if(!empty($error)){ ?>   
                        <div class="alert alert-danger text-center" role="alert">
                        
                            <?= afficher_error($error);?>
                        
                            </div>
                    <?php  }?> 
                    <label for="nom">Codemat</label>
                    <input type="text" id="codemat" name="codemat" placeholder="Entrez le codemat" required>
                    
                    <label for="prenom">Libelle:</label>
                    <input type="text" id="libelle" name="libelle" placeholder="Entrez le libelle" required>
                    
                    <label for="email">Coefficient:</label>
                    <input type="text" id="coefficient" name="coefficient" placeholder="Entrez le coefficient" required>
                    
                
                    <input type="submit" name="submitMatiere" value="Ajouter">
                </form>
        </div>

        <div class="col-md-8">
                <h1>Liste des Matières</h1>
            <table>
                <thead>
                    <tr>
                        <th>Codemat</th>
                        <th>Libelle</th>
                        <th>Coefficient</th>
                        <th class="actions">Modifier</th>
                        <th class="actions">Ajouter</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($execute_requette_Matiere)){?>
                        <tr class ="ligne">Aucune Descente dans la Base de données</tr>
                      <?php }?>

                      <?php   if (empty($execute_requette_Matiere->codemat)){ foreach ($execute_requette_Matiere as $keydescenteAll) {
                       
                       ?>  
                    <tr>
                        <td> <?= $keydescenteAll->codemat  ;?></td>
                        <td><?= $keydescenteAll->nomMatiere  ;?></td>
                        <td><?= $keydescenteAll->coefficient  ;?></td>
                       
                            <td class="actions">
                                    <button class="modify-btn"   value="<?= $keydescenteAll->codemat  ;?>" onclick="fillFormFieldsMatiere('<?= $keydescenteAll->codemat; ?>', '<?= $keydescenteAll->nomMatiere; ?>', '<?= $keydescenteAll->coefficient; ?>')">Modifier</button>
                            </td>
                       
                        <form method="post"  >
                            <td class="actions"> 
                                    <button class="add-btn" type="submit" name="submitDelete" value="<?= $keydescenteAll->codemat  ;?>">Supprimer</button>
                            </td>
                        </form  >
                    </tr>
                    <?php  } } else{?> 
                    <tr>
                    <td> <?= $execute_requette_Matiere->codemat  ;?></td>
                        <td><?= $execute_requette_Matiere->nomMatiere  ;?></td>
                        <td><?= $execute_requette_Matiere->coefficient  ;?></td>
                        
                            <td class="actions">
                                    <button class="modify-btn"  value="<?= $execute_requette_Matiere->codemat  ;?>" onclick="fillFormFieldsMatiere('<?= $execute_requette_Matiere->codemat; ?>', '<?= $execute_requette_Matiere->nomMatiere; ?>', '<?= $execute_requette_Matiere->coefficient; ?>')">Modifier</button>
                            </td>
                        
                        <form method="post"  >
                            <td class="actions">  
                                    <button class="add-btn" type="submit" name="submitDelete"  value="<?= $execute_requette_Matiere->codemat  ;?>">Supprimer</button>
                            </td>
                        </form  >
                    </tr>
                    <?php  }  ?> 
                    <!-- Ajoutez d'autres lignes pour d'autres étudiants -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
  require("partials/footer.php");
?> 