<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SendTicketEmail
{
    function sendAcknowledgement($bean, $event, $arguments)
    {
        if ($arguments['isUpdate']) {
            return; // Only for new ticket
        }

        require_once('include/SugarPHPMailer.php');

        $mail = new SugarPHPMailer();
        $mail->setMailerForSystem();

        $mail->From = $GLOBALS['sugar_config']['smtp_from_addr'];
        $mail->FromName = "Support Team Kushal";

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

        $mail->addAddress($bean->email1);

        if (!$mail->send()) {
            $GLOBALS['log']->fatal("Email sending failed");
        }
    }
}