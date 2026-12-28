<?php
/**
 * Retraceur Discovery Administration API.
 *
 * Functions moved from `wp-admin/includes/plugin-install.php` and
 * `wp-admin/includes/plugin.php`to generalize the discovery of plugins
 * and themes, and to allow for discovery of other types of packages
 * in the future.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @package Retraceur
 * @subpackage Administration
 */

/**
 * Performs a GET request to a discovery provider API.
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin-install.php.
 *
 * @param string $endpoint The API endpoint path (e.g. '/repos/owner/repo').
 * @param array  $args     Optional. Additional arguments to merge into the request args.
 * @return array|WP_Error Decoded JSON response or WP_Error on failure.
 */
function retraceur_discovery_request( $endpoint, $args = array() ) {
	/**
	 * Filters the discovery provider base URL.
	 *
	 * Can be used to replace GitHub with an alternative provider
	 * such as Forgejo or Gitea.
	 *
	 * @since 4.0.0 Retraceur fork.
	 *
	 * @param string $base_url The base URL of the discovery provider API.
	 */
	$base_url = apply_filters( 'retraceur_discovery_provider_url', 'https://api.github.com' );

	$default_headers = array(
		'X-GitHub-Api-Version' => '2026-03-10',
		'Accept'               => 'application/vnd.github+json',
		'User-Agent'           => 'Retraceur/' . retraceur_get_version() . '; ' . home_url( '/' ),
	);

	$token = defined( 'RETRACEUR_GHT' ) && RETRACEUR_GHT ? RETRACEUR_GHT : get_option( 'retraceur_github_token', '' );
	if ( $token ) {
		$default_headers['Authorization'] = 'Bearer ' . $token;
	}

	// Should the response be returned as raw?
	$get_raw = isset( $args['raw'] ) && true === $args['raw'];
	unset( $args['raw'] );

	// Deeply merge headers.
	$merged_headers = array_merge( $default_headers, $args['headers'] ?? array() );

	$http_args = array(
		'timeout' => 15,
		'headers' => $merged_headers,
	);

	// Remove passed headers before parsing args.
	unset( $args['headers'] );
	$http_args = wp_parse_args( $args, $http_args );

	// Set URL to request.
	$url      = $base_url . $endpoint;
	$ssl      = wp_http_supports( array( 'ssl' ) );
	$http_url = $url;

	if ( $ssl ) {
		$url = set_url_scheme( $url, 'https' );
	}

	$request = wp_remote_get( $url, $http_args );

	if ( $ssl && is_wp_error( $request ) ) {
		if ( ! wp_is_json_request() ) {
			wp_trigger_error(
				__FUNCTION__,
				__( 'An unexpected error occurred. Something may be wrong with this server&#8217;s configuration.' ) . ' ' . __( '(Retraceur could not establish a secure connection to the GitHub API. Please contact your server administrator.)' ),
				headers_sent() || WP_DEBUG ? E_USER_WARNING : E_USER_NOTICE
			);
		}

		$request = wp_remote_get( $http_url, $http_args );
	}

	if ( is_wp_error( $request ) ) {
		return new WP_Error(
			'retraceur_discovery_request_failed',
			__( 'An unexpected error occurred. Something may be wrong with this server&#8217;s configuration.' ),
			$request->get_error_message()
		);
	}

	$code     = (int) wp_remote_retrieve_response_code( $request );
	$raw_body = wp_remote_retrieve_body( $request );

	if ( 200 !== $code ) {
		// GitHub errors are JSON, even when another format was requested.
		$error_body = json_decode( $raw_body, true );

		return new WP_Error(
			'retraceur_discovery_api_error',
			is_array( $error_body ) && ! empty( $error_body['message'] ) ? $error_body['message'] : __( 'An error occurred. Please try again later.' ),
			array( 'status' => $code )
		);
	}

	$body = $raw_body;

	// Only JSON decode when the raw argument is false.
	if ( ! $get_raw ) {
		$body = json_decode( $raw_body, true );
	}

	return $body;
}

