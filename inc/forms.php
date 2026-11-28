<?php
/**
 * Contact Form 7 adjustments.
 *
 * @package Sky_Jewelry
 */

// Contact Form 7 wraps form lines in <p> and adds <br> by default. The theme's
// form templates use their own <div>s for layout, so turn that off.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
