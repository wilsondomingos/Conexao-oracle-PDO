<?php

/* 
    Class pessoa com os atributos codigo nome e cidade
*/
  class Pessoa{

      private $nome;
      private $email;
      private $senha;
      private $id;

      /**
       * COnstructor
       */
  
       public function __construct($nome,$email,$senha){
            $this->nome=$nome;
            $this->email=$email;
            $this->senha=$senha;
       }
       
      /*
        Funcoes gets e sets
      */

      public function getSenha(){
          return $this->senha;
      }

      public function setSenha($senha){
          $this->senha=$senha;
      }

      public function getNome(){
          return $this->nome;
      }

      public function setNome($nome){
          $this->nome=$nome;
      }

      public function getEmail(){
          return $this->email;
      }
      public function setEmail($email){
        $this->email=$email;
      }

      public function getId(){
        return $this->id;
    }
    public function setId($id){
      $this->id=$id;
    }



      /**
       * Funcao loadById que processa todos dados do banco com os id equivalente
       */
      public function loadById($id){
        $sql=new sql();
        $resultados= $sql->select("SELECT * FROM usuarios WHERE USE_ID =:ID",array(
            ":ID"=>$id
        ));
        if (count($resultados)>0){
            $this->setData($resultados[0]);
        }
      }
      
      /**
       * Funcao magica toStrig Retorna um JSON dom todos gets do banco de dados
       */
      public function __toString(){
           return json_encode(array(
               "USE_SENHA"=>$this->getSenha(),
               "USE_NOME"=>$this->getNome(),
               "USE_EMAIL"=>$this->getEmail(),
               "USE_ID"=>$this->getId()
           ));
      }

      /**
       * 
       *Funcao que lista toda tabela do banco de dados
       */
      public static function getLista(){
          $sql=new sql();
          return $sql->select("SELECT * FROM usuarios ");
      }

      /**
       * Funcao que faz a busca de elemento no bano de dados
       */
      public static function seach($login){
          $sql=new sql();
          return $sql->select("SELECT * FROM usuarios WHERE USE_NAME LIKE :SEARCH ",array(
              ':SEARCH'=>"%".$login."%"
          ));
      }

      /**
       * Funcao que faz a busca de um usuario logado
       */
      public function login($use_name,$use_senha){
        $sql=new sql();
        $resultados= $sql->select("SELECT * FROM usuarios WHERE USE_NAME =:NOME AND USE_SENHA=:SENHA",array(
            ":NOME"=>$use_name,
            ":SENHA"=>$use_senha
        ));
        if (count($resultados)>0){
            $this->setData($resultados[0]);
           
        } else{
            echo("Login e/ou senha invalidos");
        }
      }
     
/**
 * Funcao que mostra ou lista os dados do banco
 */
      public function setData($data){
            $this->setSenha($data['USE_SENHA']); 
            $this->setNome($data['USE_NAME']); 
            $this->setEmail($data['USE_EMAIL']); 
            $this->setId($data['USE_ID']);
      }

      /**
       * Funcao que insere na tabela por meio de um procedura ou funcao
       */
      public function insert(){
          $Sql =new sql();
          $resultado=$Sql->select("CALL sp_usuarios_insert(:LOGIN,:EMAIL,:SENHA)",array(
            ':LOGIN'=>$this->getNome(),
            ':EMAIL'=>$this->getEmail(),
            ':SENHA'=>$this->getSenha()
          ));
          if(isset($resultado)){
        
          }
      }

      /**
       * Funcao para actualizar os dados no banco
       */
      public function update($nomes,$senhas){
          $this->setNome($nomes);
          $this->setSenha($senhas);

          $Sql=new sql();

          $Sql->QueryBruto("UPDATE usuarios SET USE_NAME = :NOME, USE_SENHA = :SENHA WHERE USE_ID = :ID",array(
              ':NOME'=>$this->getNome(),
              ':SENHA'=>$this->getSenha(),
              ':ID'=>$this->getId()
          ));
      }

      public function deletar(){
          $Sql=new sql();
          $Sql->QueryBruto("DELETE FROM usuarios WHERE USE_ID =:ID",array(
              ':ID'=>$this->getId()
          ));
          $this->setId(0);
          $this->setNome("");
          $this->setEmail("");
          $this->setSenha("");
      }


  }
?>


