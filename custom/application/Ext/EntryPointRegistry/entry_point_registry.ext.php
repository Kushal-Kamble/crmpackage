<?php 
 //WARNING: The contents of this file are auto-generated


$entry_point_registry['bean_crud'] = array(
    'file' => 'custom/CRUD_Bean.php',
    'auth' => false,
);

$entry_point_registry['CheckTime'] = array(
    'file' => 'custom/MyTimeEntryPoint.php',
    'auth' => false, // Maine false kiya hai taaki tu bina login kiye check kar sake
);

$entry_point_registry['sudo_login'] = array(
    'file' => 'custom/sudo_login_logic.php',
    'auth' => true // Sirf logged-in users (Admin) ke liye
);
?>