/**
 * Retrieves repository information from the discovery provider.
 *
 * It is possible for a plugin to override the Discovery API result with three
 * filters. Assume this is for plugins, which can extend on the Discovery Info
 * to offer more choices. This is very powerful and must be used with care when
 * overriding the filters.
 *
 * The first filter, {@see 'retraceur_discovery_api_args'}, is for the args and
 * gives the action as the second parameter. The hook for
 * {@see 'retraceur_discovery_api_args'} must ensure that an array is returned.
 *
 * The second filter, {@see 'retraceur_discovery_api'}, allows a plugin to
 * override the built-in Discovery API entirely. If `$action` is
 * 'retraceur-plugin', 'retraceur-block' or 'retraceur-theme', an array MUST
 * be passed.
 *
 * Finally, the third filter, {@see 'retraceur_discovery_api_result'}, makes it
 * possible to filter the response array, depending on the `$action` type.
 *
 * Supported arguments per action:
 *
 * | Argument Name | retraceur-plugin | retraceur-block | retraceur-theme |
 * | ------------- | :--------------: | :-------------: | :-------------: |
 * | `$search`     | Yes              | Yes             | Yes             |
 * | `$sort`       | Yes              | Yes             | Yes             |
 * | `$order`      | Yes              | Yes             | Yes             |
 * | `$per_page`   | Yes              | Yes             | Yes             |
 * | `$page`       | Yes              | Yes             | Yes             |
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin-install.php.
 *
 * @param string $action The type of information being requested from the
 *                       Discovery API. Accepts 'retraceur-plugin',
 *                       'retraceur-block' or 'retraceur-theme'.
 * @param array  $args {
 *     Optional. Array of arguments to pass to the Discovery API.
 *
 *     @type string $search   A search term. Default empty.
 *     @type string $sort     Sort results by. Accepts 'updated', 'stars'.
 *                            Default 'updated'.
 *     @type string $order    Order of results. Accepts 'asc', 'desc'.
 *                            Default 'desc'.
 *     @type int    $per_page Number of repositories per page. Default 10.
 *     @type int    $page     Current page number. Default 1.
 * }
 * @return array|WP_Error Response array on success, WP_Error on failure.
 */
