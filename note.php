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
  $requette_Notes="SELECT * FROM notes WHERE numEtudiant like ?";
  $execute_requette_Notes=requette($requette_Notes,[$searNumEtudiant]);
  
  }else{
    $requette_Notes="SELECT * FROM notes";
    $execute_requette_Notes=requette($requette_Notes);
  }
     
    

   

    if (isset($_POST['submitNotes'])) //verifie si le boutton envoyer est active
    {
      extract($_POST);
      
      //verifier les different erreu que peut entrer le client.
      if (!verifier_tous_champ([$matricule,$codemat,$note])) 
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
            $sql="SELECT * FROM notes WHERE numEtudiant=?  AND codemat=?";
            $execute_sql=requette($sql,[$matricule,$codemat]);
            // var_dump($a->email);
            // die;
            if(!empty($execute_sql)){
    
                $T_requette_updatet=("UPDATE notes set note=? WHERE numEtudiant=? AND codemat=?");
                $T_execute_requette_updatet=requette($T_requette_updatet,[ $note,$matricule,$codemat]);
                 header('Location:/notes/note.php');
           
            }else{
                $requette_inser_user = $db->prepare("INSERT INTO notes ( note, numEtudiant, codemat) VALUES (?,?,?)");
                $requette_inser_user->execute([$note,$matricule,$codemat]);  
                header('Location:/notes/note.php');
            
            }
        }
    } 
    }

    if (isset($_POST['submitDelete']))
    {
        // *************recupere les valeur du formulaire ******************/ 
        extract($_POST);
       $T_requette_deleteDescente = 'DELETE FROM notes WHERE numEtudiant = ?';
       $T_execute_requette_deleteDescente = requette($T_requette_deleteDescente, [$_POST['submitDelete']]);
                
       header('Location:/notes/note.php');
    }

    require("views/notes.views.php");
 ?>