<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$label = isset( $attributes['label'] ) ? (string) $attributes['label'] : '詳細・申し込みはこちら';
$url   = isset( $attributes['url'] ) ? (string) $attributes['url'] : '#';
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $url ); ?>">
		<?php echo esc_html( $label ); ?>
	</a>
</div>