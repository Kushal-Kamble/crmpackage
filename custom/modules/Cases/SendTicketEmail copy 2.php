<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SendTicketEmail
{
    function sendAcknowledgement($bean, $event, $arguments)
    {
        // Only for NEW record
        if (!empty($bean->fetched_row['id'])) {
            return;
        }

        require_once('include/SugarPHPMailer.php');

        $recipientEmail = '';

        // Get Contact Email
        if (!empty($bean->contact_id)) {
            $contact = BeanFactory::getBean('Contacts', $bean->contact_id);
            if (!empty($contact->email1)) {
                $recipientEmail = $contact->email1;
            }
        }

        // 🚨 If no email found, stop here
        if (empty($recipientEmail)) {
            $GLOBALS['log']->fatal("No recipient email found for ticket: " . $bean->id);
            return;
        }

        $mail = new SugarPHPMailer();
        $mail->setMailerForSystem();

        $mail->Subject = "Ticket Acknowledgement - " . $bean->case_number;

        $mail->Body = "
        Dear Customer,

        Your ticket has been received successfully.

        Ticket Number: " . $bean->case_number . "
        Subject: " . $bean->name . "

        Regards,
        Support Team
        ";

        $mail->addAddress($recipientEmail);

        if (!$mail->send()) {
            $GLOBALS['log']->fatal("Ticket acknowledgement email failed");
        }
    }
}