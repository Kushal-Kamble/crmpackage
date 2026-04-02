<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

require_once 'include/entryPoint.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

echo "<h2>BEAN CRUD OPERATION</h2>";

if ($action == 'create') {

    $lead = BeanFactory::newBean('Leads');
    $lead->first_name = "test";
    $lead->last_name  = "testManual";
    $lead->phone_mobile = "8877777777";
    $lead->email1 = "testbeanmanual@test.com";
    $lead->save();

    echo "CREATE SUCCESS - ID: " . $lead->id;

}
elseif ($action == 'read') {

    $id = $_GET['id'];
    $lead = BeanFactory::getBean('Leads', $id);

    echo "READ SUCCESS<br>";
    echo "Name: " . $lead->first_name . " " . $lead->last_name . "<br>";
    echo "Phone: " . $lead->phone_mobile;

}
elseif ($action == 'update') {

    $id = $_GET['id'];
    $lead = BeanFactory::getBean('Leads', $id);

    $lead->first_name = "Bean latest one two";
    $lead->last_name  = "Kushal vishal one two";
    $lead->phone_mobile = "1234567877";
   
    $lead->save();
        // Proper Email Update
    $lead->emailAddress->addAddress("beanupdated12@test.com", true);
    $lead->emailAddress->save($lead->id, 'Leads');
    
    echo "First name: " . $lead->first_name;
     echo "<br>"; 
    echo "Last Name: " . $lead->last_name;
     echo "<br>"; 
    echo "Phone: " . $lead->phone_mobile;
     echo "<br>"; 
    echo "Email: " . $lead->emailAddress;
     echo "<br>"; 
    echo "<br>"; 
    echo "UPDATE SUCCESS";

}
elseif ($action == 'delete') {

    $id = $_GET['id'];
    $lead = BeanFactory::getBean('Leads', $id);

    $lead->mark_deleted($id);

    echo "DELETE SUCCESS (Soft Deleted)";

}
else {
    echo "Please pass action=create/read/update/delete";
}