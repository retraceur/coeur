<?php
/**
 * Retraceur Administration Update API.
 *
 * @since 1.0.0 Retraceur fork.
 *
 * @package Retraceur
 * @subpackage Administration
 */

/**
 * Selects the first update version from the update_core option.
 *
 * @since WP 2.7.0
 *
 * @return object|array|false The response from the API on success, false on failure.
 */
function get_preferred_from_update_core() {
	$updates = retraceur_get_updates();

	if ( empty( $updates ) || ! is_array( $updates ) ) {
		return false;
	}

	return $updates[0];
}

/**
 * Gets available coeur updates.
 *
 * @since 2.0.0 Retraceur fork.
 *
 * @param array $options Set $options['dismissed'] to true to show dismissed upgrades too,
 *                       set $options['available'] to false to skip not-dismissed updates.
 * @return array|false Array of the update arrays on success, false on failure.
 */
function retraceur_get_updates( $options = array() ) {
	$options = array_merge(
		array(
			'available' => true,
			'dismissed' => false,
		),
		$options
	);

	$dismissed = get_site_option( 'dismissed_update_coeur' );

	if ( ! is_array( $dismissed ) ) {
		$dismissed = array();
	}

	$from_api = get_site_transient( 'update_coeur' );

	if ( ! isset( $from_api->updates ) || ! is_array( $from_api->updates ) ) {
		return false;
	}

	$updates = wp_list_sort( $from_api->updates, 'date', 'DESC' );
	$result  = array();

	foreach ( $updates as $update ) {
		if ( current( $updates ) === count( $updates ) - 1 ) {
			$update['latest'] = true;
		}

		if ( array_key_exists( $update['version'], $dismissed ) ) {
			if ( $options['dismissed'] ) {
				$update['dismissed'] = true;
				$result[]            = $update;
			}
		} else {
			if ( $options['available'] ) {
				$update['dismissed'] = false;
				$result[]            = $update;
			}
		}
	}

	return $result;
}

/**
 * Marks a Retraceur coeur update as dismissed.
 *
 * @since 2.0.0 Retraceur fork.
 *
 * @param object array
 * @return bool
 */
function dismiss_coeur_update( $update ) {
	$dismissed = get_site_option( 'dismissed_update_coeur' );
	$version   = $update['version'];

	// Mark the version as dismissed.
	$dismissed[ $version ] = true;

	return update_site_option( 'dismissed_update_coeur', $dismissed );
}

/**
 * Remove a coeur update from dissmissed ones.
 *
 * @since 2.0.0 Retraceur fork.
 *
 * @param string $version The version number.
 * @return bool
 */
function undismiss_coeur_update( $version ) {
	$dismissed = get_site_option( 'dismissed_update_coeur' );

	if ( ! isset( $dismissed[ $version ] ) ) {
		return false;
	}

	unset( $dismissed[ $version ] );

	return update_site_option( 'dismissed_update_coeur', $dismissed );
}

/**
 * Finds the available update for Retraceur core.
 *
 * @since 2.0.0 Retraceur fork.
 *
 * @param string $version Version string to find the update for.
 * @param string $locale  Locale to find the update for.
 * @param array  $options Set $options['dismissed'] to true to show dismissed upgrades too,
 *                        set $options['available'] to false to skip not-dismissed updates.
 * @return array|false The core update offering on success, false on failure.
 */
function retraceur_find_coeur_update( $version, $locale, $options = array() ) {
	$updates = wp_list_filter(
		retraceur_get_updates( $options ),
		array(
			'version' => $version,
			'locale'  => $locale,
		)
	);
	$update  = reset( $updates );

	if ( ! $update ) {
		return false;
	}

	return $update;
}

/**
 * Gets the markup of the link to the release page of an available update.
 *
 * Shared by the plugins, blocks and themes lists of the `wp-admin/update-core.php` screen.
 * Callers keep their own `_x()` calls so that strings remain translatable with their own context.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param string $details_url URL of the release page.
 * @param string $label       Accessible label of the links.
 * @param string $text        Text of the first link.
 * @return string The links markup, or an empty string if there is no URL.
 */
