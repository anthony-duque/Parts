<?php

require 'Utility_Scripts.php';

class Part{

    public $number;
    public $description;
    public $type;
    public $part_status;
    public $quantity;
    public $line_num;
    public $order_date;
    public $eta_date;

    function __construct($rec){

        $this->number       = $rec["number"];
        $this->description  = $rec["description"];
        $this->type         = $rec["type"];
        $this->part_status  = $rec["status"];
        $this->quantity     = $rec["ro_qty"];
        $this->line_num     = $rec["line"];
        $this->order_date   = GetDisplayDate($rec["order_date"]);
        $this->eta_date     = GetDisplayDate($rec["expected_delivery"]);
    }   // construct()

}   // Part{}


class Car{

    public $repair_id;
    public $roNum;
    public $vehicle;
    public $vehicle_in;
    public $current_phase;
    public $owner;
    public $estimator;
    public $locID;
    public $parts = [];
    public $vin;

    function __construct($rec){

        $this->repair_id    = $rec["repair_id"];
        $this->roNum        = $rec["ro_num"];
        $this->vehicle      = $rec["vehicle"];
        $this->vehicle_in   = $rec["vehicle_in"];
        $this->current_phase = $rec["current_phase"];
        $this->owner        = $rec["owner"];
        $this->estimator    = $rec["estimator"];
        $this->locID        = $rec["shop_id"];
        $this->vin          = $rec["vin"];
    }   // __construct()

}   // Car{}


class Vendor{

    public $name;
    public $cars = [];
    public $locID;
    public $locName;
    public $phoneNum = '';
    public $email = '';

    function __construct($rec){
        $this->name     = $rec["vendor_name"];
        $this->locID    = $rec["shop_id"];
        $this->locName  = $rec["name"];
//        $this->phoneNum = $rec["phone_number"];
//        $this->email    = $rec["email"];
    }   // __construct()

}   // Vendor{}


/////////////////////////////////////////////////////

require('db_open.php');

    $companyID = $_GET["companyID"];

    $sql = <<<strSQL

        SELECT p.repair_id, p.vendor_name, r.shop_id, s.name, r.estimator,
                r.ro_num, r.vehicle, r.owner, r.vehicle_in, r.current_phase,
                p.number, p.description, p.type,
                p.ro_qty, p.ordered_qty, p.order_date, p.status,
                r.vin, p.expected_delivery, p.line

        FROM repairs r INNER JOIN parts p
                    ON r.id = p.repair_id
            INNER JOIN shops s
                    ON r.shop_id = s.id

            WHERE
                s.company_id = $companyID AND
                TRIM(r.estimator) > '' AND
                p.line > 0 AND 
                LENGTH(p.number) > 0 AND
                TRIM(p.vendor_name) NOT LIKE '*%IN%HOUSE%' AND
                p.type NOT IN ('Sublet', 'FIX ME', 'Stock', 'Glass', 'Re-Manufactured') AND
                p.status IN ('NOT_ORDERED', 'ORDERED')
                
            ORDER BY p.vendor_name, r.shop_id, r.estimator, r.ro_num;

        strSQL;

    try {

        $locID      = 0;
        $vendorList = [];
        $carList    = [];
        $vendor     = null;
        $vendorName = "VENDOR";
        $repairID   = 0;
        $partNumber = "";
        $car        = null;
        $part       = null;

        $s = mysqli_query($conn, $sql);

        while($r = mysqli_fetch_assoc($s)){

                // for the same vendor last read
            if (($vendorName == $r["vendor_name"]) && ($locID == $r["shop_id"])){

                if ($repairID != $r["repair_id"]){

                    array_push($vendor->cars, $car);    // push the car from previous RO

                    $repairID   = $r["repair_id"];  // the new RO
                    $car        = new Car($r);  // a new entry in the cars

                }// if ($roNum...)

            } else {    // for a new vendor

                switch($vendorName){

                    case "VENDOR":      // this code is needed or else
                        break;          // there will be a null vendor at the top of the list

                    default:
                        array_push($vendor->cars, $car);    // push the car from previous RO
                        array_push($vendorList, $vendor);   // push the last vendor
                        break;
                }

                $vendorName = $r["vendor_name"];
                $locID      = $r["shop_id"];

                $vendor     = new Vendor($r);   // create a new vendor
                                                // when it's different from the last one
                $repairID   = $r["repair_id"];
                $car        = new Car($r);      // create a new car

            }   // if (($vendorName...))-else

            $part       = new Part($r); // a new part
            array_push($car->parts, $part);

        }   //while{}

    } catch(Exception $e){
        echo "Fetching Vendor List of parts failed.";
    } finally {

        $conn = null;
        echo json_encode($vendorList);
        return $vendorList;

    }   // try-catch

?>