function retraceur_discovery_api( $action, $args = array() ) {
	if ( in_array( $action, array( 'retraceur-plugin', 'retraceur-block', 'retraceur-theme' ), true ) ) {
		if ( ! isset( $args['per_page'] ) ) {
			$args['per_page'] = 10;
		}
	}

	/**
	 * Filters the Discovery API arguments.
	 *
	 * Important: An object MUST be returned to this filter.
	 *
	 * @since 4.0.0 Retraceur fork.
	 *
	 * @param array  $args   Discovery API arguments.
	 * @param string $action The type of information being requested from the Discovery API.
	 */
	$args = apply_filters( 'retraceur_discovery_api_args', $args, $action );

	/**
	 * Filters the response for the current Discovery API request.
	 *
	 * Returning a non-false value will effectively short-circuit the API request.
	 *
	 * @since 4.0.0 Retraceur fork.
	 *
	 * @param false|array $result The result object or array. Default false.
	 * @param string      $action The type of information being requested from the Discovery API.
	 * @param array       $args   Discovery API arguments.
	 */
	$res = apply_filters( 'retraceur_discovery_api', false, $action, $args );

	if ( false === $res ) {
		if ( 'retraceur-repository' === $action ) {
			if ( empty( $args['repository'] ) ) {
				return new WP_Error(
					'retraceur_discovery_missing_repository',
					__( 'Please provide the repository full name.' )
				);
			}

			$repository = sanitize_text_field( $args['repository'] );
			$cache_key  = 'retraceur_discovery_repo_' . md5( $repository );
			$cached     = get_transient( $cache_key );

			if ( false === $cached ) {
				// 1. Repository metadata.
				$repo_data = retraceur_discovery_request( '/repos/' . $repository );
				if ( is_wp_error( $repo_data ) ) {
					return $repo_data;
				}

				// 2. Manifest (retraceur/manifest.json).
				$manifest      = array();
				$manifest_data = retraceur_discovery_request( '/repos/' . $repository . '/contents/retraceur/manifest.json' );

				// Only a missing file means there is no manifest: other errors must not be cached.
				if ( is_wp_error( $manifest_data ) && 404 !== ( $manifest_data->get_error_data()['status'] ?? 0 ) ) {
					return $manifest_data;
				}

				if ( ! is_wp_error( $manifest_data ) && isset( $manifest_data['content'] ) ) {
					$decoded  = base64_decode( str_replace( "\n", '', $manifest_data['content'] ) );
					$manifest = json_decode( $decoded, true ) ?? array();
				}

				// 3. Latest release.
				$release      = array();
				$release_data = retraceur_discovery_request( '/repos/' . $repository . '/releases/latest' );

				// Same for releases: only a 404 means there is none.
				if ( is_wp_error( $release_data ) && 404 !== ( $release_data->get_error_data()['status'] ?? 0 ) ) {
					return $release_data;
				}

				if ( ! is_wp_error( $release_data ) ) {
					$release = $release_data;
				}

				$res = array(
					'repository' => $repo_data,
					'manifest'   => $manifest,
					'release'    => $release,
				);

				set_transient( $cache_key, $res, DAY_IN_SECONDS );
			} else {
				$res = $cached;
			}
		} elseif ( 'retraceur-changelog' === $action ) {
			if ( empty( $args['repository'] ) ) {
				return new WP_Error(
					'retraceur_discovery_missing_repository',
					__( 'Please provide the repository full name.' ),
					array( 'status' => 400 )
				);
			}

			$repository = sanitize_text_field( $args['repository'] );
			$cache_key  = 'retraceur_discovery_changelog_' . md5( $repository );
			$cached     = get_transient( $cache_key );

			if ( false !== $cached ) {
				return $cached;
			}

			$changelog = retraceur_discovery_request(
				'/repos/' . $repository . '/contents/CHANGELOG.md',
				array(
					'raw'     => true,
					'headers' => array(
						'Accept' => 'application/vnd.github.html+json',
					),
				)
			);

			$empty_changelog = new WP_Error(
				'retraceur_discovery_empty_changelog',
				__( 'The repository changelog is not available or empty.' ),
				array( 'status' => 404 )
			);

			if ( is_wp_error( $changelog ) ) {
				// 404 = pas de CHANGELOG.md, ce n'est pas une erreur fatale.
				if ( 404 === ( $changelog->get_error_data()['status'] ?? 0 ) ) {
					return $empty_changelog;
				}

				return $changelog;
			}

			if ( empty( $changelog ) ) {
				return $empty_changelog;
			}

			// No need to parse block attributes.
			remove_filter( 'pre_kses', 'wp_pre_kses_block_attributes', 10 );

			$allowed_tags = wp_kses_allowed_html( 'post' );
			unset( $allowed_tags['a'] );
			$changelog = wp_kses( $changelog, $allowed_tags );

			// Remove potential changelog title.
			$changelog = preg_replace( '/<h1[^>]*>.*?<\/h1>/is', '', $changelog, 1 );

			// Resume the block attributes filter.
			add_filter( 'pre_kses', 'wp_pre_kses_block_attributes', 10, 3 );

			set_transient( $cache_key, $changelog, DAY_IN_SECONDS );

			return $changelog;
		} else {
			$api_args      = $args;
			$api_args['q'] = 'topic:' . $action;

			// Remove unused argument.
			unset( $api_args['browse'], $api_args['context'] );

			// Sanitize search inputs.
			if ( isset( $api_args['search'] ) && $api_args['search'] ) {
				$api_args['q'] .= ' ' . sanitize_text_field( $api_args['search'] ) . ' in:name,description';
			} else {
				unset( $api_args['search'] );
			}

			// Sanitize sort & order.
			if ( isset( $api_args['sort'] ) && isset( $api_args['order'] ) ) {
				if ( ! in_array( $api_args['sort'], array( 'updated', 'stars' ), true ) || ! in_array( $api_args['order'], array( 'desc', 'asc' ), true ) ) {
					unset( $api_args['sort'], $api_args['order'] );
				}
			}

			$cache_key       = 'retraceur_discovery_api_' . md5( serialize( $api_args ) );
			$cached_response = get_transient( $cache_key );

			if ( false === $cached_response ) {
				$res = retraceur_discovery_request( '/search/repositories?' . http_build_query( $api_args ) );

				if ( ! is_wp_error( $res ) ) {
					set_transient( $cache_key, $res, DAY_IN_SECONDS );
				}
			} else {
				$res = $cached_response;
			}
		}
	} elseif ( ! is_wp_error( $res ) ) {
		$res['external'] = true;
	}

	/**
	 * Filters the Discovery API response results.
	 *
	 * @since 3.0.0 Retraceur fork.
	 *
	 * @param array|WP_Error $res    Response object or WP_Error.
	 * @param string         $action The type of information being requested from the Discovery API.
	 * @param array          $args   Discovery API arguments.
	 */
	return apply_filters( 'retraceur_discovery_api_result', $res, $action, $args );
}