function retraceur_get_release_details_link( $details_url, $label, $text ) {
	if ( ! $details_url ) {
		return '';
	}

	return sprintf(
		'<a href="%1$s" aria-label="%2$s">%3$s</a> <a href="%1$s" aria-label="%2$s" target="_blank" class="open-external"><span class="dashicons dashicons-external"></span></a>',
		esc_url( $details_url ),
		esc_attr( $label ),
		esc_html( $text )
	);
}

/**
 * Checks if an available update of a plugin, a block or a theme works with the site.
 *
 * Shared by the plugins, blocks and themes lists of the `wp-admin/update-core.php` screen.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param array|object $update {
 *     The update data, as stored in the `update_plugins` or `update_themes` site transient.
 *
 *     @type string $requires     Optional. Minimum WP version required.
 *     @type string $requires_r   Optional. Minimum Retraceur version required.
 *     @type string $requires_php Optional. Minimum PHP version required.
 * }
 * @return array {
 *     The compatibility of the update.
 *
 *     @type bool   $is_compatible  Whether the WP and Retraceur versions meet the requirements.
 *     @type bool   $compatible_php Whether the PHP version meets the requirements.
 *     @type bool   $compatible     Whether the update can be installed (both of the above).
 *     @type string $message        Markup explaining why the update does not work, empty if it does.
 * }
 */
function retraceur_get_update_compatibility( $update ) {
	$update = (array) $update;

	$is_compatible  = is_wp_version_compatible( $update['requires'] ?? null ) && is_retraceur_version_compatible( $update['requires_r'] ?? null );
	$compatible_php = is_php_version_compatible( $update['requires_php'] ?? null );
	$message        = '';

	$update_link = '';
	if ( ! $is_compatible && current_user_can( 'update_core' ) ) {
		$update_link = sprintf(
			/* translators: %s: URL to Retraceur Updates screen. */
			__( '<a href="%s">Please update Retraceur</a>.' ),
			esc_url( self_admin_url( 'update-core.php' ) )
		);
	}

	if ( ! $is_compatible && ! $compatible_php ) {
		$message = '<br />' . __( 'This update does not work with your versions of Retraceur and PHP.' ) . '&nbsp;' . $update_link;
	} elseif ( ! $is_compatible ) {
		$message = '<br />' . __( 'This update does not work with your version of Retraceur.' ) . '&nbsp;' . $update_link;
	} elseif ( ! $compatible_php ) {
		$message = '<br />' . __( 'This update does not work with your version of PHP.' );
	}

	return array(
		'is_compatible'  => $is_compatible,
		'compatible_php' => $compatible_php,
		'compatible'     => $is_compatible && $compatible_php,
		'message'        => $message,
	);
}

/**
 * Gets the Retraceur versions a repository update has to be compared with.
 *
 * The returned array contains the running version (without its pre-release suffix)
 * and, when there is one, the next version: the stable core update available.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @return string[] The running version, followed by the next one if any.
 */
function retraceur_get_versions_to_compare() {
	$current_version = preg_replace( '/-.*$/', '', retraceur_get_version() );
	$versions        = array( $current_version );
	$core_updates    = retraceur_get_updates();

	if ( isset( $core_updates[0]['stable'], $core_updates[0]['version'] ) && false !== $core_updates[0]['stable'] && ! version_compare( $core_updates[0]['version'], $current_version, '=' ) ) {
		$versions[] = $core_updates[0]['version'];
	}

	return $versions;
}

/**
 * Tells if an available update of a plugin, a block or a theme was tested with Retraceur versions.
 *
 * Shared by the plugins, blocks and themes lists of the `wp-admin/update-core.php` screen.
 * The `tested` property is declared by the author in the release note (`Tested up to Retraceur: 5.0.0`).
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param array|object $update   The update data, as stored in the `update_plugins` or `update_themes` site transient.
 * @param string[]     $versions The Retraceur versions to compare with the tested one.
 * @return string Markup, one line (preceded by a line break) for each version.
 */
