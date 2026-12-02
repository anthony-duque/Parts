<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require('./admin/Upload_Employees.php');

    const EXTRACTS_FOLDER   = "../extract_files/";
    const EXTRACT_FILENAME  = "Employees_CompanyID.csv";  // Daily Out destination file name

    $method     = $_SERVER['REQUEST_METHOD'];
    $companyID  = $_GET["companyID"];

    switch($method){

        case 'POST':

            $csvFilePath = EXTRACTS_FOLDER . str_replace("CompanyID", $companyID, EXTRACT_FILENAME);

            Process_POST($companyID, $csvFilePath);
            break;

        case "PUT":    // Could read from input and query string
    //        echo 'PUT';
            break;

        case "GET":  // get cars on the Paint List
//            echo 'GET';
            $roles = $_GET["roles"];
            $list = Process_GET($roles);
            echo json_encode($list);
            break;

        case "DELETE":
            break;

        default:
            break;

    } // switch()


    class employee{

        public $firstName;
        public $locID;

        function __construct($rec){
            $this->firstName = $rec["first_name"];
            $this->locID = $rec["company_id"];
        }
    }   // employee


    function Process_POST($company_id, $extractFile)
    {
        
        $upload_OK = move_uploaded_file($_FILES["EmployeesFile"]["tmp_name"], $extractFile);

        if ($upload_OK){

            try{

                Process_Employees_Extract($extractFile, $company_id);

            } catch(Exception $e) {

                echo "Employee upload failed. (" . $e->getMessage() .").";

            }   // try-catch{}

        }   // if ($upload_OK)

    }   // Process_POST()


    function Process_GET($roleCodes){

        $deptCodes = implode("','", $roleCodes);
        $deptCodes = "'" . $deptCodes . "'";
        $tsql = <<<strSQL
                    SELECT first_name, loc_id
                    FROM employees
                    WHERE dept_code IN ($deptCodes);
                strSQL;
    //    echo $tsql;

        require('db_open.php');

        try{

            $s = mysqli_query($conn, $tsql);
            $empList = [];

            while($r = mysqli_fetch_assoc($s)){
                array_push($empList, new employee($r));
            }   // while()

        } catch(Exception $e){

            echo "Fetching employee list failed." . $e->getMessage();

        } finally {

            $conn = null;
            return $empList;

        }   // try-catch{}

    }   // Process_GET()

?>
