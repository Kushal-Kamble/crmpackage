<?php

class LeadHooks {

    // BEFORE SAVE
    function beforeSaveMethod($bean, $event, $arguments) {
        $bean->description = "Updated before saving";
    }

    // AFTER SAVE
    function afterSaveMethod($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Lead Saved: ".$bean->name);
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