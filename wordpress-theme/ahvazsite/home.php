<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_front_page() ) {
	get_template_part( 'front-page' );
	return;
}

get_template_part( 'archive' );
