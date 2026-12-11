<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require 'Utility_Scripts.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method){

   case 'POST':;
      $json = file_get_contents('php://input');
      $data = json_decode($json);
      ProcessPOST($data);
      break;

    default:
        ProcessGET();
        break;
}   // switch

////////////////////////////////////


function ProcessPOST($email){

    $cc = '';

    $to = Get_Email_Address($email->to, $email->repair_id);
    $cc = Get_Email_Address($email->cc, $email->repair_id);;

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
    $headers .= "From: Automated Email<donotreply@cityautobody.net>\r\n";

    if ($cc > ''){
        $headers .= "Cc: " . $cc . "\r\n";
    }

    echo "\r\n to: " . $to;
    echo "\r\n cc: " . $cc;
    echo "\r\n headers: " . $headers;

    if ($to > ''){
        mail($to, $email->subject, $email->body, $headers);
        echo "Notification successful!";
    } else {
        echo "Notification to " . $email->to . "  RO: " . $email->ro_num . " failed.";
    }   // if ($to...)

}   // ProcessPOST()


function Get_Email_Address($recipient, $repairID){

	$sqlQuery = '';
	
	if (strlen($recipient) < 1){	// if $recipient is empty, return an empty string
		return '';
	}

	if (str_contains($recipient, " ")){ // if $recipient is a display name, not a department code 

		$sqlQuery = <<<strSQL

				SELECT email
				FROM employees e INNER JOIN shops s
					ON e.company_id = s.company_id
				INNER JOIN repairs r
					ON r.shop_id = s.id
				WHERE r.id = $repairID AND e.display_name = '$recipient';

			strSQL;

	} else {		// if $recipient is a department code, not a display name

		$deptCode = strtoupper($recipient);

		switch($deptCode){

			case 'ESTIMATOR':
			case 'TECHNICIAN':

				$role = strtolower($deptCode);

				$sqlQuery = <<<strSQL

					SELECT e.email
					FROM repairs r INNER JOIN employees e
							ON e.display_name = r.$role
						INNER JOIN shops s 
							ON r.shop_id = s.id 
							AND e.company_id = s.company_id
					WHERE r.id = $repairID;

				strSQL;

				break;

			case 'ADMIN':
			case 'PARTS':
			case 'DETAIL':

				$sqlQuery = <<<strSQL

					SELECT e.email 
					FROM employees e INNER JOIN shops s
							ON e.company_id = s.company_id
						INNER JOIN repairs r
							ON r.shop_id = s.id
					WHERE r.id = $repairID AND e.dept_code = '$deptCode';

				strSQL;
				break;

			default:

				$sqlQuery = "<<<strSQL";

				break;
		}	// switch()

	}	// if (str_contains($recipient, " "))

	$emailAddress = "";

	require('db_open.php');

	try{

        $s = $conn->query($sqlQuery);

		while($r = mysqli_fetch_assoc($s)){
			$emailAddress .= $r["email"] . ',';
		}	// while()

		$emailAddress = rtrim($emailAddress, ',');
		echo "\r\n email address: " . $emailAddress;

        if (strlen($emailAddress) == 0){
            $emailAddress = Get_Default_Email_Address($repairID, $conn);
        }

    } catch (Exception $e){

        echo "Failed to fetch email address for " . $recipient . " = " . $e->getMessage();

    } finally {

        $conn->close();        // close the database connection
		return $emailAddress;

	}	// finally{}
}	// Get_Email_Address()


function Get_Default_Email_Address($repair_ID, $dbConn){

        // get either the shop or the company email address, whichever is available

    $defaultEmail = '';

    $sql = <<<strSQL

        SELECT 
            COALESCE(NULLIF(s.email, ''), c.email) AS email
        FROM shops s INNER JOIN companies c 
                ON s.company_id = c.id
            INNER JOIN repairs r
                ON r.shop_id = s.id
        WHERE r.id = $repair_ID;

    strSQL;

    try{

        $s = mysqli_query($dbConn, $sql);
        $r = mysqli_fetch_assoc($s);
        $defaultEmail = $r["email"];

    } catch (Exception $e){

        echo "Fetching default email address failed." . $e->getMessage();
    }   // catch()

    return $defaultEmail;
    
}   // Get_Default_Email_Address()
{
    
}
?>
