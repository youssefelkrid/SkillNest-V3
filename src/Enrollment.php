<?php  
class Enrollment {
 private  int  $id  ;
 private string $enrolled_at ;
 private int $progress ;
  
 function __construct(int $id , string $enrolled_at ,int $progress){
    $this->id = $id ;
    $this->enrolled_at = $enrolled_at;
    $this->setprogress($progress);
 }

 public function getid():int
 {
    return $this->id ;
 }
 public function getEnrollment():string
 {
    return $this->enrolled_at;
 }

 public function getprogress():int
 {
    return $this->progress;
 }
 public function setprogress(int $progress) : void
 {
    if($progress < 0 || $progress>100){
        throw new InvalidArgumentException( "Progression must be between 0 and 100.");
    }
    $this->progress = $progress ;

 }

 public function inscrire() :void
 {
    $this->enrolled_at = date("Y-m-d");
    $this->setprogress(0);
 }
 public function modifierprogress(int $progress):void
 {
    $this->setprogress($progress);
 }
  
 



}



?>