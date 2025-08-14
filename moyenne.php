<?php 
session_start();
// appaele de la connexion a la base de donné
     require_once("config/db_connexion.php");
    //  appele de mes fonction
     require("fonction/fonction.php");
   //me renvoie le fichier dans lequel je me trouve  
     $user1="U0001";    //id du premier client de lma base de donne
     $error=[];//tableau d'erreur
    
            $requette_Moyenne="SELECT * FROM notes,matieres where notes.codemat=matieres.codemat and numEtudiant=?";
            $execute_requette_Moyenne=requette($requette_Moyenne,[$_GET['matricule']]);
            // var_dump($execute_requette_Moyenne);
    if (isset($_POST['submitMoyenne'])) //verifie si le boutton envoyer est active
    {
    
      extract($_POST);
      
      //verifier les different erreu que peut entrer le client.
      if (!verifier_tous_champ([$matricule])) 
      {
       $error['tout_les_champ']= 'svp il faut remplir tout les champs</br>';
      }
      else
      {
       
        if(mb_strlen($matricule)<6)
        {
          $error['matricule']='matricule est incorrect</br>';
        }
        
        if(empty($error))
        {
            $sql="SELECT * FROM Etudiant WHERE numEtudiant=? ";
            $execute_sql=requette($sql,[$matricule]);
            if(empty($execute_sql)){
                $error['ereur']='matricule inexistant</br>';
            }else{
                header('Location:/notes/moyenne.php?matricule='.$matricule);
            }
            
        
          }
    } 
    }
    require("views/moyenne.views.php");
 ?>