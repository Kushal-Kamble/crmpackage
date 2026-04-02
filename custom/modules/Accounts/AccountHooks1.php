<?php

class AccountHooks {

    function afterRelAdd($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Added in Account");
    }

    function afterRelDelete($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Removed in Account");
    }
}


?>