/**
 * Attempts to resolve a Plugin or Theme item's GitHub full name (owner/repo) from
 * its main file headers.
 *
 * Headers are checked in this order of reliability:
 * 1. `GitHub Plugin URI`|`GitHub Theme URI` — explicit, authoritative.
 * 2. `Plugin URI`|`Theme URI` — used if it points to github.com.
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin.php.
 *
 * @param array $item_data Plugin or Theme data.
 * @return string The GitHub full name (owner/repo), or empty string if unresolved.
 */
function retraceur_discovery_resolve_full_name( $item_data ) {
	$full_name = '';

	$parse_github_url = function ( $url ) {
		if ( ! $url || ! str_contains( $url, 'github.com' ) ) {
			return '';
		}

		$path  = trim( wp_parse_url( $url, PHP_URL_PATH ) ?? '', '/' );
		$parts = explode( '/', $path );

		return count( $parts ) >= 2 ? $parts[0] . '/' . $parts[1] : '';
	};

	foreach ( array( 'GitHubPluginURI', 'PluginURI', 'GitHubThemeURI', 'ThemeURI' ) as $header ) {
		if ( empty( $item_data[ $header ] ) ) {
			continue;
		}

		$full_name = $parse_github_url( $item_data[ $header ] );

		if ( $full_name ) {
			break;
		}
	}

	return $full_name;
}

/**
 * Builds a map of GitHub full names to installed plugin files,
 * based on resolved headers from all installed plugins.
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin.php.
 *                              Added `$installed_third_parties` parameter to allow for
 *                              looping inside installed plugins or themes.
 *                              Added `$item_type` parameter to specify the type of items to loop through.
 *
 * @param array[] $installed_third_parties The list of installed third-party plugins or themes to loop through.
 * @param string  $item_type               Optional. The type of items to loop through. Default 'plugins'.
 * @return array Map of full_name => plugin file (plugins) or stylesheet (themes).
 */
function retraceur_discovery_get_installed_map( $installed_third_parties, $item_type = 'plugins' ) {
	$cache_key = 'retraceur_discovery_installed_map';
	$cached    = get_transient( $cache_key );

	if ( ! is_array( $cached ) ) {
		$cached = array();
	}

	// isset() is true for an empty map, so an empty result is cached too.
	if ( isset( $cached[ $item_type ] ) ) {
		return $cached[ $item_type ];
	}

	$map = array();

	foreach ( $installed_third_parties as $item_file => $item_data ) {
		$full_name = retraceur_discovery_resolve_full_name( $item_data );

		if ( $full_name ) {
			$map[ strtolower( $full_name ) ] = $item_file;
		}
	}

	$cached[ $item_type ] = $map;
	set_transient( $cache_key, $cached, 5 * MINUTE_IN_SECONDS );

	return $map;
}

