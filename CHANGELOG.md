# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).


## [Unreleased]


## [5.0.0-RC1] - 2026-12-28

### Added

- Support the `Tested up to Retraceur` header (`TestedR` key) for installed plugins, blocks and themes, including uploaded theme packages. See [#347](https://github.com/retraceur/coeur/issues/347).
  - Add `retraceur_get_tested_gap()` and `retraceur_has_tested_update()` to compare the tested version with the running one. See [#350](https://github.com/retraceur/coeur/issues/350).
- Warn about installed plugins, blocks and themes which were last tested with an earlier major version of Retraceur, in the Plugins, Blocks and Themes screens. The warning mentions when a tested update is available. See [#351](https://github.com/retraceur/coeur/issues/351).
- Display the same warning when uploading a plugin, a block or a theme, and add the `Tested up to Retraceur` row to the table comparing the installed and the uploaded versions. See [#354](https://github.com/retraceur/coeur/issues/354).
- Add a `tested_version` Site Health test listing the projects which were last tested with an earlier minor or major version of Retraceur. See [#346](https://github.com/retraceur/coeur/issues/346) and [#358](https://github.com/retraceur/coeur/issues/358).
  - Add `WP_Site_Health::populate_tested_version_data()`.
- Discovery API: show the Retraceur version tested by the latest release. See [#341](https://github.com/retraceur/coeur/issues/341).
  - Add the `tested_retraceur` property to the single repository REST response and the `getRepositoryTested()` selector to the Discovery store.
  - Display a warning in the installation modal and the details tab when this version is lower than the running one.
- Add `retraceur_is_theme_deletion_protected()`.
- Themes screen: add the "Adding Themes" and "Theme updates" help tabs. See [#360](https://github.com/retraceur/coeur/issues/360).

### Changed

- Point, the built-in default theme, can no longer be deleted.
- Use the `Tested up to Retraceur` header instead of `Up to Retraceur` in Point's theme. See [#349](https://github.com/retraceur/coeur/issues/349).
- `retraceur_get_release_header()` now supports the Markdown release notes of the GitHub REST API, as well as the HTML ones of the `releases.atom` feed. See [#341](https://github.com/retraceur/coeur/issues/341).
- Update the Admin about page for 5.0.0. Props @DAnn2012. See [#344](https://github.com/retraceur/coeur/issues/344).
- Use "Installed Themes" in the Admin menu, as for plugins and blocks.
- Update the `.pot` files, adjust some translatable strings and fix some translators warnings.
- Bug fixes
  * Themes: a child theme whose parent theme is missing can no longer be activated, and an explicit error message is displayed.
  * Themes: use the `retraceur/manifest.json` file provided by the remote GitHub repository to resolve the parent theme. There was no guarantee this manifest was available from the downloaded package. See [#365](https://github.com/retraceur/coeur/pull/365)
  * Discovery REST API: do not return an activation URL for a theme which cannot be activated.
  * Themes screen: remove a duplicated item from the help overview. See [#360](https://github.com/retraceur/coeur/issues/360).
  * Plugins: improve the way compatibility notices are displayed into the Plugins or Blocks list. See [#364](https://github.com/retraceur/coeur/pull/364)


## [5.0.0-beta2] - 2026-12-21

### Added

- Update API: expose the Retraceur version tested by a release’s author. See [#231](https://github.com/retraceur/coeur/issues/231).

### Changed

- Make the Discovery UI installed badge stand out more. See [#338](https://github.com/retraceur/coeur/issues/338).


## [5.0.0-beta1] - 2026-12-15

### Added

- Introduce theme support in the Discovery & Update APIs: themes hosted on GitHub.com and tagged with the `retraceur-theme` topic can now be discovered, installed and updated like blocks and plugins. See [#277](https://github.com/retraceur/coeur/issues/277), [#289](https://github.com/retraceur/coeur/pull/289), [#290](https://github.com/retraceur/coeur/pull/290), [#320](https://github.com/retraceur/coeur/pull/320) and [#331](https://github.com/retraceur/coeur/pull/331).
  - Add the `GitHub Theme URI` theme header, used to safely resolve the theme's GitHub full name.
  - Add `WP_Theme::get_data()` and `retraceur_get_themes_data()` to expose the sanitized headers of installed themes and whether they are block themes.
  - Discovery REST API: add the `type` argument (`plugin`, `block` or `theme`, defaulting to `plugin`) to the repository, releases, changelog and install routes, add `get_repository_types()` (filterable with `retraceur_discovery_repository_types`) and a dedicated permission callback on the install route, which also requires the capability to activate what gets installed.
  - Discovery UI: list, inspect and install themes from `wp-admin/theme-install.php`, now powered by the React application. The `pluginType` setting is renamed `repositoryType`.
  - Update API: check GitHub releases for installed themes and store the results in the `update_themes` site transient. Drafts and pre-releases are ignored, and the existing scheduled check and cache are reused. Theme updates are listed in `wp-admin/update-core.php`.
  - Share the release logic between plugins, blocks and themes with `retraceur_get_latest_stable_release()`, `retraceur_get_repository_update()`, `retraceur_get_release_details_link()` and `retraceur_get_update_compatibility()`. Plugin updates requiring a newer Retraceur or WP version can no longer be selected.
- Add dependencies support to the Discovery API. A dependency is now an object (`type`, `repo`, `version`) declared in the `requires.dependencies` property of the `retraceur/manifest.json` file. See [#326](https://github.com/retraceur/coeur/issues/326).
  - The parent theme of a child theme is installed from the dependency declared by the child theme's manifest instead of the WP.org Themes API. A parent theme is never guessed from the `Template` header, and its package digest is always checked.
  - Add `retraceur_discovery_is_valid_full_name()`, `retraceur_discovery_sanitize_dependencies()`, `retraceur_discovery_get_release_asset()`, `retraceur_discovery_download_package()`, `retraceur_discovery_resolve_package()`, `retraceur_discovery_get_parent_theme_dependency()` and `retraceur_discovery_version_satisfies()`.
- Add a "default Open Graph image" setting (`default_opengraph_image`) to the Site Editor's Design > Identity panel, next to the site logo and the site icon. See [#298](https://github.com/retraceur/coeur/issues/298).
- Add a Site Health test to separate Blocks from Plugins. See [#249](https://github.com/retraceur/coeur/issues/249).
- Add the Retraceur specific PHPCS rules (see [retraceur/php-coding-standards](https://github.com/retraceur/php-coding-standards)) and a GitHub Action to check the PHP coding standards of Pull Requests. See [#291](https://github.com/retraceur/coeur/issues/291).
- Add `bin/phpunit.mjs` and the `phpunit`, `phpunit:install-db`, `phpunit:update` and `phpunit:pin` npm scripts to run the unit tests of [retraceur/phpunit-testcases](https://github.com/retraceur/phpunit-testcases) without Composer. The PHPUnit phar is downloaded into `/.phpunit` and checked against a pinned SHA-256 digest. PHPUnit 12 requires PHP 8.3 or later.
- Cherry pick 344 commits from the WP 7.1-branch, see [#252](https://github.com/retraceur/coeur/issues/252). Retraceur code is now synchronized with WP 7.1.5.
- Update the "Éditeur" (Gutenberg fork) JavaScript packages and styles according to the `wp/7.1` branch, and cherry pick 17 WP 7.1 commits to refresh the server side code of `wp-includes/blocks`. See [#252](https://github.com/retraceur/coeur/issues/252) and [#276](https://github.com/retraceur/coeur/issues/276).

### Changed

- **Raise the minimum required PHP version to 8.3** (recommended version: 8.3.37), as the PHPUnit 12 based unit tests need it. Make sure your hosting environment runs PHP 8.3 or later before upgrading.
- Retraceur now only supports block themes. See [#277](https://github.com/retraceur/coeur/issues/277).
  - `Theme_Upgrader::check_block_theme()` refuses to install or upload a theme package which has neither a `templates/index.html` nor a `block-templates/index.html` file. Child themes are not checked, their parent is, and updates are not concerned.
  - `retraceur_theme_can_be_activated()` refuses (403) the activation of a classic theme from `wp-admin/themes.php`, where the "Activate" buttons are replaced by "Cannot Activate".
- Themes administration. See [#277](https://github.com/retraceur/coeur/issues/277), [#324](https://github.com/retraceur/coeur/pull/324) and [#332](https://github.com/retraceur/coeur/pull/332).
  - Move the theme upload UI from `wp-admin/theme-install.php` to `wp-admin/themes.php`, behind an "Upload Theme" button.
  - Share the script toggling the upload form between the Plugins and the Themes screens: `plugin-install.js` is replaced by `zip-install.js` (the `plugin-install` handle is kept as a deprecated alias).
  - Themes are now updated from `wp-admin/update-core.php` only: remove the update count bubble from the "Themes" submenu, as well as the "New version available" and "Update Incompatible" notices from `wp-admin/themes.php`. The total of the "Updates" bubble still includes the themes.
  - Delete themes from the theme overlay by following the delete link after a confirmation, instead of using Ajax.
  - The `install-theme` action of `wp-admin/update.php` now takes a `repository` (`owner/repo`) parameter instead of a WordPress.org slug.
  - The "Install Parent Theme" button of a broken child theme is displayed when its manifest declares a parent, without requesting the discovery provider on screen load. A new `parent_theme_mismatch` message is displayed when the installed parent doesn't match the `Template` header.
- Discovery API: move the request functions, the installed map & cache functions to the new `wp-admin/includes/discovery.php` file so that the API is no longer tied to plugins. See [#277](https://github.com/retraceur/coeur/issues/277), [#281](https://github.com/retraceur/coeur/pull/281) and [#285](https://github.com/retraceur/coeur/pull/285).
  - `retraceur_discovery_get_installed_map()` now receives the list of installed items and their type.
  - `discovery.php` is loaded on all Administration screens so that the `upgrader_process_complete` hook is always registered.
- Plugins screen: the upload wrapper is only output for users who can `upload_plugins`, and the `install_plugins_pre_upload` and `install_blocks_pre_upload` actions are now fired inside this wrapper, right before the form.
- `install_themes_feature_list()` no longer calls `themes_api()` nor uses the `wporg_theme_feature_list` transient: it returns `get_theme_feature_list()`.
- Improve the Plugins & Blocks Admin error codes, and remove the `$api` usage which is no longer instantiated.
- Block Admin screen: use the block terminology in all feedbacks (item links, admin notices, table row compatibility notices). See [#254](https://github.com/retraceur/coeur/issues/254).
- Post Content block: style the post password form input with neutral, theme-agnostic styles that themes can override without `!important`. The Point theme aligns the input with its button styles. See [#312](https://github.com/retraceur/coeur/issues/312).
- Improve the display of OpenMojis.
- Rename the default icon collection of the editor to "Retraceur".
- Use Node.js modules instead of shell scripts and manual steps to build the project. See [#257](https://github.com/retraceur/coeur/issues/257) and [#259](https://github.com/retraceur/coeur/issues/259).
  - Generate the JavaScript POT files.
  - Move the Retraceur package assets (`./tools/move-pkg-assets.mjs` replaces `./tools/update-admin-assets.sh`) and deal with minified `admin/css` styles.
- Update `@wordpress/scripts` dependency to v34.0.0.
- Update `.gitignore` to ignore the upgrade folders (`/wp-content/upgrade/` and `/wp-content/upgrade-temp-backup/`), custom themes, `/wp-content/fonts`, `/wp-content/bacasable-emails.json`, `/phpunit-testcases` and `/.phpunit`. Exclude the bacÀsable database from PHPCS checks.
- Security (backport of WP 7.0.3, 7.0.4, 7.1.1, 7.1.2, 7.1.3, 7.1.4 and 7.1.5 security fixes). Props to the WP security team and all contributors involved in identifying, reporting, and fixing these vulnerabilities. **Upgrade is strongly recommended**. See [#252](https://github.com/retraceur/coeur/issues/252), [#263](https://github.com/retraceur/coeur/issues/263) and [#267](https://github.com/retraceur/coeur/issues/267).
  - Interactivity API: `wp_interactivity_data_wp_context()` now escapes the store namespace.
  - REST API: a term search resolving to no taxonomy no longer returns terms.
  - REST API: `wp_is_json_media_type()` now escapes a hyphen in its regular expression.
  - REST API: only serve `rest_route` requests outside of the admin.
  - REST API: restrict post and template author assignment to site members.
  - Meta API: `WP_Meta_Query` now validates its `relation` argument.
  - Query: use prepared statements for more `WP_Query` clauses.
  - Shortcodes: prevent attribute escape sequences from forming HTML.
  - Embeds: only embed handlers can return scripts from the oEmbed proxy.
  - Editor: apply the Gutenberg `wp/7.1` security fixes to the `block-library` and `core-data` packages.
- Security (Retraceur hardening).
  - Discovery REST install endpoint: only download packages which are release assets of the requested repository on github.com (`retraceur_discovery_is_valid_package_url()`). Another host, another repository, credentials, a custom port or a path traversal are refused with a 422 error, whatever the digest provided with the URL.
  - Discovery API: validate `owner/repo` names (dot-only segments are rejected) and sanitize third party manifest dependencies, ignoring invalid entries so they are never resolved.
  - Discovery API: package downloads shared by dependencies cannot bypass the SHA-256 integrity check, and a `false` result from `hash_file()` is handled as a digest mismatch instead of causing a TypeError.
  - Open Graph API: do not expose the excerpt, the content or the featured image of a password protected or non publicly viewable post in meta tags, falling back to the site defaults. The description is now built with `do_blocks()` rather than the whole `the_content` filter chain. See [#311](https://github.com/retraceur/coeur/issues/311).
- Bug fixes
  * Discovery API: the provider's error message (e.g. rate limit) is displayed again, as `$body` was read before being defined. See [#278](https://github.com/retraceur/coeur/issues/278).
  * Discovery API: add the missing schema for the Discovery Install REST API route. See [#322](https://github.com/retraceur/coeur/pull/322).
  * Discovery UI: fix `useSelect` unstable reference warnings by returning a shared empty array and memoizing selectors that build new objects. See [#265](https://github.com/retraceur/coeur/issues/265).
  * Blocks Admin: single row Delete links now use the list table's own nonce suffix instead of the hard-coded `bulk-plugins` one. See [#286](https://github.com/retraceur/coeur/issues/286).
  * General Settings: the site address description is displayed again (missing echo). Props @DAnn2012. See [#273](https://github.com/retraceur/coeur/pull/273).
  * Open Graph: the option storing the default image was misspelled `default_ogengraph_image`. It is now `default_opengraph_image`, the stored attachment ID is migrated and `$wp_db_version` is bumped to `20261114`. See [#269](https://github.com/retraceur/coeur/issues/269).
  * Open Graph: avoid using `null` inside `add_query_arg()`, using `get_pagenum_link()` to build the URL of paginated content listings. See [#306](https://github.com/retraceur/coeur/pull/306) and [#307](https://github.com/retraceur/coeur/issues/307).
  * PHP 8.5: `add_query_arg()` no longer triggers the "Using null as an array offset is deprecated" notice. See [#305](https://github.com/retraceur/coeur/issues/305).
  * Admin bar: improve the login tooltip positioning. See [#297](https://github.com/retraceur/coeur/issues/297).
  * Use `esc_html_e()` instead of `echo esc_html__()`. See [#274](https://github.com/retraceur/coeur/issues/274).
  * Remove potential warnings in `wp-includes/class-wp-query.php`.
  * Fix `installImporterError()` using `console.log()` instead of `console.warn()`.
- Fix the PHPCS errors and warnings of the `wp-admin` and `wp-includes` files. See [#294](https://github.com/retraceur/coeur/issues/294) and [#299](https://github.com/retraceur/coeur/issues/299).
- Rebuild the `core-data` and `edit-site` JavaScript packages to include the Open Graph image setting.

### Deprecated

- The Ajax plugin & block management features, see [#250](https://github.com/retraceur/coeur/issues/250):
  - `wp_ajax_delete_plugin()`.
  - `wp_ajax_activate_plugin()`.
  - `wp_ajax_update_plugin()`.
- The WP.org Themes API, see [#326](https://github.com/retraceur/coeur/issues/326):
  - `themes_api()`, which now only returns a `themes_api_disabled` error.
  - The `themes_api_args`, `themes_api` and `themes_api_result` filters.
- The former theme installer UI, see [#277](https://github.com/retraceur/coeur/issues/277) and [#324](https://github.com/retraceur/coeur/pull/324):
  - `install_theme_search_form()`.
  - `install_themes_dashboard()`.
  - `install_themes_upload()`.
  - `display_themes()`.
  - `install_theme_information()`.
  - `wp_ajax_query_themes()`.
  - `wp_ajax_install_theme()`.
  - `wp_ajax_update_theme()`.
  - `wp_ajax_delete_theme()`.
  - `WP_Theme_Install_List_Table` and `wp-admin/includes/theme-install.php`.
  - The legacy `install_themes_*` hooks and the `install_themes_tabs` filter.
  - The matching `wp.updates` and `wp.themes` JavaScript functions. The ones that used to send a request now return a rejected promise so that chained callbacks do not throw.
  - The `plugin-install` script handle, an alias of `zip-install`.
- The theme file editor Ajax action: `wp_ajax_edit_theme_plugin_file()`.
- Theme updates are now managed from `wp-admin/update-core.php`, see [#277](https://github.com/retraceur/coeur/issues/277):
  - `theme_update_available()`.
  - `get_theme_update_available()`, which now always returns `false`.
  - `wp_theme_update_rows()`.
  - `wp_theme_update_row()`, as well as its `in_theme_update_message-{$theme_key}` action.
  - `retraceur_get_plugin_update()`, replaced by `retraceur_get_repository_update()`.
- `wp-admin/includes/plugin-install.php`, which now only triggers `_deprecated_file()`, as well as `install_plugins_upload()` and `retraceur_block_upload()`, whose forms are printed directly in the Plugins screen.

### Removed

- Remove all the Ajax plugin management features. See [#250](https://github.com/retraceur/coeur/issues/250).
- Remove the multisite specific branches from `updates.js`, as multisite is not supported by Retraceur.
- Remove the remaining Comment styles from the Admin bar. See [#256](https://github.com/retraceur/coeur/issues/256).
- Remove the Plugin info & detail modal styles from the common ones. See [#262](https://github.com/retraceur/coeur/issues/262).
- Get rid of the remaining WP trademark occurrences, including inline comments, thanks to the Retraceur PHPCS specific rules. See [#291](https://github.com/retraceur/coeur/issues/291).


## [4.8.0] - TBD

### Changed

- Add missing schema for the Discovery Install REST API route. See [#322](https://github.com/retraceur/coeur/pull/322).


## [4.7.0] - 2026-11-18

### Changed

- Security (backport of WP 7.0.9). Props to the WP security team and all contributors involved in identifying, reporting, and fixing these vulnerabilities. **Upgrade is strongly recommended**.
  * Database: `WP_Query` now prepares the `menu_order`, `m`, `p`, `page_id`, `pagename` and post status conditions, as well as the feed `LIMIT` clause, instead of concatenating raw values into the SQL.
  * Database: `WP_Meta_Query` now sanitizes every `relation` value (including nested and first-order clauses) through the new `WP_Meta_Query::sanitize_relation()` method, preventing SQL injection through nested relation values.
  * Options: the `show_on_front` option is now sanitized, any value other than `page` being treated as `posts`.
  * Interactivity API: `wp_interactivity_data_wp_context()` now escapes the store namespace.
  * Shortcodes: `shortcode_parse_atts()` no longer lets hex or octal escapes decode to `<`, `>`, `"` or `'`, which are now output as character references.
  * oEmbed: `scripts` are removed from `/oembed/1.0/proxy` responses, including cached ones, as only embed handlers are meant to return them.
  * REST API: the Search endpoint no longer exposes private taxonomy terms when no taxonomy can be queried.
  * REST API: assigning an `author` to a post or a template now requires the user to be a member of the site (unless it is the current user or the existing author), preventing information disclosure.
  * REST API: `rest_api_loaded()` now ignores requests made from admin screens, which are never REST entry points.
  * Hardening: fix the malformed character range of the regular expression used by `wp_is_json_media_type()`, which broadened JSON media type matching.
  * Editor: remove the Imgur embed variation, whose server-side provider is already gone.
  * Editor: escape the file name when transforming a media block (Audio, Video, Image) into a File block.
  * Editor: `@wordpress/core-data` now rejects unsafe entity record keys (URL delimiters, control characters, dot segments, in their raw and percent-encoded forms) before building REST paths, in the save, delete, edit, fetch, autosave, revision and permission resolvers.
- Bug fixes
  * Blocks Admin: single row Delete links now use the list table's own nonce suffix instead of the hard-coded `bulk-plugins` one. See [#286](https://github.com/retraceur/coeur/issues/286) and [0108798](https://github.com/retraceur/coeur/commit/01087983fcf55a3a855ddb5a19140861690942fd).
  * Database: bump `$wp_db_version` to `20251023`, which was missed when 4.0.0 was released. It caused errors when updating from 4.0.0 to 5.0.0, as the routine altering some database indexes ran although it had already been applied. See [f5d6365](https://github.com/retraceur/coeur/commit/f5d63659b8b2443d9f37f0073c1e34f2d532268e).
- Rebuild the `block-library` and `core-data` JavaScript packages with the above changes.


## [4.6.0] - 2026-10-29

### Changed

- Security (backport of WP 7.0.8)
  - Users: escape the user login and display name in the admin screens (users list, profile editing, bulk deletion, Add User response) and in the admin bar
  - Privacy: harden email output escaping in the data export and erasure request list tables
  - Editor: only accept HTML whitespace in block delimiters, keeping the PHP and JavaScript block parsers consistent
  - Upgrade/Install: unpredictable working directory name, protective index.php in wp-content/upgrade, and wp-config.php is never copied during a core update
  - Interactivity API: limit bindings on object elements to global attributes, and harden directive processing and client-side navigation
  - KSES: strip Interactivity API bindings that target attributes whose values KSES restricts, in content saved by users who cannot post unfiltered HTML
  - Categories block: the dropdown label no longer goes through sprintf()
  - Image block: the lightbox button is now inserted with the HTML API
  - Post Navigation Link block: custom labels are now sanitized
- Bug fixes
  - General Settings: the site address description is displayed again (missing echo). Props @DAnn2012. See [#273](https://github.com/retraceur/coeur/pull/273).
  - Discovery API: the provider’s error message (e.g. rate limit) is displayed again, as $body was read before being defined. See [#278](https://github.com/retraceur/coeur/issues/278).


## [4.5.0] - 2026-10-06

### Changed

- Backports WP 7.0.7 Security fixes. Props to the WP security team and all contributors involved in identifying, reporting, and fixing this vulnerability. **Upgrade is strongly recommended**.
- Backports WP 7.1.3 bug fixes:
	- Test for DOMDocument before checking embedded alt text.
	- Update the ReverbNation oEmbed endpoint
	- Remove someecards.com as an oEmbed provider


## [4.4.0] - 2026-09-23

### Changed

- Backports WP 7.0.6 Security fix: No functional changes have been introduced in Retraceur itself. This maintenance release focuses exclusively on keeping the project aligned with the latest upstream security updates while preserving its own direction. Props to the WP security team and all contributors involved in identifying, reporting, and fixing this vulnerability. **Upgrade is strongly recommended**.


## [4.3.0] - 2026-09-18

### Changed

- Backports WP 7.0.5 Security fixes: No functional changes have been introduced in Retraceur itself. This maintenance release focuses exclusively on keeping the project aligned with the latest upstream security updates while preserving its own direction. Props to the WP security team and all contributors involved in identifying, reporting, and fixing these vulnerabilities. **Upgrade is strongly recommended**.


## [4.2.0] - 2026-08-13

### Changed

- Backports WP 7.0.4 Security fixes: No functional changes have been introduced in Retraceur itself. This maintenance release focuses exclusively on keeping the project aligned with the latest upstream security updates while preserving its own direction. Props to the WP security team and all contributors involved in identifying, reporting, and fixing these vulnerabilities. **Upgrade is strongly recommended**.


## [4.1.0] - 2026-08-06

### Changed

- Backports WP 7.0.3 Security fixes: No functional changes have been introduced in Retraceur itself. This maintenance release focuses exclusively on keeping the project aligned with the latest upstream security updates while preserving its own direction. Props to the WP security team and all contributors involved in identifying, reporting, and fixing these vulnerabilities. **Upgrade is strongly recommended**.


## [4.0.0] - 2026-08-04

### Added

- Site Admin menu of the Admin bar: include a link to reach Block administration. See [#227](https://github.com/retraceur/coeur/pull/227).
- Introduce the Discovery API: a minimalist, GitHub.com-based replacement for the WP.org Plugin Install API, see [#186](https://github.com/retraceur/coeur/pull/186) and [#30](https://github.com/retraceur/coeur/issues/30).
  - Consume the GitHub REST API to list Retraceur blocks and plugins, with transient caching of the responses.
  - Add the `retraceur_discovery_api()` and `retraceur_discovery_request()` helper functions.
  - Add the `/discover` and `/discover/repository` REST routes, the latter returning a single repository's details and its releases.
  - Make sure Discovery API transients/caches are cleaned when needed, see [#196](https://github.com/retraceur/coeur/issues/196).
- Introduce the Discovery UI: a new React application, built on top of the DataViews package, to browse and install blocks & plugins hosted on GitHub.com.
  - Add the repository installation feature, see [#187](https://github.com/retraceur/coeur/pull/187).
  - Redesign the repository detail modal and move the releases list into the `view-repository` action.
  - Add a Changelog tab to the repository detail modal, see [#189](https://github.com/retraceur/coeur/issues/189) and [#190](https://github.com/retraceur/coeur/pull/190).
  - Check Retraceur and PHP version requirements before installing a repository and disable the ones needing a higher version, see [#188](https://github.com/retraceur/coeur/issues/188) and [#191](https://github.com/retraceur/coeur/pull/191).
  - Hide the install action and highlight already installed repositories across the UI, see [#192](https://github.com/retraceur/coeur/issues/192).
  - Build the pagination out of the GitHub REST API results and store releases/repositories independently, see [#193](https://github.com/retraceur/coeur/issues/193), [#194](https://github.com/retraceur/coeur/pull/194) and [#195](https://github.com/retraceur/coeur/pull/195).
  - Reflect the installation state immediately after installing from the UI, see [#197](https://github.com/retraceur/coeur/pull/197).
  - Add activation and list links to the install confirmation modal, see [#211](https://github.com/retraceur/coeur/pull/211).
- Build the first iteration of the Retraceur Plugin/Block update API, based on GitHub releases instead of the WP.org update API, see [#201](https://github.com/retraceur/coeur/issues/201) and [#202](https://github.com/retraceur/coeur/pull/202).
  - Custom updaters are checked first, Retraceur's one is only used as a fallback.
  - Required Retraceur & PHP versions are included in `retraceur_get_plugin_update()`.
- Verify GitHub release asset checksums (SHA-256 digests) during `WP_Upgrader::download_package()` before the package reaches the installer, see [#206](https://github.com/retraceur/coeur/pull/206).
- Add an Icons API so that the `wp` icon can be replaced by the Retraceur one, see [#180](https://github.com/retraceur/coeur/pull/180).
- Add the `GitHub Plugin URI` plugin main file header tag.
- Include the `core/table-of-contents` block.
- Cherry pick 374 commits from the WP 7.0-branch, see [#171](https://github.com/retraceur/coeur/issues/171).
- Make sure Retraceur code is synchronized with WP 7.0.3-alpha-62793, including the WP 7.0.2 security & maintenance fixes.

### Changed

- Improve Plugin/Block and Updates administration pages' Help tabs & sidebars. See [#247](https://github.com/retraceur/coeur/pull/247).
- Admin/About: inform Administrators about the latest Retraceur changes. See [#238](https://github.com/retraceur/coeur/pull/238).
- Add a richer "No results" found to Discovery UI. See [#245](https://github.com/retraceur/coeur/pull/245).
- Upgrade/Install: Fix notice and wrong admin link when a block install fails. See [#244](https://github.com/retraceur/coeur/pull/244).
- Use the right bring back link after a Plugin/Block overwrite. See [#242](https://github.com/retraceur/coeur/pull/242).
- Remove the Update bulk action from Plugins list table. See [#240](https://github.com/retraceur/coeur/pull/240).
- Avoid warnings about `/* translators: */` comments. See [#228](https://github.com/retraceur/coeur/pull/228).
- Use more consistent text about some translatable strings. See [#229](https://github.com/retraceur/coeur/pull/229)
- Make sure the `$_bundled_files_to_refresh` global is rightly referenced within the `update_core()` function. See [#230](https://github.com/retraceur/coeur/pull/230).
- REST API: `WP_REST_URL_Details_Controller::get_description()` is now searching for `og:description` inside the `prorperty` meta attribute, instead of the `name` one.
- Discovery/Update APIs: Delete Discovery & Releases caches once a plugin/block is deleted. See [#237](https://github.com/retraceur/coeur/pull/237)
- Set the `WP_DEFAULT_THEME` constant to `point`, which has been Retraceur's default and only theme since 1.0.0, see [#220](https://github.com/retraceur/coeur/issues/220) and [#222](https://github.com/retraceur/coeur/pull/222).
- Refresh the bundled files that ship with cœur and have no external update source, making sure the Point theme is updated during each Retraceur upgrade, see [#221](https://github.com/retraceur/coeur/issues/221) and [#224](https://github.com/retraceur/coeur/pull/224).
- Update the `@wordpress` JavaScript packages according to the Gutenberg `wp/7.0` branch and apply the Retraceur customizations, see [#216](https://github.com/retraceur/coeur/pull/216).
  - Remove the `registerLegacyWidgetBlock` & `registerWidgetGroupBlock` calls from `@wordpress/edit-post` and `@wordpress/edit-site` so that these scripts no longer depend on `widgets`.
  - Add `@retraceur/discovery` to the `@wordpress/private-apis` consumers.
  - Fix the `@wordpress/interactivity` loading issue and the Icon library file paths.
- Update `@wordpress/scripts` dependency to v32.0.
- Update the Twemoji library to version `17.0.3`.
- Rename the "Add Plugins/Blocks" screens in favor of "Discover Plugins/Blocks".
- Move the plugin/block manual upload inside the installed Plugins/Blocks Admin screens, see [#204](https://github.com/retraceur/coeur/issues/204) and [#208](https://github.com/retraceur/coeur/pull/208).
- Simplify the `plugin-install` JavaScript, removing the jQuery and Thickbox dependencies, and stop loading it when it is not needed.
- Display active and inactive blocks separately from plugins in the Site Health information screen, see [#199](https://github.com/retraceur/coeur/issues/199) and [#207](https://github.com/retraceur/coeur/pull/207).
- Improve the Plugin/Block updates section of the `wp-admin/update-core.php` screen, see [#212](https://github.com/retraceur/coeur/pull/212).
- Restrict plugin/block updates to the Admin Update screen and remove the Plugins Admin menu updates bubble.
- Update the Retraceur Admin color scheme, see [#177](https://github.com/retraceur/coeur/pull/177).
- Improve the upload UI style inside the `media-new` Admin screen, see [#184](https://github.com/retraceur/coeur/issues/184) and [#185](https://github.com/retraceur/coeur/pull/185).
- Minify more `admin/css` & `includes/css` styles using the Webpack builder and refresh all minified assets for 4.0.0, see [#223](https://github.com/retraceur/coeur/pull/223).
- Fix a fatal error in the PclZip extraction fallback of the upgrader.
- Fix wrong right borders in the list table styles.
- Use the right Admin screen once an upgrade succeeded.
- Temporarily disable the Plugin Dependencies feature, which relied on the WP.org Plugin Install API. The dependency checks are turned off (a plugin declaring a `Requires Plugins` header can be activated) until the distant dependency is replaced by a GitHub.com-based mechanism. See [#205](https://github.com/retraceur/coeur/issues/205) and [#213](https://github.com/retraceur/coeur/pull/213).

### Deprecated

- The WP.org Plugin Install API, see [#198](https://github.com/retraceur/coeur/issues/198), [#200](https://github.com/retraceur/coeur/pull/200) and [#214](https://github.com/retraceur/coeur/pull/214):
  - `plugins_api()`.
  - `install_dashboard()`.
  - `install_popular_tags()`.
  - `install_search_form()`.
  - `install_plugin_information()`.
  - `install_plugin_install_status()`.
  - `display_plugins_table()`.
  - `wp_get_plugin_action_button()`.
  - `wp_ajax_install_plugin()`.
  - `wp_ajax_search_install_plugins()`.
  - `WP_Plugin_Install_List_Table`.
- The background/automatic updates feature, see [#203](https://github.com/retraceur/coeur/issues/203) and [#210](https://github.com/retraceur/coeur/pull/210):
  - `WP_Automatic_Updater`.
  - `Automatic_Upgrader_Skin`.
  - `WP_Site_Health_Auto_Updates`.
  - `wp_is_auto_update_enabled_for_type()`.
  - `wp_is_auto_update_forced_for_item()`.
  - `wp_get_auto_update_message()`.
  - `wp_theme_auto_update_setting_template()`.
  - `wp_ajax_toggle_auto_updates()`.
  - `wp_plugin_update_rows()`.
  - `wp_plugin_update_row()`.
- The WP.org-backed core checksum verification, see [#215](https://github.com/retraceur/coeur/pull/215):
  - `get_core_checksums()`.
  - `Core_Upgrader::check_files()`, as well as the `pre_check_md5` upgrade argument it relied on.
- The IXR API, only used by the XML-RPC API deprecated in Retraceur 1.0.0, see [#181](https://github.com/retraceur/coeur/pull/181):
  - `class-IXR.php` and all the `IXR_*` classes.
  - `WP_HTTP_IXR_Client`, which has been moved into the Reactions plugin, see [#182](https://github.com/retraceur/coeur/issues/182) and [#183](https://github.com/retraceur/coeur/pull/183).
- The WP Code Editor functions, see [#175](https://github.com/retraceur/coeur/issues/175):
  - `wp_enqueue_code_editor()`.
  - `wp_get_code_editor_settings()`.
  - `wp_custom_css_cb()`.
- The `widgets` dist JS & dist CSS assets.

### Removed

- Fully remove the WP Code Editor (CodeMirror), which was only used by the Customizer, the Widgets screens and the Plugin/Theme file editors — all removed in previous Retraceur versions. The `codemirror` directory is deleted during the 4.0.0 upgrade, see [#175](https://github.com/retraceur/coeur/issues/175) and [#176](https://github.com/retraceur/coeur/pull/176).
- Remove the `editor-buttons` styles, only used by the Classic Editor which is no more supported since Retraceur 1.0.0, see [#178](https://github.com/retraceur/coeur/issues/178) and [#179](https://github.com/retraceur/coeur/pull/179).
- Remove the Thickbox usage from the Plugins/Blocks list tables.
- Remove the plugin auto updates UI.


## [4.0.0-RC1] - 2026-08-03


## [4.0.0-beta3] - 2026-08-01


## [4.0.0-beta2] - 2026-07-28


## [4.0.0-beta1] - 2026-07-21


## [3.2.0] - 2026-07-18

### Changed

- Backports WP 6.9.5 Security fixes about:
  - a facilitated SQL injection vulnerability;
  - a REST API batch-route confusion and SQL injection issue leading to Remote Code Execution.


## [3.1.0] - 2026-03-14

### Changed

- Don't show the "Must-Use" and "Drop-ins" views when on the blocks list table, see [#166](https://github.com/retraceur/coeur/issues/166).
- Use Retraceur logo as post preview loader, see [#168](https://github.com/retraceur/coeur/issues/168).
- Disable Retraceur releases checksum site health checks, see [#169](https://github.com/retraceur/coeur/issues/169).
- Improve the Open Graph Image setting, making it more consistent compared to the Site Icon one. See [#172](https://github.com/retraceur/coeur/issues/172).
- Cherry pick 9 interesting WP 6.9 commits.


## [3.0.0] - 2026-03-01

### Added

- Cherry pick 548 commits from the WP 6.9-branch, see [#121](https://github.com/retraceur/coeur/issues/121).
- Introduce a Core Open Graph API for Retraceur, see [#144](https://github.com/retraceur/coeur/issues/144).
- Define a “Global Media Assets” section in Media settings, see [#149](https://github.com/retraceur/coeur/issues/149).

### Changed

- Make sure `undo-manager` package is not deleted during upgrade process, see [#160](https://github.com/retraceur/coeur/issues/160).
- Improve the "1 click update" logic, see [#161](https://github.com/retraceur/coeur/issues/161).
- Open Graph API: improve `og:description` prop when a single post/page is displayed, see [#164](https://github.com/retraceur/coeur/issues/164).
- Make sure latest posts widget only lists standard post formats, see [#133](https://github.com/retraceur/coeur/issues/133).
- Make sure `per_page` user setting is saved in Blocks Admin page, see [#127](https://github.com/retraceur/coeur/issues/127).
- Make sure the Edit posts Screen's post format dropdown uses the right slug, see [#123](https://github.com/retraceur/coeur/issues/123).

## [3.0.0-RC1] - 2026-02-28


## [3.0.0-beta1] - 2026-02-24


## [2.0.1] - 2025-10-01

### Changed

- Increase the specificity of capability checks for collections when the edit context is in use.


## [2.0.0] - 2025-09-21

### Added

- Cherry pick 346 commits from the WP 6.8-branch.
- Introduce a new Post Format Part block to manage contained blocks rendering, see [#1](https://github.com/retraceur/coeur/issues/1).
- Introduce a new Post Format Name block to replace post titles and inform about the post format, see [#1](https://github.com/retraceur/coeur/issues/1).
- Introduce a new Admin screen to let Administrators easily customize Post Format names, description and slugs, see [#1](https://github.com/retraceur/coeur/issues/1).
- Add PayPal to the social links block, see [#87](https://github.com/retraceur/coeur/issues/87).
- Build the Retraceur Coeur update API, see [9201dc8](https://github.com/retraceur/coeur/commit/9201dc8543f431177dc12be286752911ef2e3c96)

### Changed

- Improve the `_doing_it_wrong()` function making sure the custom message if specified is actually used, see [#62](https://github.com/retraceur/coeur/issues/62).
- Use a WP Gutenberg fork to build modern editors, see [#61](https://github.com/retraceur/coeur/issues/61).
- Completely revamp the Post Format feature, see [#1](https://github.com/retraceur/coeur/issues/1).
- Improve the way the Theme detail overlay is appearing, see [#65](https://github.com/retraceur/coeur/issues/65).
- Exclude the Post Format taxonomy from the `WP_REST_Term_Search_Handler` controller, see [#1](https://github.com/retraceur/coeur/issues/1).
- Disable the Editor's Post Title when creating/editing a Post Format, see [#1](https://github.com/retraceur/coeur/issues/1).
- Update `@wordpress/scripts` dependency to v30.20.0.
- Make sure the "core/more" block is honored by the Site Editor, see [#103](https://github.com/retraceur/coeur/issues/103)
- Improve the `WP_Screen->set_help_sidebar()` method to better control its output, see [#107](https://github.com/retraceur/coeur/issues/107)
- Improve Blocks Admin screen help tabs content, see [#108](https://github.com/retraceur/coeur/issues/108)
- Improve the "Add Block" Admin screen help tab, see [#111](https://github.com/retraceur/coeur/issues/111)
- Add a link to docs for the "Add block" Admin screen, see [#113](https://github.com/retraceur/coeur/issues/113)
- Avoid using placeholders in Block/Plugin screen help tabs l10n, see [#118](https://github.com/retraceur/coeur/issues/118)
- Do not include the "cb" column in the Post Formats list table, see [#122](https://github.com/retraceur/coeur/issues/122)

### Deprecated

- `wp_add_editor_classic_theme_styles()`.
- `_post_format_request()`.
- `wp_version_check()`.
- `wp_maybe_auto_update()`.
- `list_core_update()`.
- `core_auto_updates_settings()`.
- `do_dismiss_core_update()`.
- `do_undismiss_core_update()`.
- `_preload_old_requests_classes_and_interfaces()`.
- `get_core_updates()`.
- `find_core_auto_update()`.
- `dismiss_core_update()`.
- `undismiss_core_update()`.
- `find_core_update()`.
- `maintenance_nag()`.

### Removed

- Remove the SiteDiscussion panel from the Site Editor, see [#64](https://github.com/retraceur/coeur/issues/64).
- Take care of missed WP Trademark occurrences included in localized strings.
- Take care of missed WP Trademark occurrences included in inline comments, see [#72](https://github.com/retraceur/coeur/issues/72).
- Take care of missed WP Trademark (including Openverse) occurrences in Editor code, see [#69](https://github.com/retraceur/coeur/issues/69).
- Remove missed WP site's URL occurrences, see [#68](https://github.com/retraceur/coeur/issues/68).
- Disable experimental Blocks, see [#105](https://github.com/retraceur/coeur/issues/105)
- Remove the 1 click upgrade opt-in filter, see [#117](https://github.com/retraceur/coeur/issues/117)


## [2.0.0-RC1] - 2025-09-14


## [2.0.0-beta2] - 2025-09-06


## [2.0.0-beta1] - 2025-08-14


## [1.0.0] - 2025-04-21

### Added

- Add a new Administration file to perform Media edits.
- Add build workflow to internationalize the software.
- Add Uglify workflow to minify JavaScript files.
- Add Minify workflow to minify CSS files.
- Add a specific WP Admin color scheme for Retraceur and make it the default one.
- Add a new default Block Theme: « Point. ».
- Introduce a new registration workflow based on the `$wpdb-signups` DB table use.
- Add a way for Subscribers to freely delete their account.
- Add security policy, a privacy policy as well as contributing guidelines.
- Create a distinct Administration area to manage blocks and avoid mixing these with Plugins.
- Make sure Retraceur code is synchronized with WP 6.7.2-RC2-59782.
- Make sure Retraceur code is synchronized with WP 6.7.3-alpha-59977.
- Point theme: add an `author.html` and a `category.html` template.

### Changed

- Add information about Retraceur in the software license.
- All WP Graphics (logo, images, animations,...) were replaced by Retraceur ones.
- Replace Gravatar by Libravatar.
- Replace WP Emojis by OpenMujis.
- Improve the WP Admin Tools main screen to summarize the available tools.
- Improve point's theme header and footer display on small screens.
- Update credits to thank me & Retraceur best friends.
- Replace explanations about contributing to WP with the Retraceur ones.
- Replace WP release note with Retraceur one.
- Disable the `wp-admin/update-core.php` screen as well as all Automatic updates.
- Make admin messages consistent when upgrading/downgrading a block.
- Update @wordpress/scripts to version 30.12.0.
- Improve how plugin/theme version checks are performed.
- Use WP fork of rtlcss-webpack-plugin.
- Improve the way main Tools Admin menu/page are loaded.
- Allow contributor to delete their account.
- Set the contributor role as the Retraceur default role.
- Replace all "user" occurrences in translatable string by "contributor".
- Update @wordpress/scripts to version 30.15.0.
- Point theme: make sure to comply with Headings hierarchy.
- Point theme: improve font size typography.

### Deprecated

- `xmlrpc.php`.
- `wp-trackback.php`.
- `wp-signup.php`.
- `wp-mail.php`.
- `wp-links-opml.php`.
- `wp-comments-post.php`.
- `wp-activate.php`.
- `wp-admin/widgets.php`.
- `wp-admin/widgets-form.php`.
- `wp-admin/widgets-form-blocks.php`.
- `wp-admin/options-discussion.php`.
- `wp-admin/network.php` as well as ``wp-admin/network/*.php`.
- `wp-admin/nav-menus.php`.
- `wp-admin/ms-users.php`.
- `wp-admin/ms-upgrade-network.php`.
- `wp-admin/ms-themes.php`.
- `wp-admin/ms-sites.php`.
- `wp-admin/ms-options.php`.
- `wp-admin/ms-edit.php`.
- `wp-admin/ms-delete-site.php`.
- `wp-admin/ms-admin.php`.
- `wp-admin/moderation.php`.
- `wp-admin/moderation.php`.
- `wp-admin/link.php`.
- `wp-admin/link-parse-opml.php`.
- `wp-admin/link-manager.php`.
- `wp-admin/link-add.php`.
- `wp-admin/import.php`.
- `wp-admin/edit-form-comment.php`.
- `wp-admin/edit-comments.php`.
- `wp-admin/customize.php`.
- `wp-admin/comment.php`.
- `wp-admin/plugin-editor.php`.
- `wp-admin/theme-editor.php`.

### Removed

- WP Trademark references were all removed or replaced by `WP` or `Retraceur`.
- All Links having the following domains `wp.org`, `w.org` & `wordpress.org` were removed.
- Requests to WP Block, WP Pattern, WP Plugin, WP Theme directories as well as to the WP "Openverse" were neutralized.
- Remove The WP Customizer feature.
- Remove WP Legacy Widgets feature.
- Remove WP Post by email feature.
- Remove WP Link manager feature.
- Remove XML-RPC API.
- Remove Multisite feature.
- Remove WP Legacy Navigation Menus feature.
- Remove the WP-dot-org Plugin/Theme "favorites" integration.
- Remove the WP Comments / Trackbacks feature.
- Remove the WP legacy Classic Editor code.
- Remove all WP Twenty* default themes.
- Remove the embed & social link blocks related to WP.
- Remove the features to edit Plugin and Theme files.
- Remove no more used images.
- Remove missed customizer code.


## [1.0.0-RC3] - 2025-04-15


## [1.0.0-RC2] - 2025-03-16


## [1.0.0-RC1] - 2025-02-08


## [1.0.0-beta1] - 2025-01-14