function retraceur_get_tested_messages( $update, $versions ) {
	$tested   = ( (array) $update )['tested'] ?? '';
	$messages = '';

	foreach ( (array) $versions as $version ) {
		if ( ! $tested ) {
			/* translators: %s: Retraceur version. */
			$message = sprintf( __( 'Compatibility with Retraceur %s: No information provided' ), $version );
		} elseif ( version_compare( $tested, $version, '>=' ) ) {
			/* translators: %s: Retraceur version. */
			$message = sprintf( __( 'Compatibility with Retraceur %s: Yes (according to its author)' ), $version );
		} else {
			/* translators: %s: Retraceur version. */
			$message = sprintf( __( 'Compatibility with Retraceur %s: Not tested' ), $version );
		}

		$messages .= '<br />' . esc_html( $message );
	}

	return $messages;
}

/**
 * Returns core update footer message.
 *
 * @since WP 2.3.0
 *
 * @param string $msg
 * @return string The core update footer message.
 */
function core_update_footer( $msg = '' ) {
	if ( ! current_user_can( 'update_core' ) ) {
		/* translators: %s: Version number. */
		return sprintf( __( 'Version %s' ), get_bloginfo( 'version', 'display' ) );
	}

	$cur = get_preferred_from_update_core();

	if ( ! is_object( $cur ) ) {
		$cur = new stdClass();
	}

	if ( ! isset( $cur->current ) ) {
		$cur->current = '';
	}

	if ( ! isset( $cur->response ) ) {
		$cur->response = '';
	}

	$is_development_version = preg_match( '/alpha|beta|RC/', retraceur_get_version() );

	if ( $is_development_version ) {
		$is_updater_enabled = retraceur_is_updater_enabled();

		return sprintf(
			/* translators: 1: Retraceur version number, 2: URL to Retraceur Updates screen. 3: Link target attribute. */
			__( 'You are using a development version (%1$s). Cool! Please <a href="%2$s"%3$s>stay updated</a>.' ),
			retraceur_get_version(),
			$is_updater_enabled ? network_admin_url( 'update-core.php' ) : 'https://github.com/retraceur/coeur/releases',
			$is_updater_enabled ? '' : ' target="_blank"'
		);
	}

	switch ( $cur->response ) {
		case 'upgrade':
			return sprintf(
				'<strong><a href="%s">%s</a></strong>',
				network_admin_url( 'update-core.php' ),
				/* translators: %s: Retraceur version. */
				sprintf( __( 'Get Version %s' ), $cur->current )
			);

		case 'latest':
		default:
			/* translators: %s: Version number. */
			return sprintf( __( 'Version %s' ), get_bloginfo( 'version', 'display' ) );
	}
}

/**
 * Returns core update notification message.
 *
 * @since WP 2.3.0
 * @since 1.0.0 Disable Core update notification message for now.
 *
 * @global string $pagenow The filename of the current screen.
 * @return void|false Void on success, false if the update nag should not be displayed.
 */
function update_nag() {
	global $pagenow;

	// @todo see what can be done here.
	return false;

	if ( is_multisite() && ! current_user_can( 'update_core' ) ) {
		return false;
	}

	if ( 'update-core.php' === $pagenow ) {
		return;
	}

	$cur = get_preferred_from_update_core();

	if ( ! isset( $cur->response ) || 'upgrade' !== $cur->response ) {
		return false;
	}

	if ( current_user_can( 'update_core' ) ) {
		$msg = sprintf(
			/* translators: 1: New version, 2: URL to network admin, 3: Accessibility text. */
			__( 'Retraceur %1$s is available! <a href="%2$s" aria-label="%3$s">Please update now</a>.' ),
			$cur->current,
			network_admin_url( 'update-core.php' ),
			esc_attr__( 'Please update Retraceur now' )
		);
	} else {
		$msg = sprintf(
			/* translators: %s: New version. */
			__( 'Retraceur %s is available! Please notify the site administrator.' ),
			$cur->current
		);
	}

	wp_admin_notice(
		$msg,
		array(
			'type'               => 'warning',
			'additional_classes' => array( 'update-nag', 'inline' ),
			'paragraph_wrap'     => false,
		)
	);
}

