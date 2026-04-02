<?php

require_once('include/SugarPHPMailer.php');

class LeadHooks {

    // BEFORE SAVE
    function beforeSaveMethod($bean, $event, $arguments) {
        $bean->description = "Updated before saving";
    }

    // AFTER SAVE
    function afterSaveMethod($bean, $event, $arguments) {

        // Log always when saved
        $GLOBALS['log']->fatal("Lead Saved: ".$bean->name);

        // Check status changed to Converted
        if (!empty($bean->fetched_row['status']) 
            && $bean->fetched_row['status'] != 'Converted' 
            && $bean->status == 'Converted') {

            $mail = new SugarPHPMailer();
            $mail->setMailerForSystem();

            $mail->From = 'kushal.kamble1806@gmail.com'; // same as SMTP email
            $mail->FromName = "CRM System";

            $mail->Subject = "Lead Converted Notification";
            $mail->Body = "Lead ".$bean->name." has been converted successfully.";

            // 🔥 CHANGE THIS TO YOUR EMAIL
            $mail->addAddress('kushal.kamble1806@gmail.com');

            if(!$mail->send()) {
                $GLOBALS['log']->fatal("Email Failed: ".$mail->ErrorInfo);
            } else {
                $GLOBALS['log']->fatal("Email Sent Successfully for Lead: ".$bean->name);
            }
        }
    }

    // PROCESS RECORD (List View)
    function processRecordMethod($bean, $event, $arguments) {
        $bean->name = "⭐ ".$bean->name;
    }

    // AFTER RELATIONSHIP ADD
    function afterRelAdd($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Added to Lead");
    }

    // AFTER RELATIONSHIP DELETE
    function afterRelDelete($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Removed from Lead");
    }
}

?>