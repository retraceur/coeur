<?php
/**
 * Install theme administration panel.
 *
 * @since 1.0.0 Retraceur fork.
 *
 * @package Retraceur
 * @subpackage Administration
 */

/** Retraceur Administration Bootstrap */
require_once __DIR__ . '/admin.php';

if ( ! current_user_can( 'install_themes' ) ) {
	wp_die( __( 'Sorry, you are not allowed to install themes on this site.' ) );
}

if ( is_multisite() && ! is_network_admin() ) {
	wp_redirect( network_admin_url( 'theme-install.php' ) );
	exit;
}

// Init discovery settings.
$discovery_settings = array(
	'repositoryType' => 'theme',
	'versions'       => array(
		'retraceur' => retraceur_get_version(),
		'php'       => PHP_VERSION,
	),
	'dateFormat'     => get_option( 'date_format' ),
);

// Used in the HTML title tag.
$title       = __( 'Discover Themes' );
$parent_file = 'themes.php';

if ( ! is_network_admin() ) {
	$submenu_file = 'theme-install.php';
}

wp_enqueue_script( 'retraceur-discovery' );
wp_add_inline_script(
	'retraceur-discovery',
	sprintf(
		'retraceurDiscoverySettings = %s;',
		wp_json_encode( $discovery_settings, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES )
	)
);

wp_enqueue_style( 'retraceur-discovery' );

foreach ( array( 'block-themes', 'dashboard', 'featured', 'new', 'updated', 'search' ) as $tab ) {
	/**
	 * Fires before each of the tabs are rendered on the Install Themes page.
	 *
	 * The dynamic portion of the hook name, `$tab`, refers to the current
	 * theme installation tab.
	 *
	 * Possible hook names include:
	 *
	 *  - `install_themes_pre_block-themes`
	 *  - `install_themes_pre_dashboard`
	 *  - `install_themes_pre_featured`
	 *  - `install_themes_pre_new`
	 *  - `install_themes_pre_search`
	 *  - `install_themes_pre_updated`
	 *
	 * @since WP 2.8.0
	 * @since WP 6.1.0 Added the `install_themes_pre_block-themes` hook name.
	 * @deprecated 5.0.0 Retraceur fork.
	 */
	do_action_deprecated(
		"install_themes_pre_{$tab}",
		array(),
		'5.0.0',
		'',
		sprintf(
			/* translators: %s is the dynamic portion of the hook. */
			__( 'Retraceur Discovery API is not firing the `install_themes_pre_%s` hook.' ),
			$tab
		)
	);
}

$help_overview =
	'<p>' . __( 'Retraceur only supports block themes. A block theme is a theme that uses blocks for all parts of a site including navigation menus, header, content, and site footer. These themes are built for the features that allow you to edit and customize all parts of your site.' ) . '</p>' .
	'<p>' . __( 'With a block theme, you can place and edit blocks without affecting your content by customizing or creating new templates.' ) . '</p>';

get_current_screen()->add_help_tab(
	array(
		'id'      => 'block_themes',
		'title'   => __( 'Block themes' ),
		'content' => $help_overview,
	)
);
get_current_screen()->set_help_sidebar(
	array(
		_x( 'https://retraceur.github.io/administration/discover-themes/', 'Themes discovery docs link' ) => array(
			'text'     => __( 'Documentation on Theme discovery' ),
			'external' => true,
		),
	)
);

require_once ABSPATH . 'wp-admin/admin-header.php';

?>
<div class="wrap">
	<h1 class="wp-heading-inline"><?php echo esc_html( $title ); ?></h1>

	<?php

	/**
	 * Filters the tabs shown on the Add Themes screen.
	 *
	 * This filter is for backward compatibility only, for the suppression of the upload tab.
	 *
	 * @since WP 2.8.0
	 * @deprecated 5.0.0 Retraceur fork.
	 *
	 * @param string[] $tabs Associative array of the tabs shown on the Add Themes screen. Default is 'upload'.
	 */
	apply_filters_deprecated(
		'install_themes_tabs',
		array( array() ),
		'5.0.0',
		'',
		__( 'Retraceur Discovery API is not firing the `install_themes_tabs` hook.' )
	);
	?>

	<hr class="wp-header-end">

	<?php
	wp_admin_notice(
		__( 'The Theme Installer screen requires JavaScript.' ),
		array(
			'additional_classes' => array( 'error', 'hide-if-js' ),
		)
	);
	?>

	<h2 class="screen-reader-text hide-if-no-js">
		<?php
		/* translators: Hidden accessibility text. */
		esc_html_e( 'Themes list' );
		?>
	</h2>

	<?php
	$context_settings = array(
		'name'           => 'retraceur/discovery',
		'repositoryType' => 'theme',
	);

	$discovery_context = new WP_Block_Editor_Context( $context_settings );
	$preload_paths     = array(
		'/wp/v2/discover/repositories?type=theme&page=1&per_page=10',
	);

	block_editor_rest_api_preload( $preload_paths, $discovery_context );
	?>
	<div id="retraceur-discovery"></div>
	<span class="spinner"></span>

<?php
foreach ( array( 'block-themes', 'dashboard', 'featured', 'new', 'updated', 'search' ) as $tab ) {
	/**
	 * Fires at the top of each of the tabs on the Install Themes page.
	 *
	 * The dynamic portion of the hook name, `$tab`, refers to the current
	 * theme installation tab.
	 *
	 * Possible hook names include:
	 *
	 *  - `install_themes_block-themes`
	 *  - `install_themes_dashboard`
	 *  - `install_themes_featured`
	 *  - `install_themes_new`
	 *  - `install_themes_search`
	 *  - `install_themes_updated`
	 *
	 * @since WP 2.8.0
	 * @since WP 6.1.0 Added the `install_themes_block-themes` hook name.
	 * @deprecated 5.0.0 Retraceur fork.
	 *
	 * @param int $paged Number of the current page of results being viewed.
	 */
	do_action_deprecated(
		"install_themes_{$tab}",
		array( 1 ),
		'5.0.0',
		'',
		sprintf(
			/* translators: %s is the dynamic portion of the hook. */
			__( 'Retraceur Discovery API is not firing the `install_themes_%s` hook.' ),
			$tab
		)
	);
}
?>
</div>

<?php
wp_print_request_filesystem_credentials_modal();
wp_print_admin_notice_templates();

require_once ABSPATH . 'wp-admin/admin-footer.php';
