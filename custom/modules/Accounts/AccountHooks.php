<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class AccountHooks {
    function updateContactCount($bean, $event, $arguments) {
        // Hum check karenge ki kya ye relationship Contacts ke saath hai
        if ($arguments['related_module'] == 'Contacts') {
            global $db;
            $accountId = $bean->id;

            // Accurate Query: Jo sirf ACTIVE (deleted=0) relationships ko gine
            $query = "SELECT COUNT(*) as total 
                      FROM accounts_contacts 
                      WHERE account_id = '{$accountId}' 
                      AND deleted = 0";

            $result = $db->query($query);
            $row = $db->fetchByAssoc($result);
            $total = $row['total'];

            // Parent (Account) ki custom field update karo
            $updateQuery = "UPDATE accounts_cstm 
                            SET total_contacts_c = '{$total}' 
                            WHERE id_c = '{$accountId}'";
            $db->query($updateQuery);

            $GLOBALS['log']->fatal("TASK 6 SUCCESS: Account ID {$accountId} updated with Total Contacts: {$total}");
        }
    }
}

?>