<?php 
require_once(__DIR__ . "/Category.php");
$cat1 = new Category("php" , 1 , "intruction de php");
$cat2 = new Category("sql" , 2 , "introduction de sql");
 
echo $cat1->afficher() . "<br>" ;
echo $cat2->afficher() ;
?>