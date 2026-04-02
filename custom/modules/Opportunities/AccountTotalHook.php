<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class AccountTotalHook
{
    function updateAccountTotal($bean, $event, $arguments)
    {
        if (empty($bean->account_id)) {
            return;
        }

        $accountId = $bean->account_id;

        // Account bean load karo
        $accountBean = BeanFactory::getBean('Accounts', $accountId);

        if (empty($accountBean->id)) {
            return;
        }

        // Relationship load karo
        if ($accountBean->load_relationship('opportunities')) {

            $relatedOpps = $accountBean->opportunities->getBeans();

            $total = 0;

            foreach ($relatedOpps as $opp) {
                if (!$opp->deleted) {
                    $total += (float)$opp->amount;
                }
            }

            // Field update
            $accountBean->total_opp_amount_c = $total;

            // Infinite loop avoid karne ke liye
            $accountBean->update_date_modified = false;

            $accountBean->save();

            // ✅ Correct log
            $GLOBALS['log']->fatal("TASK 10 SUCCESS: Account ID {$accountId} Updated with Total Amount: {$total}");
        }
    }
}
