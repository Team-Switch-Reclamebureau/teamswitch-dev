<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('features-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$features = get_field( 'features' );

?>

<div class="text-container features <?= $className; ?>" id="<?= $anchor; ?>">
	<ul>
		<?php if ( ! empty( $features ) ) : ?>
			<?php foreach ( $features as $row ) :
				$icon = ! empty( $row['icon'] ) ? $row['icon'] : '';
				$feature_text = ! empty( $row['feature'] ) ? $row['feature'] : '';
			?>
				<li>
					<?php if ( $icon ) : ?>
						<?php
						// Only support a Dashicon class/name or a media file (png, jpg, jpeg, svg).
						$icon_str = trim( (string) $icon );

						$is_file_url = preg_match( '#^(https?:)?//#i', $icon_str ) // absolute or protocol-relative URL
							|| strpos( $icon_str, '/' ) === 0 // site-root relative path
							|| preg_match( '/\.(svg|png|jpe?g)(\?.*)?$/i', $icon_str ); // file extension

						if ( $is_file_url ) {
							echo '<span class="icon"><img src="' . esc_url( $icon_str ) . '" alt="' . esc_attr( $feature_text ) . '"></span>';
						} else {
							// Treat as Dashicon (allow 'admin-site', 'dashicons-admin-site' or full class).
							if ( strpos( $icon_str, 'dashicons' ) === false ) {
								$icon_str = 'dashicons-' . ltrim( $icon_str, '-' );
							}
							if ( strpos( $icon_str, 'dashicons ' ) === false ) {
								$icon_str = 'dashicons ' . $icon_str;
							}
							echo '<span class="icon"><span class="' . esc_attr( $icon_str ) . '" aria-hidden="true"></span></span>';
						}
						?>
					<?php endif; ?>
					<span class="feature-text"><?php echo esc_html( $feature_text ); ?></span>
				</li>
			<?php endforeach; ?>
		<?php else : ?>
			<li>lorem ipsum dolor sit amet</li>
			<li>lorem ipsum dolor sit amet</li>
		<?php endif; ?>
	</ul>
</div>

