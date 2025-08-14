<?php
require("partials/header.php");
       
?>
<div class="container-fluid marge ">
    <div class="row">
        <div class="col-md-4">
            <h1>Ajouter un étudiant</h1>
                <form class="form" method="post">
                    <?php   if(!empty($error)){ ?>   
                        <div class="alert alert-danger text-center" role="alert">
                        
                            <?= afficher_error($error);?>
                        
                            </div>
                    <?php  }?> 
                        <label for="nom">Matricule</label>
                    <input type="text" id="matricule" name="matricule" placeholder="Entrez le Mtricule" required>
                    
                    <label for="prenom">Nom:</label>
                    <input type="text" id="nom" name="nom" placeholder="Entrez le Nom" required>
                    
                    <label for="email">Telephone:</label>
                    <input type="text" id="telephone" name="telephone" placeholder="Entrez le Telephone" required>
                    
                    <label for="age">genre:</label>
                    <input type="text" id="genre" name="genre" placeholder="Homme ou Femme" required>

                    <label for="niveau">fillière:</label>
                    <input type="text" id="fillière" name="filliere" placeholder="Entrez lea fillière" required>
                    
                    <label for="niveau">Niveau:</label>
                    <input type="text" id="niveau" name="niveau" placeholder="Entrez le niveau" required>
                    
                    <label for="ville">année:</label>
                    <input type="text" id="annee" name="annee" placeholder="Entrez l'année academique" required>
                    
                    <input type="submit" name="submitEtudiant" value="Ajouter">
                </form>
        </div>

        <div class="col-md-8">
                <h1>Liste des étudiants</h1>
            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Telephone</th>
                        <th>genre</th>
                        <th>Niveau</th>
                        <th>fillière</th>
                        <th>année</th>
                        <th>Modifier</th>
                        <th>Ajouter</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($execute_requette_Etudiant)){?>
                        <tr class ="ligne">Aucune Descente dans la Base de données</tr>
                      <?php }?>

                      <?php   if (empty($execute_requette_Etudiant->nomEtudiant)){ foreach ($execute_requette_Etudiant as $keydescenteAll) {
                       
                       ?>  
                    <tr>
                        <td> <?= $keydescenteAll->numEtudiant  ;?></td>
                        <td><?= $keydescenteAll->nomEtudiant  ;?></td>
                        <td><?= $keydescenteAll->telephone  ;?></td>
                        <td><?= $keydescenteAll->sexe  ;?></td>
                        <td><?= $keydescenteAll->niveau  ;?></td>
                        <td><?= $keydescenteAll->filliere  ;?></td>
                        <td><?= $keydescenteAll->année  ;?></td>
                        <td class="actions">
                            
                                <button class="modify-btn"  value="<?= $keydescenteAll->numEtudiant  ;?>" onclick="fillFormFieldsEtudiant('<?= $keydescenteAll->numEtudiant; ?>', '<?= $keydescenteAll->nomEtudiant  ;?>', '<?= $keydescenteAll->telephone  ;?>',
                                '<?= $keydescenteAll->sexe  ;?>','<?= $keydescenteAll->niveau  ;?>','<?= $keydescenteAll->filliere  ;?>','<?= $keydescenteAll->année  ;?>')">Modifier</button>
                         
                        </td>
                        <form method="post"  >
                        <td class="actions">
                            
                                <button class="add-btn" type="submit" name="submitDelete" value="<?= $keydescenteAll->numEtudiant  ;?>">Supprimer</button>
                           
                        </td>
                        </form  >
                    </tr>
                    <?php  } } else{?> 
                    <tr>
                        <td> <?= $execute_requette_Etudiant->numEtudiant  ;?></td>
                        <td><?= $execute_requette_Etudiant->nomEtudiant  ;?></td>
                        <td><?= $execute_requette_Etudiant->telephone  ;?></td>
                        <td><?= $execute_requette_Etudiant->sexe  ;?></td>
                        <td><?= $execute_requette_Etudiant->niveau  ;?></td>
                        <td><?= $execute_requette_Etudiant->filliere  ;?></td>
                        <td><?= $execute_requette_Etudiant->année  ;?></td>
                        <td class="actions">
                            
                                <button class="modify-btn"  value="<?= $execute_requette_Etudiant->numEtudiant  ;?>" onclick="fillFormFieldsEtudiant('<?= $execute_requette_Etudiant->numEtudiant; ?>', '<?= $execute_requette_Etudiant->nomEtudiant  ;?>', '<?= $execute_requette_Etudiant->telephone  ;?>',
                                '<?= $execute_requette_Etudiant->sexe  ;?>','<?= $execute_requette_Etudiant->niveau  ;?>','<?= $execute_requette_Etudiant->filliere  ;?>','<?= $execute_requette_Etudiant->année  ;?>')">Modifier</button>
                          
                        </td>
                        <form method="post"  >
                        <td class="actions">
                           
                                <button class="add-btn" type="submit" name="submitDelete"  value="<?= $execute_requette_Etudiant->numEtudiant  ;?>">Supprimer</button>
                            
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