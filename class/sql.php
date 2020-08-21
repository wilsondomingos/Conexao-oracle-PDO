<?php

class sql extends PDO{

    private $ora_user ="system";
    private $ora_senha="wilson88";
    private $conect;
     
    private $db="(DESCRIPTION=
    (ADDRESS_LIST=
    (ADDRESS=(PROTOCOL=TCP)(HOST=localhost)(PORT=1521))
    )
    (CONNECT_DATA=
    (SERVICE_NAME=xe)
    (INSTA_NAME=Teste))
    )";

    public function __construct(){
   try{
     $this->conect= new PDO("oci:dbname=".$this->db,$this->ora_user,$this->ora_senha);
    
   }catch(PDOException $e){
     echo $e->getMessage();
   }
 }

 private function setParams($statemet,$parametrs=array()){
    foreach ($parametrs as $key => $value) {
        $this->setParam($statemet,$key,$value);
    }
 }

 private function setParam($statemet,$key,$value){
    $statemet->bindParam($key,$value);
 }

 public function QueryBruto($todasLinhas,$params=array()){
   $stmt=$this->conect->prepare($todasLinhas);
   $this->setParams($stmt,$params);
   $stmt->execute();
  return $stmt;
 }

 public function select($todasLinhas,$params=array()){
  $stmt=$this->QueryBruto($todasLinhas,$params);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }

}
?>