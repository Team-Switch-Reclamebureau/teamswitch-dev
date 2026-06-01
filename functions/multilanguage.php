<?php

if (!function_exists('wpml_object_id_filter')) {
    define('ICL_LANGUAGE_CODE', 'nl');
}

function id($id, $type = 'page') {
    if (function_exists('wpml_object_id_filter')) {
        return wpml_object_id_filter($id, $type, true, ICL_LANGUAGE_CODE);
    } else {
        return $id;
    }
}

function get_translations_for_post($id) {
    $post_id = $id;
  
    $type = apply_filters( 'wpml_element_type', get_post_type( $post_id ) );
    $trid = apply_filters( 'wpml_element_trid', false, $post_id, $type );
    
    $translations = apply_filters( 'wpml_get_element_translations', array(), $trid, $type );
    
    return $translations;
}