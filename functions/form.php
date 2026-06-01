<?php 

// disable Gravity Forms styling

add_filter( 'gform_disable_css', '__return_true' );

// change submit input to button	

add_filter( 'gform_submit_button', 'teamswitch_form_submit_button', 10, 2 );
function teamswitch_form_submit_button( $button, $form ) {
	return "
		<button class='btn btn--primary' data-icon='arrow' id='gform_submit_button_{$form['id']}'>
			{$form['button']['text']}
		</button>
	";				
}

// change submit button spinner

add_filter( 'gform_ajax_spinner_url', 'teamswitch_custom_gforms_spinner' );
function teamswitch_custom_gforms_spinner( $src ) {
	return get_stylesheet_directory_uri() . '/img/icon/loading.svg';
}

// change next and previous input to button

add_filter( 'gform_next_button', 'input_to_button', 10, 2 );
add_filter( 'gform_previous_button', 'input_to_button', 10, 2 );
// add_filter( 'gform_submit_button', 'input_to_button', 10, 2 );
function input_to_button( $button, $form ) {
	$dom = new DOMDocument();
	$dom->loadHTML( $button );
	$input = $dom->getElementsByTagName( 'input' )->item(0);
	$new_button = $dom->createElement( 'button' );
	$new_button->appendChild( $dom->createTextNode( $input->getAttribute( 'value' ) ) );
	$input->removeAttribute( 'value' );
	foreach( $input->attributes as $attribute ) {
		$new_button->setAttribute( $attribute->name, $attribute->value );
	}
	$new_button->setAttribute( 'data-icon', 'arrow' );
	// Remove button class
	$new_button->removeAttribute( 'class' );
	// Add btn and btn--primary classes
	$new_button->setAttribute( 'class', trim($new_button->getAttribute( 'class' ) . ' btn btn--primary') );
	// Add btn--reverse class if the button is a previous button
	if ( strpos( $input->getAttribute( 'id' ), 'previous' ) !== false ) {
		$new_button->setAttribute( 'class', trim('btn btn--secondary btn--reverse') );
		$new_button->setAttribute( 'data-icon', 'back' );

	}
	$input->parentNode->replaceChild( $new_button, $input );

	return $dom->saveHtml( $new_button );
}

// Gravity forms - custom validation message

add_filter( 'gform_field_validation', 'custom_field_validation_message', 10, 4 );
function custom_field_validation_message( $result, $value, $form, $field ) {
	// Get the value of the ACF field 'error_label'
	$error_message = get_field( 'error_message', 'option' );

	// If the ACF field 'error_label' is not empty, use it as the field-specific validation message
	if ( !empty( $error_message ) ) {
		$result['message'] = $error_message;
	}

	// Return the customized result
	return $result;
}

// move euro sign to the left

// add_filter("gform_currencies", "update_currency");
// function update_currency($currencies) {
// 	$currencies['EUR'] = array(
// 		'name' => esc_html__( 'Euro', 'gravityforms' ),
// 		'symbol_left' => '&#8364;',
// 		'symbol_right' => '',
// 		'symbol_padding' => ' ',
// 		'thousand_separator' => '.',
// 		'decimal_separator' => ',',
// 		'decimals' => 2
// 	);

// 	return $currencies;
// }

?>