/**
 * Cleans the Plugin Releases and Discovery cache.
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin.php.
 *
 * @param string $full_name The plugin full name (owner/repo).
 */
function retraceur_discovery_clean_cache( $full_name ) {
	if ( ! $full_name ) {
		return;
	}

	// Clean the repository and changelog Discovery caches.
	$discovery_cache_suffix = md5( $full_name );

	delete_transient( 'retraceur_discovery_repo_' . $discovery_cache_suffix );
	delete_transient( 'retraceur_discovery_changelog_' . $discovery_cache_suffix );

	/*
	 * Clean the releases feed cache, letting SimplePie resolve its own
	 * cache key rather than guessing its internal format, which may
	 * vary across SimplePie/WP versions.
	 */
	require_once ABSPATH . WPINC . '/class-simplepie.php';
	require_once ABSPATH . WPINC . '/class-wp-feed-cache-transient.php';

	$releases_url   = 'https://github.com/' . $full_name . '/releases.atom';
	$feed           = new SimplePie\SimplePie();
	$cache_filename = $feed->get_cache_filename( $releases_url );

	$cache = new WP_Feed_Cache_Transient( '', $cache_filename, SimplePie\Cache\Base::TYPE_FEED );
	$cache->unlink();
}

/**
 * Invalidates the discovery installed map cache.
 *
 * @since 4.0.0 Retraceur fork.
 * @since 5.0.0 Retraceur fork. Moved from wp-admin/includes/plugin.php.
 */
function retraceur_discovery_flush_installed_map() {
	delete_transient( 'retraceur_discovery_installed_map' );
}
add_action( 'upgrader_process_complete', 'retraceur_discovery_flush_installed_map' );

/**
 * Checks whether a string is a valid repository full name (owner/repo).
 *
 * It follows the `name` pattern of the manifest schema and rejects path segments made
 * only of dots, as a full name is used to build the discovery provider request paths.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param mixed $full_name The value to check.
 * @return bool True if the value is a valid repository full name, false otherwise.
 */
