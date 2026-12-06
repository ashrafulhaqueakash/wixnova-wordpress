<?php
/** Comments. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( post_password_required() ) { return; }
?>
<div class="card wix-mt-12">
<?php if ( have_comments() ) : ?>
<h2 class="cond wix-fs-8"><?php printf( esc_html( _nx( 'One comment', '%1$s comments', get_comments_number(), 'comments title', 'wixnova' ) ), number_format_i18n( get_comments_number() ) ); ?></h2>
<ol class="wix-list-none wix-p-0 wix-mt-6"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?></ol>
<?php the_comments_pagination(); ?>
<?php endif; ?>
<?php comment_form( array( 'class_submit' => 'btn-talk' ) ); ?>
</div>
