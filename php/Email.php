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

?>