function retraceur_discovery_is_valid_full_name( $full_name ) {
	if ( ! is_string( $full_name ) || ! preg_match( '/^[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+$/D', $full_name ) ) {
		return false;
	}

	foreach ( explode( '/', $full_name ) as $part ) {
		if ( '' === trim( $part, '.' ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Sanitizes the dependencies declared in a `retraceur/manifest.json` file.
 *
 * Invalid entries are ignored, and so are never resolved nor installed. Only a theme can
 * depend on a theme (its parent), and a theme can only have one parent.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param mixed  $dependencies  The `requires.dependencies` value of the manifest.
 * @param string $manifest_type Optional. The type of the manifest the dependencies belong to.
 *                              Default empty string.
 * @return array[] {
 *     The list of sanitized dependencies.
 *
 *     @type string $type    The dependency type. Accepts 'plugin', 'block' or 'theme'.
 *     @type string $repo    The dependency repository full name (owner/repo).
 *     @type string $version The dependency version constraint. Default '*'.
 * }
 */
function retraceur_discovery_sanitize_dependencies( $dependencies, $manifest_type = '' ) {
	$sanitized = array();

	if ( ! is_array( $dependencies ) ) {
		return $sanitized;
	}

	$has_parent_theme = false;

	foreach ( $dependencies as $dependency ) {
		if ( ! is_array( $dependency ) ) {
			continue;
		}

		$type = sanitize_text_field( $dependency['type'] ?? '' );
		$repo = sanitize_text_field( $dependency['repo'] ?? '' );

		if ( ! in_array( $type, array( 'plugin', 'block', 'theme' ), true ) || ! retraceur_discovery_is_valid_full_name( $repo ) ) {
			continue;
		}

		if ( 'theme' === $type ) {
			if ( 'theme' !== $manifest_type || $has_parent_theme ) {
				continue;
			}

			$has_parent_theme = true;
		}

		$version = sanitize_text_field( $dependency['version'] ?? '' );

		$sanitized[] = array(
			'type'    => $type,
			'repo'    => $repo,
			'version' => $version ? $version : '*',
		);
	}

	return $sanitized;
}

/**
 * Gets the installable package (the `<repo>.zip` asset) of a repository's release.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param string $full_name The repository full name (owner/repo).
 * @param array  $release   The GitHub release data.
 * @return string[] {
 *     The package data. Empty strings if the release has no matching asset.
 *
 *     @type string $download_url The package download URL.
 *     @type string $digest       The package digest, such as `sha256:abc123...`.
 * }
 */
function retraceur_discovery_get_release_asset( $full_name, $release ) {
	$package = array(
		'download_url' => '',
		'digest'       => '',
	);

	if ( ! is_array( $release ) || ! $release ) {
		return $package;
	}

	$parts = explode( '/', $full_name );
	$slug  = $parts[1] ?? '';

	foreach ( $release['assets'] ?? array() as $asset ) {
		if ( ( $asset['name'] ?? '' ) !== $slug . '.zip' ) {
			continue;
		}

		$package['download_url'] = isset( $asset['browser_download_url'] ) ? esc_url_raw( $asset['browser_download_url'] ) : '';
		$package['digest']       = isset( $asset['digest'] ) ? sanitize_text_field( $asset['digest'] ) : '';
		break;
	}

	return $package;
}

/**
 * Checks that a package URL is a release asset of the repository to install.
 *
 * Packages are only downloaded from the releases of the repository being installed, hosted on
 * github.com. Anything else (another host, another repository, credentials, a custom port or a
 * path traversal) is refused, whatever the digest provided with the URL.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param mixed  $download_url The package download URL.
 * @param string $full_name    The repository full name (owner/repo).
 * @return bool True if the URL is a release asset URL of the repository, false otherwise.
 */
function retraceur_discovery_is_valid_package_url( $download_url, $full_name ) {
	if ( ! is_string( $download_url ) || ! retraceur_discovery_is_valid_full_name( $full_name ) ) {
		return false;
	}

	$url = wp_parse_url( $download_url );

	if ( ! is_array( $url ) || 'https' !== ( $url['scheme'] ?? '' ) || 'github.com' !== strtolower( $url['host'] ?? '' ) ) {
		return false;
	}

	if ( isset( $url['user'] ) || isset( $url['pass'] ) || isset( $url['port'] ) ) {
		return false;
	}

	$path = strtolower( rawurldecode( $url['path'] ?? '' ) );
	$base = strtolower( '/' . $full_name . '/releases/download/' );

	if ( ! str_starts_with( $path, $base ) || strlen( $path ) === strlen( $base ) ) {
		return false;
	}

	// A path traversal could leave the repository's releases.
	if ( str_contains( $path, '\\' ) || in_array( '..', explode( '/', $path ), true ) ) {
		return false;
	}

	return true;
}

/**
 * Downloads a package and checks its integrity.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param string $download_url The package download URL.
 * @param string $digest       The expected package digest, formatted as `sha256:abc123...`.
 * @return string|WP_Error The path to the downloaded temporary file on success. The caller is
 *                         responsible for deleting it. A WP_Error object on failure.
 */
function retraceur_discovery_download_package( $download_url, $digest ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';

	if ( ! $digest ) {
		return new WP_Error(
			'rest_retraceur_discovery_required_param',
			__( 'Please provide the repository’s asset digest.' ),
			array( 'status' => 400 )
		);
	}

	// Validate the GitHub hash format "sha256:abc123...".
	if ( ! str_starts_with( $digest, 'sha256:' ) ) {
		return new WP_Error(
			'retraceur_install_invalid_digest',
			__( 'Invalid digest format. Expected sha256:...' ),
			array( 'status' => 422 )
		);
	}

	// Set the hash to check against.
	$expected_hash = substr( $digest, strlen( 'sha256:' ) );

	// Download the repository asset.
	$temp_file = download_url( $download_url );

	if ( is_wp_error( $temp_file ) ) {
		$temp_file->add_data( array( 'status' => 500 ) );
		return $temp_file;
	}

	// Checks package's integrity.
	$actual_hash = hash_file( 'sha256', $temp_file );

	if ( false === $actual_hash || ! hash_equals( $expected_hash, $actual_hash ) ) {
		@unlink( $temp_file );
		return new WP_Error(
			'retraceur_install_digest_mismatch',
			__( 'The downloaded file digest does not match. Installation aborted.' ),
			array( 'status' => 422 )
		);
	}

	return $temp_file;
}

/**
 * Resolves the installable package of a repository from its latest release.
 *
 * The returned object has the properties the upgrader skins rely on (`name` and `version`),
 * so that it can be used where the WP.org Themes API response used to be.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param string $full_name The repository full name (owner/repo).
 * @param string $type      Optional. The expected type of the repository, as declared by its
 *                          manifest. Accepts 'plugin', 'block' or 'theme'. Default empty string
 *                          (the type is not checked).
 * @return object|WP_Error {
 *     The package data on success, a WP_Error object on failure.
 *
 *     @type string $slug          The repository name.
 *     @type string $name          The repository name, as the display name.
 *     @type string $full_name     The repository full name (owner/repo).
 *     @type string $version       The latest release version.
 *     @type string $download_link The package download URL.
 *     @type string $digest        The package digest, such as `sha256:abc123...`.
 *     @type array  $manifest      The repository manifest data.
 * }
 */
function retraceur_discovery_resolve_package( $full_name, $type = '' ) {
	if ( ! retraceur_discovery_is_valid_full_name( $full_name ) ) {
		return new WP_Error(
			'retraceur_discovery_invalid_repository',
			__( 'Invalid repository name. Expected format: owner/repo.' )
		);
	}

	$result = retraceur_discovery_api(
		'retraceur-repository',
		array(
			'repository' => $full_name,
		)
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$manifest = $result['manifest'] ?? array();

	if ( $type && ( $manifest['type'] ?? '' ) !== $type ) {
		return new WP_Error(
			'retraceur_discovery_type_mismatch',
			sprintf(
				/* translators: 1: Repository full name, 2: Expected repository type. */
				__( 'The repository %1$s is not a Retraceur %2$s.' ),
				$full_name,
				$type
			)
		);
	}

	$release = $result['release'] ?? array();

	if ( ! $release ) {
		return new WP_Error(
			'retraceur_discovery_no_release',
			__( 'The repository has no release.' )
		);
	}

	$package = retraceur_discovery_get_release_asset( $full_name, $release );

	// A package without digest cannot be checked, so it cannot be installed.
	if ( ! $package['download_url'] || ! $package['digest'] ) {
		return new WP_Error(
			'retraceur_discovery_no_package',
			__( 'The latest release does not provide a package that can be installed.' )
		);
	}

	$parts = explode( '/', $full_name );

	return (object) array(
		'slug'          => $parts[1],
		'name'          => wp_strip_all_tags( $result['repository']['name'] ?? $parts[1] ),
		'full_name'     => $full_name,
		'version'       => sanitize_text_field( $release['tag_name'] ?? '' ),
		'download_link' => $package['download_url'],
		'digest'        => $package['digest'],
		'manifest'      => $manifest,
	);
}

/**
 * Checks whether a version satisfies a version constraint.
 *
 * The constraint can be a bare version (treated as a minimum), a version prefixed with
 * `>=`, `<=`, `>`, `<` or `=`, a caret range (`^X.Y.Z`), or `*` (any version). A constraint
 * or a version that cannot be understood is never satisfied.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param string $version    The version to check. A leading `v` is ignored.
 * @param string $constraint The version constraint. An empty constraint accepts any version.
 * @return bool True if the version satisfies the constraint, false otherwise.
 */
function retraceur_discovery_version_satisfies( $version, $constraint ) {
	$version    = ltrim( trim( (string) $version ), 'vV' );
	$constraint = trim( (string) $constraint );
	$pattern    = '/^\d+(\.\d+)*([-+.]?[0-9A-Za-z.-]+)?$/D';

	// Pads the numeric part to 3 segments, as `version_compare()` considers 1.0 lower than 1.0.0.
	$normalize = static function ( $value ) {
		return preg_replace_callback(
			'/^\d+(\.\d+)*/',
			static function ( $matches ) {
				return implode( '.', array_pad( explode( '.', $matches[0] ), 3, '0' ) );
			},
			$value
		);
	};

	if ( '' === $constraint || '*' === $constraint ) {
		return true;
	}

	if ( ! preg_match( $pattern, $version ) ) {
		return false;
	}

	$version = $normalize( $version );

	if ( '^' === $constraint[0] ) {
		$minimum = ltrim( substr( $constraint, 1 ), 'vV' );

		if ( ! preg_match( $pattern, $minimum ) ) {
			return false;
		}

		$minimum = $normalize( $minimum );

		list( $major, $minor, $patch ) = array_map( 'intval', array_slice( array_pad( explode( '.', $minimum ), 3, 0 ), 0, 3 ) );

		if ( $major > 0 ) {
			$upper_bound = ( $major + 1 ) . '.0.0';
		} elseif ( $minor > 0 ) {
			$upper_bound = '0.' . ( $minor + 1 ) . '.0';
		} else {
			$upper_bound = '0.0.' . ( $patch + 1 );
		}

		return version_compare( $version, $minimum, '>=' ) && version_compare( $version, $upper_bound, '<' );
	}

	if ( ! preg_match( '/^(>=|<=|>|<|=)?\s*[vV]?(.+)$/', $constraint, $matches ) || ! preg_match( $pattern, $matches[2] ) ) {
		return false;
	}

	$operator = $matches[1] ? $matches[1] : '>=';

	return version_compare( $version, $normalize( $matches[2] ), $operator );
}

/**
 * Gets the parent theme dependency declared by the manifest of an installed theme.
 *
 * The `retraceur/` directory is not part of release packages, so the manifest is read from
 * the repository of the theme, which is found using its headers.
 *
 * @since 5.0.0 Retraceur fork.
 *
 * @param WP_Theme $theme The installed theme (a child theme).
 * @return array|WP_Error|null {
 *     The parent theme dependency, a WP_Error object if the repository could not be requested,
 *     or null if the theme has no repository or does not declare a parent.
 *
 *     @type string $type    The dependency type. Always 'theme'.
 *     @type string $repo    The parent theme repository full name (owner/repo).
 *     @type string $version The parent theme version constraint. Default '*'.
 * }
 */
function retraceur_discovery_get_parent_theme_dependency( $theme ) {
	$full_name = retraceur_discovery_resolve_full_name(
		array(
			'GitHubThemeURI' => $theme->get( 'GitHubThemeURI' ),
			'ThemeURI'       => $theme->get( 'ThemeURI' ),
		)
	);

	if ( ! retraceur_discovery_is_valid_full_name( $full_name ) ) {
		return null;
	}

	$result = retraceur_discovery_api(
		'retraceur-repository',
		array(
			'repository' => $full_name,
		)
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$manifest = $result['manifest'] ?? array();

	if ( 'theme' !== ( $manifest['type'] ?? '' ) ) {
		return null;
	}

	$dependencies = retraceur_discovery_sanitize_dependencies( $manifest['requires']['dependencies'] ?? array(), 'theme' );

	foreach ( $dependencies as $dependency ) {
		if ( 'theme' === $dependency['type'] ) {
			return $dependency;
		}
	}

	return null;
}
