<?php
    require_once "database.php";
    
    abstract class M_connexion
    {
        private static $cnxbd;
    
        private static function setcnxbd(){
            try
            {
                self::$cnxbd = new PDO("mysql:host=".server.";dbname=".nombd.";charset=utf8",utilisateur,pwd);
                self::$cnxbd->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                //echo 'Connexion réussie';
            }
            catch(PDOException $E)
            {
                echo "Erreur : " . $E->getMessage();
            }  
                  
        }
    
        protected function getcnxbd(){
            if(self::$cnxbd === null)
            {
                self::setcnxbd();
            }
            return self::$cnxbd;
        }
        //self=>remplace le nom de la classe lorsque on utilise une variable statique
    }
?>