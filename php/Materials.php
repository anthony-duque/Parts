<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){

       case 'POST':;
          $json = file_get_contents('php://input');
          $data = json_decode($json);
//          echo $json;
          ProcessPOST($data);
          break;

       case "PUT":    // Could read from input and query string
          echo 'PUT';
          ProcessPUT();
          break;

       case "GET":
          $materialsList = ProcessGET();
          echo json_encode($materialsList, JSON_INVALID_UTF8_SUBSTITUTE);
          break;

       case "DELETE":
          $qString = $_GET["id"];
          echo "DELETE = " . $qString;
          break;

       default:
          break;
    }


    class Material {

        public $part_number;
        public $brand;
        public $description;
        public $unit;
        public $type;
        public $reorder_qty;
        public $ordered_qty;    // not pulled from DB. Value is set in UI.
        public $received = false;

        function __construct($rec){
            $this->part_number  = $rec["part_number"];
            $this->brand        = $rec["brand"];
            $this->description  = $rec["description"];
            $this->unit         = $rec["unit"];
            $this->type         = $rec["type"];
            $this->reorder_qty  = $rec["reorder_quantity"];
            $this->ordered_qty  = 0;
        }
    }   // material{}


    function ProcessGET(){

        require('db_open.php');

        $sql = <<<strSQL
                    SELECT part_number, brand, description, unit, type, reorder_quantity
                    FROM materials
                    ORDER BY type, description
                strSQL;

        $matList = [];

        try {

            $eachMat = null;
            $s = mysqli_query($conn, $sql);

            while($r = mysqli_fetch_assoc($s)){
                $eachMat = new Material($r);
                //echo $eachMat;
                array_push($matList, $eachMat);
            }

        } catch(Exception $e) {

            echo "Fetching Materials List failed." . $e->getMessage();

        } finally {

            $conn = null;
            return $matList;
        }   // try-catch{}

    }   // ProcessGET()

    function ProcessPOST($newMaterial){

        require('db_open.php');

        $tsql = <<<strSQL
                INSERT INTO materials
                    (part_number,
                    brand,
                    description,
                    unit,
                    type,
                    reorder_quantity)
                VALUES
                    ('$newMaterial->part_number',
                    '$newMaterial->brand',
                    '$newMaterial->description',
                    '$newMaterial->unit',
                    '$newMaterial->type',
                    $newMaterial->reorder_qty);
            strSQL;

            if ($conn->query($tsql) === TRUE) {
               echo '(' . $newMaterial->part_number . ') ' .
                    $newMaterial->description . " uploaded<br/>";
            } else {
              echo "Error: " . $tsql . "<br>" . $conn->error;
            }

    }   // ProcessPOST()

//phpinfo();
?>