/**
 * Displays Retraceur version and active theme in the 'At a Glance' dashboard widget.
 *
 * @since WP 2.5.0
 */
function update_right_now_message() {
	$theme_name = wp_get_theme();

	if ( current_user_can( 'switch_themes' ) ) {
		$theme_name = sprintf( '<a href="themes.php">%1$s</a>', $theme_name );
	}

	/* translators: 1: Version number, 2: Theme name. */
	$content = __( 'Retraceur %1$s running %2$s theme.' );

	/**
	 * Filters the text displayed in the 'At a Glance' dashboard widget.
	 *
	 * Prior to 3.8.0, the widget was named 'Right Now'.
	 *
	 * @since WP 4.4.0
	 *
	 * @param string $content Default text.
	 */
	$content = apply_filters( 'update_right_now_text', $content );

	$msg = sprintf( '<span id="retraceur-version">' . $content . '</span>', get_bloginfo( 'version', 'display' ), $theme_name );

	if ( current_user_can( 'update_core' ) ) {
		$cur = get_preferred_from_update_core();

		if ( isset( $cur->response ) && 'upgrade' === $cur->response ) {
			$msg .= sprintf(
				'<a href="%s" class="button" aria-describedby="retraceur-version">%s</a>',
				network_admin_url( 'update-core.php' ),
				/* translators: %s: Retraceur version number, or 'Latest' string. */
				sprintf( __( 'Update to %s' ), $cur->current ? $cur->current : __( 'Latest' ) )
			);
		}
	}

	echo "<p id='retraceur-version-message'>$msg</p>";
}

/**
 * Retrieves plugins with updates available.
 *
 * @since WP 2.9.0
 * @since 2.0.0 Retraceur fork disabled Plugin updates.
 * @since 4.0.0 Retraceur fork brought back Plugin updates.
 *
 * @return array<string, object> Array of plugin objects with available updates.
 */
function get_plugin_updates() {
	$all_plugins     = get_plugins();
	$upgrade_plugins = array();
	$current         = get_site_transient( 'update_plugins' );

	foreach ( (array) $all_plugins as $plugin_file => $plugin_data ) {
		if ( isset( $current->response[ $plugin_file ] ) ) {
			$upgrade_plugins[ $plugin_file ]         = (object) $plugin_data;
			$upgrade_plugins[ $plugin_file ]->update = $current->response[ $plugin_file ];
		}
	}

	return $upgrade_plugins;
}

/**
 * Retrieves themes with updates available.
 *
 * @since WP 2.9.0
 * @since 2.0.0 Retraceur fork disabled Theme updates.
 * @since 5.0.0 Retraceur fork now supports Theme updates.
 *
 * @return array<string, WP_Theme> Array of theme objects with available updates.
 */
function get_theme_updates() {
	$current = get_site_transient( 'update_themes' );

	if ( ! isset( $current->response ) ) {
		return array();
	}

	$update_themes = array();

	foreach ( $current->response as $stylesheet => $data ) {
		$update_themes[ $stylesheet ]         = wp_get_theme( $stylesheet );
		$update_themes[ $stylesheet ]->update = $data;
	}

	return $update_themes;
}

/**
 * Prints the JavaScript templates for update admin notices.
 *
 * @since WP 4.6.0
 *
 * Template takes one argument with four values:
 *
 *     param {object} data {
 *         Arguments for admin notice.
 *
 *         @type string id        ID of the notice.
 *         @type string className Class names for the notice.
 *         @type string message   The notice's message.
 *         @type string type      The type of update the notice is for. Either 'plugin' or 'theme'.
 *     }
 */
