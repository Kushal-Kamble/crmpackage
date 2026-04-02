<?php

class ContactHooks {

    function updateAccountContactCount($bean, $event, $arguments)
    {
        $accountId = '';

        if (!empty($bean->account_id)) {
            $accountId = $bean->account_id;
        } 
        elseif (!empty($bean->fetched_row['account_id'])) {
            $accountId = $bean->fetched_row['account_id'];
        }

        if (!empty($accountId)) {

            global $db;

            // Correct count using relationship table
            $query = "
                SELECT COUNT(ac.contact_id) AS total
                FROM accounts_contacts ac
                INNER JOIN contacts c ON c.id = ac.contact_id
                WHERE ac.account_id = '{$accountId}'
                AND ac.deleted = 0
                AND c.deleted = 0
            ";

            $result = $db->query($query);
            $row = $db->fetchByAssoc($result);

            $totalContacts = $row['total'];

            // Update custom field properly
            $updateQuery = "
                UPDATE accounts_cstm
                SET total_contacts_c = {$totalContacts}
                WHERE id_c = '{$accountId}'
            ";

            $db->query($updateQuery);

            $GLOBALS['log']->fatal("Account Updated - Total Contacts: ".$totalContacts);
        }
    }
}

?>