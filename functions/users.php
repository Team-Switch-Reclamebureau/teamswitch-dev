<?php

    // Customer user roles are now managed with the switch-userroles plugin: https://github.com/Team-Switch-Reclamebureau/switch-userroles

    // add_action('init', 'add_default_roles'); // for when you accidentally remove the default roles
    function add_default_roles() {
        if ( !function_exists( 'populate_roles' ) ) {
            require_once( ABSPATH . 'wp-admin/includes/schema.php' );
        }
        populate_roles();
    }

    // pretty user name string for display
    function get_user_name($user_id) {
        $user = get_userdata($user_id);
        return $user->first_name . ' ' . $user->last_name;
    }
?>