function wp_print_admin_notice_templates() {
	?>
	<script id="tmpl-wp-updates-admin-notice" type="text/html">
		<div <# if ( data.id ) { #>id="{{ data.id }}"<# } #> class="notice {{ data.className }}"><p>{{{ data.message }}}</p></div>
	</script>
	<script id="tmpl-wp-bulk-updates-admin-notice" type="text/html">
		<div id="{{ data.id }}" class="{{ data.className }} notice <# if ( data.errorMessage ) { #>notice-error<# } else { #>notice-success<# } #>">
			<p>
				<# if ( data.successMessage ) { #>
					{{{ data.successMessage }}}
				<# } #>
				<# if ( data.errorMessage ) { #>
					<button class="button-link bulk-action-errors-collapsed" aria-expanded="false">
						{{{ data.errorMessage }}}
						<span class="screen-reader-text">
							<?php
							/* translators: Hidden accessibility text. */
							_e( 'Show more details' );
							?>
						</span>
						<span class="toggle-indicator" aria-hidden="true"></span>
					</button>
				<# } #>
			</p>
			<# if ( data.errorMessages ) { #>
				<ul class="bulk-action-errors hidden">
					<# _.each( data.errorMessages, function( errorMessage ) { #>
						<li>{{ errorMessage }}</li>
					<# } ); #>
				</ul>
			<# } #>
		</div>
	</script>
	<?php
}

/**
 * Prints the JavaScript templates for update and deletion rows in list tables.
 *
 * @since WP 4.6.0
 *
 * The update template takes one argument with four values:
 *
 *     param {object} data {
 *         Arguments for the update row
 *
 *         @type string slug    Plugin slug.
 *         @type string plugin  Plugin base name.
 *         @type string colspan The number of table columns this row spans.
 *         @type string content The row content.
 *     }
 *
 * The delete template takes one argument with four values:
 *
 *     param {object} data {
 *         Arguments for the update row
 *
 *         @type string slug    Plugin slug.
 *         @type string plugin  Plugin base name.
 *         @type string name    Plugin name.
 *         @type string colspan The number of table columns this row spans.
 *     }
 */
function wp_print_update_row_templates() {
	?>
	<script id="tmpl-item-update-row" type="text/template">
		<tr class="plugin-update-tr update" id="{{ data.slug }}-update" data-slug="{{ data.slug }}" <# if ( data.plugin ) { #>data-plugin="{{ data.plugin }}"<# } #>>
			<td colspan="{{ data.colspan }}" class="plugin-update colspanchange">
				{{{ data.content }}}
			</td>
		</tr>
	</script>
	<script id="tmpl-item-deleted-row" type="text/template">
		<tr class="plugin-deleted-tr inactive deleted" id="{{ data.slug }}-deleted" data-slug="{{ data.slug }}" <# if ( data.plugin ) { #>data-plugin="{{ data.plugin }}"<# } #>>
			<td colspan="{{ data.colspan }}" class="plugin-update colspanchange">
				<# if ( data.plugin ) { #>
					<?php
					printf(
						/* translators: %s: Plugin name. */
						_x( '%s was successfully deleted.', 'plugin' ),
						'<strong>{{{ data.name }}}</strong>'
					);
					?>
				<# } else { #>
					<?php
					printf(
						/* translators: %s: Theme name. */
						_x( '%s was successfully deleted.', 'theme' ),
						'<strong>{{{ data.name }}}</strong>'
					);
					?>
				<# } #>
			</td>
		</tr>
	</script>
	<?php
}

/**
 * Displays a notice when the user is in recovery mode.
 *
 * @since WP 5.2.0
 */
function wp_recovery_mode_nag() {
	if ( ! wp_is_recovery_mode() ) {
		return;
	}

	$url = wp_login_url();
	$url = add_query_arg( 'action', WP_Recovery_Mode::EXIT_ACTION, $url );
	$url = wp_nonce_url( $url, WP_Recovery_Mode::EXIT_ACTION );

	$message = sprintf(
		/* translators: %s: Recovery Mode exit link. */
		__( 'You are in recovery mode. This means there may be an error with a theme or plugin. To exit recovery mode, log out or use the Exit button. <a href="%s">Exit Recovery Mode</a>' ),
		esc_url( $url )
	);
	wp_admin_notice( $message, array( 'type' => 'info' ) );
}
