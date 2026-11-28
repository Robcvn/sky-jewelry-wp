<?php
/**
 * Site footer: newsletter, contact details, social links, two link columns
 * and the copyright line with the demo note.
 *
 * Figma: Footer (desktop 3565:101511, mobile 3587:124729). The payment
 * icons are left out (Rob's decision, build plan section 7).
 *
 * @package Sky_Jewelry
 */

$newsletter_form = sky_option( 'newsletter_form' );
$phone_display   = sky_option( 'phone_display' );
$phone_link      = sky_option( 'phone_link' );
$email           = sky_option( 'email' );
$address         = sky_option( 'address' );

$social = array(
	'instagram' => __( 'Sky Jewelry on Instagram', 'sky-jewelry' ),
	'facebook'  => __( 'Sky Jewelry on Facebook', 'sky-jewelry' ),
	'pinterest' => __( 'Sky Jewelry on Pinterest', 'sky-jewelry' ),
);

$columns = array( 'footer_info', 'footer_jewelry' );
?>

<footer class="site-footer">
	<div class="site-footer__inner">

		<section class="newsletter" aria-labelledby="newsletter-heading">
			<h2 class="newsletter__heading" id="newsletter-heading">
				<?php echo sky_heading_html( sky_option( 'newsletter_heading', __( 'Subscribe to our Newsletter', 'sky-jewelry' ) ) ); ?>
			</h2>

			<?php if ( $newsletter_form ) : ?>
				<div class="newsletter__form">
					<?php echo do_shortcode( '[contact-form-7 id="' . absint( $newsletter_form ) . '"]' ); ?>
				</div>
			<?php endif; ?>

			<div class="newsletter__consent">
				<p class="newsletter__consent-text"><?php echo esc_html( sky_option( 'newsletter_consent' ) ); ?></p>
				<p>
					<?php
					printf(
						/* translators: 1: Privacy Policy link, 2: Contact Us link */
						esc_html__( 'View our %1$s or %2$s.', 'sky-jewelry' ),
						'<a href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html__( 'Privacy Policy', 'sky-jewelry' ) . '</a>',
						'<a href="' . esc_url( sky_support_url( 'contact' ) ) . '">' . esc_html__( 'Contact Us', 'sky-jewelry' ) . '</a>'
					);
					?>
				</p>
			</div>
		</section>

		<div class="site-footer__main">
			<div class="site-footer__about">
				<p class="site-footer__description"><?php echo esc_html( sky_option( 'footer_description' ) ); ?></p>

				<ul class="site-footer__contact">
					<?php if ( $address ) : ?>
						<li><?php sky_icon( 'map-pin' ); ?><span><?php echo esc_html( $address ); ?></span></li>
					<?php endif; ?>
					<?php if ( $phone_display ) : ?>
						<li><?php sky_icon( 'phone-gold' ); ?><a href="<?php echo esc_url( 'tel:' . $phone_link, array( 'tel' ) ); ?>"><?php echo esc_html( $phone_display ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><?php sky_icon( 'mail-gold' ); ?><a href="<?php echo esc_url( 'mailto:' . $email, array( 'mailto' ) ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
				</ul>

				<ul class="site-footer__social">
					<?php foreach ( $social as $network => $label ) : ?>
						<?php $url = sky_option( $network ); ?>
						<?php if ( $url ) : ?>
							<li>
								<a href="<?php echo esc_url( $url ); ?>">
									<?php sky_icon( $network ); ?>
									<span class="screen-reader-text"><?php echo esc_html( $label ); ?></span>
								</a>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="site-footer__columns">
				<?php foreach ( $columns as $location ) : ?>
					<?php if ( has_nav_menu( $location ) ) : ?>
						<nav class="site-footer__column" aria-label="<?php echo esc_attr( wp_get_nav_menu_name( $location ) ); ?>">
							<p class="site-footer__column-title"><?php echo esc_html( wp_get_nav_menu_name( $location ) ); ?></p>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => $location,
									'container'      => false,
									'menu_class'     => 'site-footer__links',
									'depth'          => 1,
								)
							);
							?>
						</nav>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p><?php echo esc_html( sky_option( 'copyright', '© ' . get_bloginfo( 'name' ) ) ); ?></p>
			<p class="site-footer__demo"><?php echo esc_html( sky_option( 'footer_demo_note' ) ); ?></p>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
