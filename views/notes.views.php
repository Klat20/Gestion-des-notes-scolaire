<?php
require("partials/header.php");
       
?>
<div class="container-fluid marge">
    <div class="row">
        <div class="col-md-4">
            <h1>Ajouter d'une Note</h1>
            <form class="form" method="post">
                    <?php   if(!empty($error)){ ?>   
                        <div class="alert alert-danger text-center" role="alert">
                        
                            <?= afficher_error($error);?>
                        
                            </div>
                    <?php  }?> 
                    <label for="nom">Matriclue</label>
                    <input type="text" id="matricule" name="matricule" placeholder="Entrez le Matriclue" required>
                    
                    <label for="prenom">Codemat:</label>
                    <input type="text" id="codemat" name="codemat" placeholder="Entrez le Codemat" required>
                    
                    <label for="email">Note:</label>
                    <input type="text" id="note" name="note" placeholder="Entrez la note" required>
                    
                
                    <input type="submit" name="submitNotes" value="Ajouter">
                </form>
        </div>

        <div class="col-md-8">
                <h1>Liste des Notes</h1>
            <table>
                <thead>
                    <tr>
                        <th>Matriclue</th>
                        <th>Codemat</th>
                        <th>Note</th>
                        <th class="actions">Modifier</th>
                        <th class="actions">Ajouter</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($execute_requette_Notes)){?>
                        <tr class ="ligne">Aucune Descente dans la Base de données</tr>
                      <?php }?>

                      <?php   if (empty($execute_requette_Notes->codemat)){ foreach ($execute_requette_Notes as $keydescenteAll) {
                       
                       ?>  
                    <tr>
                        <td><?= $keydescenteAll->numEtudiant  ;?></td>
                        <td><?= $keydescenteAll->codemat  ;?></td>
                        <td><?= $keydescenteAll->note  ;?></td>
                      
                        <td class="actions">
                           
                                <button class="modify-btn"  value="<?= $keydescenteAll->numEtudiant  ;?>"  onclick="fillFormFields('<?= $keydescenteAll->numEtudiant; ?>', '<?= $keydescenteAll->codemat; ?>', '<?= $keydescenteAll->note; ?>')">Modifier</button>
                            
                        </td>
                       
                        <form method="post"  >
                        <td class="actions">
                          
                                <button class="add-btn" type="submit" name="submitDelete" value="<?= $keydescenteAll->numEtudiant  ;?>">Supprimer</button>
                            
                        </td>
                        </form  >
                    </tr>
                    <?php  } } else{?> 
                    <tr>
                        <td><?= $execute_requette_Notes->numEtudiant  ;?></td>
                        <td><?= $execute_requette_Notes->codemat  ;?></td>
                        <td><?= $execute_requette_Notes->note  ;?></td>
                       
                        <td class="actions">
                          
                                <button class="modify-btn"   value="<?= $execute_requette_Notes->numEtudiant  ;?>"  onclick="fillFormFields('<?= $keydescenteAll->numEtudiant; ?>', '<?= $keydescenteAll->codemat; ?>', '<?= $keydescenteAll->note; ?>')">Modifier</button>
                           
                        </td>
                       
                        <form method="post"  >
                        <td class="actions">
                            
                                <button class="add-btn" type="submit" name="submitDelete" value="<?= $execute_requette_Notes->numEtudiant  ;?>">Supprimer</button>
                            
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