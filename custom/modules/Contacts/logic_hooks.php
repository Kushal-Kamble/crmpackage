<?php
$hook_array['after_save'][] = Array(
    1,
    'Update Account Contact Count',
    'custom/modules/Contacts/ContactHooks.php',
    'ContactHooks',
    'updateAccountContactCount'
);

$hook_array['after_delete'][] = Array(
    2,
    'Update Account Contact Count After Delete',
    'custom/modules/Contacts/ContactHooks.php',
    'ContactHooks',
    'updateAccountContactCount'
);





?>