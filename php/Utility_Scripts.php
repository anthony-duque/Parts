<?php

define ("IN_HOUSE_VENDORS",
		"'**IN-HOUSE',
		'ASTECH',
		'AIRTIGHT AUTO GLASS',
		'BIG BRAND',
		'Jim''s Tire Center',
		'PRO TECH DIAGNOSTICS'");


function Get_SQL_date($dateString){

	$mySqlDate = '';

	if ($dateString > ''){
		$dateObj = date_create($dateString);
		$mySqlDate = "'" . date_format($dateObj, "Y-m-d H:i:s") . "'";
	} else {
		$mySqlDate = 'NULL';
	}

	return $mySqlDate;
}	// Get_SQL_date()


/*
AT&T						10digitphonenumber@txt.att.net
Carolina West Wireless		10digit10digitnumber@cwwsms.com
Cellular One				10digitphonenumber@mobile.celloneusa.com
Illinois Valley Cellular	10digitphonenumber@ivctext.com
Inland Cellular Telephone	10digitphonenumber@inlandlink.com
Sprint						10digitphonenumber@messaging.sprintpcs.com
T-Mobile					10digitphonenumber@tmomail.net
US Cellular					10digitphonenumber@email.uscc.net
Sprint						10digitphonenumber@messaging.sprintpcs.com
T-Mobile					10digitphonenumber@tmomail.net
US Cellular					10digitphonenumber@email.uscc.net
Verizon						10digitphonenumber@vtext.com
Virgin Mobile				10digitphonenumber@vmobl.com

*/

function GetCellEmailAddress($userName){

	require('db_open.php');

	$tsql = "SELECT cellNumber, cellService WHERE userName = $userName";

	try {

		$s = mysqli_query($conn, $tsql);
		$r = mysqli_fetch_assoc($s);
		$empRec = new CarInfo($r);

	} catch(Exception $e) {

		echo "Getting employee $userName cell email address failed. " . $e->getMessage();

	} finally {

		if (strlen($empRec->cellNumber) > 0){

		}

		$conn = null;

	}   // try-catch{}
}


function Cleanup_Text($str){

	$cleanText = '';

	$cleanText	= preg_replace('/[\x00-\x1F\x80-\xFF]/', '',  $str);
	$cleanText	= str_replace("'", "''",  $cleanText);

	return $cleanText;

}	// Cleanup_Text()


function toProperCase($str){

	$newString = '';

	$newString = strtolower($str);
	$newString = ucwords($newString);

	return $newString;

}	// toProperCase()


function GetDisplayDate($dateStr){

	$displayDate = '';

	if ($dateStr > ''){
		$dateObj            = date_create($dateStr);
		$displayDate    = date_format($dateObj, "m/d/Y");
	}
	return $displayDate;
}


function Get_Upload_Time($shop_id){

	require('db_open.php');

	$last_upload_date = '';

	$sql = <<<strSQL
		SELECT last_data_upload
		FROM shops s
		WHERE id = $shop_id;
	strSQL;

	try{

		$s = mysqli_query($conn, $sql);
		$r = mysqli_fetch_assoc($s);
		$last_upload_date = $r["last_data_upload"];

	} catch (Exception $e){

		echo "Fetching 'Last Update' value failed." . $e->getMessage();
	}   // catch()

	finally {
		$conn->close();
		return $last_upload_date;
	}   // class{}
}	// Get_Upload_Time()


function Get_Quantity($data){

	$quantity = 0;

	if (strlen($data) > 0){
		$quantity = str_replace(",", "", $data);
	}

	return $quantity;
}	// Get_Quantity()


function Get_Email_Address_By_Repair_ID($recipient, $repairID){

	$sqlQuery = '';
	
	if (strlen($recipient) < 1){	// if $recipient is empty, return an empty string
		return '';
	}

	$arrRecipient = explode(" ", $recipient);

	if (count($arrRecipient) > 1){ // if $recipient is a display name, not a department code 

		$sqlQuery = <<<strSQL

				SELECT e.email
				FROM employees e INNER JOIN shops s
						ON e.company_id = s.company_id
					INNER JOIN repairs r
						ON r.shop_id = s.id
				WHERE r.id = $repairID 
					AND e.display_name = '$recipient'
					AND e.active = 1;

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
					WHERE r.id = $repairID
							AND e.active = 1;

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
					WHERE r.id = $repairID 
							AND e.dept_code = '$deptCode' 
							AND e.active = 1;

				strSQL;
				break;

			default:

				return '';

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
            $emailAddress = Get_Default_Email_Address($repairID, 0);
        }

    } catch (Exception $e){

        echo "Failed to fetch email address for " . $recipient . " = " . $e->getMessage();

    } finally {

        $conn->close();        // close the database connection
		return $emailAddress;

	}	// finally{}
}	// Get_Email_Address_By_Repair_ID()


function Get_Email_Address_By_Shop_ID($recipient, $shopID){

	$sqlQuery = '';
	
	if (strlen($recipient) < 1){	// if $recipient is empty, return an empty string
		return '';
	}

	$arrRecipient = explode(" ", $recipient);

	if (count($arrRecipient) > 1){ // if $recipient is a display name, not a department code 

		$sqlQuery = <<<strSQL

				SELECT e.email
				FROM employees e INNER JOIN shops s
					ON e.company_id = s.company_id
				WHERE s.id = $shopID 
					AND e.display_name = '$recipient'
					AND e.active = 1;

			strSQL;

	} else {		// if $recipient is a department code, not a display name

		$deptCode = strtoupper($recipient);

		$sqlQuery = <<<strSQL

			SELECT e.email
			FROM employees e INNER JOIN shops s
					ON e.company_id = s.company_id
			WHERE s.id = $shopID 
				AND e.dept_code = '$deptCode'
				AND e.active = 1;

		strSQL;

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
            $emailAddress = Get_Default_Email_Address(0, $shopID, $conn);
        }

    } catch (Exception $e){

        echo "Failed to fetch email address for " . $recipient . " = " . $e->getMessage();

    } finally {

        $conn->close();        // close the database connection
		return $emailAddress;

	}	// finally{}
}	// Get_Email_Address_By_Shop_ID()


function Get_Default_Email_Address($repairID = 0, $shopID = 0, $dbConn = null){

        // get either the shop or the company email address, whichever is available

    $defaultEmail = '';

	if (($dbConn == null) || ($repairID == 0 && $shopID == 0)){
		return '';
	}

	if ($repairID > 0){

		$sql = <<<strSQL

			SELECT 
				COALESCE(NULLIF(s.email, ''), c.email) AS email
			FROM shops s INNER JOIN companies c 
					ON s.company_id = c.id
				INNER JOIN repairs r
					ON r.shop_id = s.id
			WHERE r.id = $repairID;

		strSQL;

	} else if ($shopID > 0){

		$sql = <<<strSQL

			SELECT 
				COALESCE(NULLIF(s.email, ''), c.email) AS email
			FROM shops s INNER JOIN companies c 
					ON s.company_id = c.id
			WHERE s.id = $shopID;

		strSQL;

	} else {

		return $defaultEmail; 	// return an empty email address 
								// if neither repairID nor shopID is provided
	}

    try{

        $s = mysqli_query($dbConn, $sql);
        $r = mysqli_fetch_assoc($s);
        $defaultEmail = $r["email"];

    } catch (Exception $e){

        echo "Fetching default email address failed." . $e->getMessage();

	} finally {

	    return $defaultEmail;
	
	}   // try-catch{}

}   // Get_Default_Email_Address()

?>
