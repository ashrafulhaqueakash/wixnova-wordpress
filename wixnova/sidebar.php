<?php
/** Blog sidebar. @package Wixnova */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! is_active_sidebar( 'sidebar-1' ) ) { return; }
?>
<aside class="wix-min-w-0"><?php dynamic_sidebar( 'sidebar-1' ); ?></aside>
