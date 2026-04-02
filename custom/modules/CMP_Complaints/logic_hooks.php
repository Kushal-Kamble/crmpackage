<?php

$hook_version = 1;
$hook_array = Array();

$hook_array['before_save'] = Array();
$hook_array['before_save'][] = Array(
    1,
    'Auto Increment Complaint Number',
    'custom/modules/CMP_Complaints/ComplaintHooks.php',
    'ComplaintHooks',
    'autoIncrementNumber'
);

?>