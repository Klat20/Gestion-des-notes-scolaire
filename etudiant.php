<?php 
session_start();
// appaele de la connexion a la base de donné
     require_once("config/db_connexion.php");
    //  appele de mes fonction
     require("fonction/fonction.php");
   //me renvoie le fichier dans lequel je me trouve  
     $user1="U0001";    //id du premier client de lma base de donne
     $error=[];//tableau d'erreur


     if (isset($_POST['submitsearch']))
     { 
     // *************recupere les valeur du formulaire ******************/
     extract($_POST);
   
     // ************ requete pour rechercher un employes*********************/
     $searNumEtudiant = $search."%";
     $requette_Etudiant="SELECT * FROM etudiant WHERE filliere like ? OR numEtudiant like ? OR niveau like ?";
     $execute_requette_Etudiant=requette($requette_Etudiant,[$searNumEtudiant, $searNumEtudiant,$searNumEtudiant]);
     
     }else{ 
     $requette_Etudiant="SELECT * FROM etudiant";
     $execute_requette_Etudiant=requette($requette_Etudiant);
    }

           
       
    if (isset($_POST['submitEtudiant'])) //verifie si le boutton envoyer est active
    {
      extract($_POST);
      //expression regulier pour verifier si le numero du client est valide
      $expression="/^(6[2]|6[5-9])([0-9]{7})/";
      $recherche_expression=preg_match($expression,$telephone);
      //verifier les different erreu que peut entrer le client.
      if (!verifier_tous_champ([$matricule,$nom,$telephone,$genre,$niveau,$annee,$filliere])) 
      {
       $error['tout_les_champ']= 'svp il faut remplir tout les champs</br>';
       
      }
      else
      {
      
        if(mb_strlen($nom)<4)
        {
         $error['nom']= 'le nom est incorrect</br>'; 
        }
        if(mb_strlen($matricule)<6)
        {
          $error['speudo']='matricule est incorrect</br>';
        }
        if(mb_strlen($telephone)!=9 ||  $recherche_expression==0 ) 
        {
         $error['numero']='le numero est incorrect </br>';   
        }
        if(empty($error))
        {
            $sql="SELECT * FROM etudiant WHERE numEtudiant=?";
            $execute_sql=requette($sql,[$matricule]);
            // var_dump($a->email);
            // die;
            if(!empty($execute_sql)){
    
                $T_requette_updatet=("UPDATE etudiant set nomEtudiant=?, telephone=?, sexe=?, niveau=?, filliere=?,année=? WHERE numEtudiant=? ");
                $T_execute_requette_updatet=requette($T_requette_updatet,[ $nom,$telephone,$genre,$niveau,$filliere,$annee,$matricule]);
                 header('Location:/notes/etudiant.php');
           
            }else{
          
          $requette_inser_user = $db->prepare("INSERT INTO etudiant ( numEtudiant, nomEtudiant, telephone, sexe, niveau,filliere,année) VALUES (?,?,?,?,?,?,?)");
          $requette_inser_user->execute([$matricule,$nom, $telephone,$genre,$niveau,$filliere,$annee]);
          header('Location:/notes/etudiant.php');
        }  
        }
    } 
    }

    if (isset($_POST['submitDelete']))
    {
        // *************recupere les valeur du formulaire ******************/ 
        extract($_POST);
       $T_requette_deleteDescente = 'DELETE FROM etudiant WHERE numEtudiant = ?';
       $T_execute_requette_deleteDescente = requette($T_requette_deleteDescente, [$_POST['submitDelete']]);      
       header('Location:/notes/etudiant.php');
          
    }
   


    require("views/etudiant.views.php");
 ?>