<?php
/**
 * Top bar: the Contact link on the left and the demo notice in the middle.
 *
 * Figma Top Bar (desktop 3565:101344, mobile 7479:101763). The design's sale
 * countdown is replaced by the demo notice, because this build has no shop and
 * the site should say it's a demo.
 *
 * @package Sky_Jewelry
 */

$demo_notice = sky_option( 'demo_notice', __( 'Portfolio demo with sample content', 'sky-jewelry' ) );
?>
<div class="top-bar">
	<a class="top-bar__contact" href="<?php echo esc_url( sky_support_url( 'contact' ) ); ?>">
		<span class="top-bar__contact-text"><?php esc_html_e( 'Contact', 'sky-jewelry' ); ?></span>
		<span class="top-bar__contact-icon"><?php sky_icon( 'chat' ); ?></span>
	</a>
	<p class="top-bar__notice"><?php echo esc_html( $demo_notice ); ?></p>
</div>
