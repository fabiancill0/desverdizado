<?php

class Connections
{
  private $dbServ = "ProdServFtgo_2025_pruebas";
  private $dbTM = "frt_tiempos_muertos";
  private $username = "fcarrasco";
  private $pass = "jygtsygp";

  public function __construct() {}

  public function connectTo($conn)
  {
    $connection = odbc_connect($conn, $this->username, $this->pass);
    return $connection;
  }
  public function connectToTM()
  {
    $connection = mysqli_connect(null, null, null, $this->dbTM, null, null);
    return $connection;
  }
  public function connectToServ()
  {
    $connection = odbc_connect($this->dbServ, $this->username, $this->pass);
    return $connection;
  }
}
