<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$method = $_SERVER['REQUEST_METHOD'];

switch($method){

   case 'POST':;
      $json = file_get_contents('php://input');
      $data = json_decode($json);
      ProcessPOST($data);
      break;

   case "PUT":    // Could read from input and query string
      $putData = fopen("php://input", "r");
      $rawJson = "";

      while($data = fread($putData, 1024)){
          $rawJson .= $data;
      }
      fclose($putData);

      $jsonData = json_decode($rawJson);

      ProcessPUT($jsonData);
      break;

   case "GET":  // get cars on the Paint List
      Process_GET();
      break;

   default:
      break;

} // switch()


function ProcessPUT($carObj)
{

    require('db_open.php');

    $tsql = <<<strSQL
            UPDATE repairs
            SET stage_sequence = $carObj->stage_sequence
            WHERE id = $carObj->repair_id;
        strSQL;

    try{

        $result = $conn->query($tsql);
        echo "Car " . $carObj->ro_num . " stage updated.";

    } catch (Exception $e){

        echo "Failed to update stage status for RO " . $carObj->ro_Num . $e->getMessage();

    } finally {

        $conn = null;        // close the database connection
    }

}   // ProcessPUT()

?>
