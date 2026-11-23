<?php
/**
 * 404 template.
 *
 * An open, empty Namdar A4 carton. The missing page is the missing ream.
 *
 * @package Paperia
 */

get_header();
?>

<section class="error-404">
	<?php get_template_part( 'template-parts/error/empty', 'box' ); ?>
	<?php get_template_part( 'template-parts/error/message' ); ?>
</section>

<?php
get_footer();
