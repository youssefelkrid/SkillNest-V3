<?php 
require_once(__DIR__ . "/Category.php");
$cat1 = new Category("php" , 1 , "intruction de php");
$cat2 = new Category("sql" , 2 , "introduction de sql");
 
echo $cat1->afficher() . "<br>" ;
echo $cat2->afficher() ;
?>
<?php 
require_once "Enrollment.php";
try{
    $enrollment = new Enrollment(1,"2027-01-01",80);
    echo "progression = " . $enrollment->getprogress();
    $enrollment = new Enrollment(1,"2027-01-01",120);
     echo "progression = " . $enrollment->getprogress();


}catch(InvalidArgumentException $e){
   echo "erreur :". $e->getMessage() ;
}



?>