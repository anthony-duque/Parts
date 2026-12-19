<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'Utility_Scripts.php';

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

/*
	const email = {
        shop_id     :   car.shop_id,
		repair_id   :   car.repair_id,
		to          :   emailTo,
		cc          :   emailCC,
		subject     :   emailSubj,
		body        :   emailBody
	};
*/

function ProcessPOST($email){

    $cc = '';

	if ($email->repair_id > 0){

		$to = Get_Email_Address_By_Repair_ID($email->to, $email->repair_id);
		
		if ($email->cc > ''){
			$cc = Get_Email_Address_By_Repair_ID($email->cc, $email->repair_id);
		}
	} else if ($email->shop_id > 0){

		$to = Get_Email_Address_By_Shop_ID($email->to, $email->shop_id);
		
		if ($email->cc > ''){
			$cc = Get_Email_Address_By_Shop_ID($email->cc, $email->shop_id);;
		}
	}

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

?>
