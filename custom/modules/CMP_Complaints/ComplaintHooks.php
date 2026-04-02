<?php

class ComplaintHooks {

    function autoIncrementNumber($bean, $event, $arguments)
    {
        if (empty($bean->fetched_row['id'])) {

            global $db;

            $query = "SELECT complaint_number_c 
                      FROM cmp_complaints_cstm 
                      ORDER BY complaint_number_c DESC 
                      LIMIT 1";

            $result = $db->query($query);
            $row = $db->fetchByAssoc($result);

            if (!empty($row['complaint_number_c'])) {

                $lastNumber = str_replace("CMP-", "", $row['complaint_number_c']);
                $nextNumber = (int)$lastNumber + 1;

            } else {

                $nextNumber = 1;
            }

            $formattedNumber = 'CMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $bean->complaint_number_c = $formattedNumber;

            $GLOBALS['log']->fatal("Auto Complaint Number Generated: ".$formattedNumber);
        }
    }
}


?>