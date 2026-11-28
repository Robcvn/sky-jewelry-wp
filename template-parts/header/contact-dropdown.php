<?php
/**
 * Contact dropdown, opened by "Support" in the header.
 *
 * Figma: contact drop down 6725:45688. Phone, email and the Text Us link come
 * from Site settings; the labels are the design's own words.
 *
 * @package Sky_Jewelry
 */

$phone_display = sky_option( 'phone_display' );
$phone_link    = sky_option( 'phone_link' );
$email         = sky_option( 'email' );
$text_us_link  = sky_option( 'text_us_link' );

$rows = array(
	array(
		'icon'  => 'chat-dark',
		'title' => __( 'Text Us', 'sky-jewelry' ),
		'text'  => __( 'Get an instant response', 'sky-jewelry' ),
		'label' => __( 'Let’s Chat!', 'sky-jewelry' ),
		'url'   => $text_us_link,
	),
	array(
		'icon'  => 'phone',
		'title' => __( 'Give Us a Call', 'sky-jewelry' ),
		'text'  => __( 'Chat with one of our experts.', 'sky-jewelry' ),
		/* translators: %s: phone number */
		'label' => sprintf( __( 'Call %s', 'sky-jewelry' ), $phone_display ),
		'url'   => $phone_link ? 'tel:' . $phone_link : '',
	),
	array(
		'icon'  => 'mail',
		'title' => __( 'Have an Inquiry?', 'sky-jewelry' ),
		'text'  => __( 'Email us at anytime.', 'sky-jewelry' ),
		'label' => __( 'Send an email', 'sky-jewelry' ),
		'url'   => $email ? 'mailto:' . $email : '',
	),
);
?>
<div class="contact-dropdown" id="contact-dropdown" hidden>
	<div class="contact-dropdown__body">
		<p class="contact-dropdown__heading"><?php esc_html_e( 'We’re here to help.', 'sky-jewelry' ); ?></p>
		<ul class="contact-dropdown__list">
			<?php foreach ( $rows as $row ) : ?>
				<li class="contact-dropdown__row">
					<?php sky_icon( $row['icon'], 'contact-dropdown__icon' ); ?>
					<div class="contact-dropdown__text">
						<p class="contact-dropdown__title"><?php echo esc_html( $row['title'] ); ?></p>
						<p class="contact-dropdown__line"><?php echo esc_html( $row['text'] ); ?></p>
						<?php if ( $row['url'] ) : ?>
							<a class="text-button" href="<?php echo esc_url( $row['url'], array( 'http', 'https', 'tel', 'mailto' ) ); ?>">
								<?php echo esc_html( $row['label'] ); ?><?php sky_icon( 'chevron-right' ); ?>
							</a>
						<?php else : ?>
							<span class="text-button"><?php echo esc_html( $row['label'] ); ?><?php sky_icon( 'chevron-right' ); ?></span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<a class="contact-dropdown__more text-button" href="<?php echo esc_url( sky_support_url( 'contact' ) ); ?>">
		<?php esc_html_e( 'more contact options', 'sky-jewelry' ); ?><?php sky_icon( 'chevron-right' ); ?>
	</a>
</div>
