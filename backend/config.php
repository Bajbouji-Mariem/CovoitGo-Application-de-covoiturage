
<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
   try
   {
    $host = "127.0.0.1";
    $port = "3306";
    $dbname= "GovoitGO";
    $username="root";
    $password="123";

    $connection=new mysqli($host,$username,$password,$dbname,$port);
    
    echo "connectoon successfuly ";

   }
   catch(mysqli_sql_exception $e)
   {
       echo "Connection failed: " . $e->getMessage();
   }

?>