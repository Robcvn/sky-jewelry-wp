<?php
/**
 * An education topic or subtopic page, at /education-topic/<term>/.
 *
 * Same layout as the Education Center, with the topic's tile marked and its
 * subtopics shown: see template-parts/education/archive.php.
 *
 * @package Sky_Jewelry
 */

get_header();
get_template_part( 'template-parts/education/archive' );
get_footer();
