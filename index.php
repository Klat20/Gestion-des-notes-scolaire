<?php 
session_start();
    require_once("config/db_connexion.php");
    require("fonction/fonction.php");
    //tableau d'erreur
    $error=[];
    //tableau du message de validation
    $tab_connexion=[];
    

   
    //verifie si le boutton envoyer est active
    if (isset($_POST['submit']))
    { 
      
      extract($_POST);
      
     if (!verifier_tous_champ([$password,$nom]))
     {
        $error['erreur']='veillez remplir tous les champs svp<br/>';
        
     }
     else
     {
      if( $nom<3)
      {
        $error['erreur']='votre nom  est incorrect<br/>';
      }
     
     if(exclus_elemenets($password)==1 || mb_strlen($password)<8)
     {
      $error['pass']='votre mots de passe est incorrect<br/>';
     }
     
    if(empty($error)) 
    {
    
            $requette_user="SELECT * FROM enseignant WHERE nomEnseignant=?  AND password=?";
            $execute_requette_user1=requette($requette_user,[$nom,$password]);
            if(empty( $execute_requette_user1)){
               $error['verif']='vos information ne son pas correct<br/>';
            }else{
              header('Location:http://localhost/notes/etudiant.php');
            }
            // $recup_id_user =$execute_requette_user1->id_user;
            // $_SESSION['id_user']=$recup_id_user;
               
            
            //  $_SESSION['user_connecté']="connected";
            
            //  header('Location:http://localhost/site_equipement/index.php?id_user='.$_SESSION['id_user'].'');
          
    }
        
       
     }
   
    }
      require("views/connexion.views.php");
 ?>