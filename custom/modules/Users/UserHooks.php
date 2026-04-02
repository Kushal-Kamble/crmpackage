<?php

class UserHooks {

    function afterLoginMethod($event, $arguments) {
        $GLOBALS['log']->fatal("User Logged In");
    }

    function beforeLogoutMethod($event, $arguments) {
        $GLOBALS['log']->fatal("User Logging Out");
    }
}


?>