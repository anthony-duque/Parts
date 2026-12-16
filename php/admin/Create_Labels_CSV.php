<?php

function Create_Labels_File($companyID){

    define ("LABELS_CSV_FILE", "../../extract_files/Labels_" . $companyID . ".csv");

    //require('Utility_Scripts.php');

    if (($csvFile = fopen(LABELS_CSV_FILE, "w")) === FALSE) {
    	echo "Error in opening " . LABELS_CSV_FILE;
    	exit;
    }

    $tsql = <<<strSQL
                SELECT
                    r.ro_num m, s.name,
                    SUBSTRING_INDEX(r.estimator, ' ', 1) AS estimator,
                    SUBSTRING_INDEX(r.owner, ',', 1) AS owner,
                    r.vehicle, LCASE(r.vehicle_color) AS vehicle_color,
                    SUBSTRING_INDEX(technician, ' ', 1) AS technician,
                    DATE_FORMAT(vehicle_in, "%M %d %Y") AS vehicle_in
                FROM repairs r INNER JOIN shops s
                		ON r.shop_id = s.id
                WHERE s.company_id = $companyID;
            strSQL;

    require('../db_open.php');

    $s = mysqli_query($conn, $tsql);

    while($rec = mysqli_fetch_assoc($s)){

        if ($rec["vehicle"] > ''){

            $vehicle        = explode(" ", $rec["vehicle"]);
            
            if (count($vehicle) > 2)
            {
                $rec["vehicle"] = $vehicle[1] . " " . $vehicle[2];
            } else
            {
                $rec["vehicle"] = $vehicle[0] . " " . $vehicle[1];
            }

            $rec["vehicle"] = toProperCase($rec["vehicle"]);
        }

        $rec["technician"]  = toProperCase($rec["technician"]);
        $rec["estimator"]     = toProperCase($rec["estimator"]);
        $rec["owner"]  = toProperCase($rec["owner"]);

        fputcsv($csvFile, $rec);
    //    array_push($this->cars, new Car($conn, $r));
    }   // while()

    fclose($csvFile);
    $conn->close();

}   // Create_Labels_CSV()

?>
