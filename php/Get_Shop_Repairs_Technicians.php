<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$method = $_SERVER['REQUEST_METHOD'];

switch($method){

    case 'POST':
        break;

    case "PUT":    // Could read from input and query string
        break;

    case "GET":  // get cars on the Paint List

        $roles      = $_GET["roles"];            // array of roles
        $companyID  = $_GET["companyID"];

        $techList   = Process_GET($roles, $companyID);
        
        echo json_encode($techList);
        break;

    case "DELETE":
        break;

    default:
        break;

} // switch()


class Tech {

    public $tech;
    public $shop_id;

    function __construct($rec){

        $this->tech     = $rec["tech"];
        $this->shop_id  = $rec["shop_id"];

    }   // __construct()

}   // class Tech{}


function Process_GET($arrayRoles, $company_id)
{

        // Convert each element of the array to uppercase
    $arrayRoles = array_map('strtoupper', $arrayRoles);

    $selectStmts = [];
    $stmt = '';
    $tech_list = [];

    switch(true){

        case in_array('BODY', $arrayRoles):
        case in_array('TECHNICIAN', $arrayRoles):

            $stmt = <<<strSQL
                        SELECT r.technician AS tech, r.shop_id 
                        FROM repairs r INNER JOIN shops s
                            ON r.shop_id = s.id
                        WHERE r.technician > ''
                            AND s.company_id = $company_id
                    strSQL;

            array_push($selectStmts, $stmt);

        case in_array('PAINT', $arrayRoles):
        case in_array('PAINTER', $arrayRoles):

            $stmt = <<<strSQL
                      SELECT 'PAINTER' AS tech, r.shop_id
                      FROM repairs r INNER JOIN shops s
                          ON r.shop_id = s.id
                      WHERE s.company_id = $company_id
                strSQL;

            array_push($selectStmts, $stmt);

        case in_array('MECHANIC', $arrayRoles):
        case in_array('MECHANICAL', $arrayRoles):

            $stmt = <<<strSQL
                      SELECT 'MECHANIC' AS tech, r.shop_id
                      FROM repairs r INNER JOIN shops s
                          ON r.shop_id = s.id
                      WHERE s.company_id = $company_id
                strSQL;

            array_push($selectStmts, $stmt);

        case in_array('DETAIL', $arrayRoles):
        case in_array('DETAILER', $arrayRoles):

            $stmt = <<<strSQL
                      SELECT 'DETAIL' AS tech, r.shop_id
                      FROM repairs r INNER JOIN shops s
                          ON r.shop_id = s.id
                      WHERE s.company_id = $company_id
                strSQL;

            array_push($selectStmts, $stmt);

        default:
            break;

    }   // switch()

    $sql = implode(" UNION ", $selectStmts);

    require('db_open.php');

    try{

        $s = mysqli_query($conn, $sql);
 
        while($r = mysqli_fetch_assoc($s)){
            array_push($tech_list, new Tech($r));
        }   // while()

    } catch(Exception $e){

        echo "Fetching Tech List failed." . $e->getMessage();

    } finally {

        $conn->close();
        return $tech_list;

    }   // try-catch{}

}   // Process_GET()


?>