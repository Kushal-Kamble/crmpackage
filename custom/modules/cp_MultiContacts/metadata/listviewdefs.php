<?php
$module_name = 'cp_MultiContacts';
$listViewDefs [$module_name] = 
array (
  'NAME' => 
  array (
    'width' => '32%',
    'label' => 'LBL_NAME',
    'default' => true,
    'link' => true,
  ),
  'ASSIGNED_USER_NAME' => 
  array (
    'width' => '9%',
    'label' => 'LBL_ASSIGNED_TO_NAME',
    'module' => 'Employees',
    'id' => 'ASSIGNED_USER_ID',
    'default' => true,
  ),
  'CONTACT_NUMBERS_LIST_C' => 
  array (
    'type' => 'varchar',
    'default' => false,
    'label' => 'LBL_CONTACT_NUMBERS_LIST',
    'width' => '10%',
  ),
);
;
?>
