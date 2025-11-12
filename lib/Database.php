<?php

class Database {
  private $host = DB_HOST;
  private $pass = DB_PASS;
  private $user = DB_USER;
  private $dbname = DB_NAME;

  private $dbHandler;
  private $error;
  private $stmt;

  public function __construct() {

    // set DSN 
    $dsn = 'mysql:host='.$this->host.';dbname='.$this->dbname;
    
    //  set options
    $options = [
      PDO::ATTR_PERSISTENT => true,
      PDO::ERRMODE_EXCEPTION => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ];

    // set instance 
    try {
      $this-> dbHandler = new PDO($dsn ,$this-> user, $this -> pass , $options);
    }catch (PDOException $e ) {

      $this-> error = $e -> getMessage();
      echo "connection failed: ".$this-> error;

    }
  }

  /////
  public function query($query) {

    $this-> stmt = $this-> dbHandler -> prepare($query);

  }
  public function bind($param , $value , $type = null ) {

    if (is_null($type)) {

      switch (true) {
        case is_int($value):
          $type = PDO::PARAM_INT;
          break;
        case is_bool($value):
          $type = PDO::PARAM_BOOL;
          break;
        case is_null($value):
          $type = PDO::PARAM_NULL;
          break;
        default:
          $type = PDO::PARAM_STR;
        
      }
    }

    $this-> stmt-> bindvalue($param,$value, $type);
  }

  public function execute() {
    return $this-> stmt -> execute();
  }

  public function resultSet($fetchMode = PDO::FETCH_OBJ) {

    $this -> execute();

    return $this -> stmt -> fetchAll($fetchMode);
  }

  public function single ($fetchMode = PDO::FETCH_OBJ) {

    $this -> execute();

    return $this -> stmt -> fetch($fetchMode);
  }
}