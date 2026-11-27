<?php

$host="localhost";
$user="root";
$pass="";
$dbname="praphp";

$database=mysqli_contact($host,$user,$pass,$dbname);


try(!$database){
    echo "database not connted";
     die; 
}
catch(err){

echo "database connected";

};

