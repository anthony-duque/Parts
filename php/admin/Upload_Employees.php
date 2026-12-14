<?php 

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    function Get_Value($column_name, $csv_row, $title_row)
    {
        $value = '';

        $index = array_search($column_name, $title_row);
        
        if ($index > -1){
            $value = $csv_row[$index];            
        }

        return $value;

    }   // Get_Value()


    function Form_Value_String($csvRow, $headingRow, $companyID)
    {
        $index = 0;

        $display_name   = Get_Value('DISPLAY NAME', $csvRow, $headingRow);

        $email          = Get_Value('EMAIL', $csvRow, $headingRow);

        $active         = Get_Value('ACTIVE', $csvRow, $headingRow);

        if (strtoupper($active) == 'ACTIVE'){

            $active = 1;

        } else {

            $active = 0;

        }   // if ($active)

        $value_str = " ($companyID, '$display_name', '$email', $active),";

        return $value_str;

    }   // Form_Value_String()


    class EmployeesFileNotRead extends Exception {}

    function Process_Employees_Extract($extract_file, $company_id)
    {
        if (($handle = fopen($extract_file, "r")) === FALSE) {

            echo "Error in opening " . $extract_file;
            throw new EmployeesFileNotRead("Reading $extract_file failed.");

        }   // if (($handle...))

        $insert_sql = <<<strSQL
            INSERT INTO employees
                (company_id, display_name, email, active)
            VALUES
        strSQL;

        $row    = 0;  // record counter
        $values_str = '';
        $column_names = [];

        while (($data = fgetcsv($handle, 500, ",")) !== FALSE){

            if ($row == 0){     // first row is the column names

                $column_names = array_map('strtoupper', $data);   // convert all the elements to uppercase

            } else {

                $values_str .= Form_Value_String($data, $column_names, $company_id);
           
            }   // if ($row == 0)

            ++$row;

        }   // while (($data...)

        $values_str = rtrim($values_str, ",");   // remove trailing comma
        $insert_sql .= $values_str;

        require('./db_open.php');

        if ($conn->query($insert_sql) === TRUE) {
            echo "<br/><br/>$row employee records for $company_id created.<br/>";
        } else {
            echo "Error: " . $insert_sql . "<br> - " . $conn->error;
        }

    }   // Process_Employees_Extract()

?>