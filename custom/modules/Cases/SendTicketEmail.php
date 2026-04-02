<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SendTicketEmail
{
    function sendAcknowledgement($bean, $event, $arguments)
    {
        $GLOBALS['log']->info("==== Ticket Email Logic Triggered ====");

        // 🔥 Only run when NEW record created
        if (!empty($bean->fetched_row['id'])) {
            $GLOBALS['log']->info("Ticket Update Detected. Email Not Sent.");
            return; 
        }

        $GLOBALS['log']->info("New Ticket Created. Preparing Email...");

        require_once('include/SugarPHPMailer.php');

        $mail = new SugarPHPMailer();
        $mail->setMailerForSystem();

        $mail->Subject = "Ticket Acknowledgement - " . $bean->case_number;

        $mail->Body = "
        Dear Customer,

        Your ticket has been received successfully.

        Ticket Number: " . $bean->case_number . "
        Subject: " . $bean->name . "

        Our team will contact you shortly.

        Regards,
        Support Team
        ";

        // ✅ Send email to related contact
        if (!empty($bean->contact_id)) {
            $GLOBALS['log']->info("Contact Found: " . $bean->contact_id);

            $contact = BeanFactory::getBean('Contacts', $bean->contact_id);

            if (!empty($contact->email1)) {
                $mail->addAddress($contact->email1);
                $GLOBALS['log']->info("Email Added: " . $contact->email1);
            } else {
                $GLOBALS['log']->fatal("Contact has no email address.");
                return;
            }
        } else {
            $GLOBALS['log']->fatal("No Contact Linked with Ticket.");
            return;
        }

        if ($mail->send()) {
            $GLOBALS['log']->info("Ticket acknowledgement email SENT successfully for Case: " . $bean->case_number);
        } else {
            $GLOBALS['log']->fatal("Ticket acknowledgement email FAILED for Case: " . $bean->case_number);
            $GLOBALS['log']->fatal("Mailer Error: " . $mail->ErrorInfo);
        }

        $GLOBALS['log']->info("==== Ticket Email Logic Finished ====");
    }
}