<?php
$hook_version = 1;
$hook_array = Array();

// Jab contact add ho ya remove ho, dono time ye chalega
$hook_array['after_relationship_add'][] = Array(1, 'Update Count', 'custom/modules/Accounts/AccountHooks.php','AccountHooks', 'updateContactCount');
$hook_array['after_relationship_delete'][] = Array(1, 'Update Count', 'custom/modules/Accounts/AccountHooks.php','AccountHooks', 'updateContactCount');

$hook_array['after_relationship_add'][] = Array(
    1,
    'After Relationship Add',
    'custom/modules/Accounts/AccountHooks.php',
    'AccountHooks',
    'afterRelAdd'
);

$hook_array['after_relationship_delete'][] = Array(
    1,
    'After Relationship Delete',
    'custom/modules/Accounts/AccountHooks.php',
    'AccountHooks',
    'afterRelDelete'
);




?>