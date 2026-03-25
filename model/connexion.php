<?php
    require_once "database.php";

    abstract class M_connexion
    {
        private static $conn;  //ctrl + d: ndray mande manova
    
        private static function setconndb(){  
            try //gestion d'exception//modifiable
            {   //tentative de connexion, host fotsy: variable, host mena: mot clé de pdo, . : concaténation
                self::$conn = new PDO("mysql:host=".host.";dbname=".namebd.";charset=utf8",user,password); //pilote standard: PDO
                self::$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); 
                //echo 'Connexion réussie';
            }
            catch(PDOException $e) //gestion d'exception (erreur)
            {
                echo "Erreur : " . $e->getMessage();  
            }  
                  
        }
    
        protected function getconndb(){  //heritage 
            if(self::$conn === null)   //egalité strict : ===, egalité large: ==
            {
                self::setconndb();  
            }
            return self::$conn;
        }
        //self=>remplace le nom de la classe lorsque on utilise une variable statique
    }
?>    