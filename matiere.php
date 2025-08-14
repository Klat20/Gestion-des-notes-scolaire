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
     $requette_Matiere="SELECT * FROM matieres WHERE codemat like  ?";
     $execute_requette_Matiere=requette($requette_Matiere,[$searNumEtudiant]);
     
     }else{
        $requette_Matiere="SELECT * FROM matieres";
        $execute_requette_Matiere=requette($requette_Matiere);
   
     }

    
     
    if (isset($_POST['submitMatiere'])) //verifie si le boutton envoyer est active
    {
      extract($_POST);
      
      //verifier les different erreu que peut entrer le client.
      if (!verifier_tous_champ([$codemat,$libelle,$coefficient])) 
      {
       $error['tout_les_champ']= 'svp il faut remplir tout les champs</br>';
       
      }
      else
      {
       
        if($coefficient<=0)
        {
          $error['coefficient']='coefficient est incorrect</br>';
        }
        
        if(empty($error))
        {
            $sql="SELECT * FROM matieres WHERE  codemat=?";
            $execute_sql=requette($sql,[$codemat]);
            // var_dump($a->email);
            // die;
            if(!empty($execute_sql)){
    
                $T_requette_updatet=("UPDATE matieres set nomMatiere=?, coefficient=? WHERE  codemat=?");
                $T_execute_requette_updatet=requette($T_requette_updatet,[ $libelle,$coefficient,$codemat]);
                 header('Location:/notes/matiere.php');
           
            }
            $requette_inser_user = $db->prepare("INSERT INTO matieres ( codemat, nomMatiere, coefficient) VALUES (?,?,?)");
            $requette_inser_user->execute([$codemat,$libelle,$coefficient]);  
            header('Location:/notes/matiere.php');
           
        
          }
    } 
    }

    if (isset($_POST['submitDelete']))
    {
        // *************recupere les valeur du formulaire ******************/ 
        extract($_POST);
       $T_requette_deleteDescente = 'DELETE FROM matieres WHERE codemat = ?';
       $T_execute_requette_deleteDescente = requette($T_requette_deleteDescente, [$_POST['submitDelete']]);
                
       header('Location:/notes/matiere.php');
           
          
    }
   


    require("views/Matiere.views.php");
 ?>