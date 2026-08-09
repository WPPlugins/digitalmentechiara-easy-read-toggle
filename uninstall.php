<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'easy_read_toggle_options' );

$easy_read_toggle_post_ids = get_posts(
	array(
		'post_type'      => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_easy_read_toggle_content', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	)
);

foreach ( $easy_read_toggle_post_ids as $post_id ) {
	delete_post_meta( $post_id, '_easy_read_toggle_content' );
	delete_post_meta( $post_id, '_easy_read_toggle_enabled' ); // legacy key from earlier versions
}
