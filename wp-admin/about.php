<?php
/**
 * About This Version administration panel.
 *
 * @since 1.0.0 Retraceur fork.
 *
 * @package Retraceur
 * @subpackage Administration
 */

/** Retraceur Administration Bootstrap */
require_once __DIR__ . '/admin.php';

// Used in the HTML title tag.
/* translators: Page title of the About Retraceur page in the admin. */
$title = _x( 'About', 'page title' );

list( $display_version ) = explode( '-', retraceur_get_version() );

require_once ABSPATH . 'wp-admin/admin-header.php';
?>
	<div class="wrap about__container svg">

		<div class="about__header">
			<div class="about__header-title">
				<h1>
					<?php echo esc_html_x( 'About', 'About admin page before software logo' ); ?>
					<div class="retraceur-badge"></div>
				</h1>
			</div>
		</div>

		<nav class="about__header-navigation nav-tab-wrapper wp-clearfix" aria-label="<?php esc_attr_e( 'Secondary menu' ); ?>">
			<a href="about.php" class="nav-tab nav-tab-active" aria-current="page"><?php esc_html_e( 'What’s New' ); ?></a>
			<a href="credits.php" class="nav-tab"><?php esc_html_e( 'Credits' ); ?></a>
			<a href="freedoms.php" class="nav-tab"><?php esc_html_e( 'Freedoms' ); ?></a>
			<a href="privacy.php" class="nav-tab"><?php esc_html_e( 'Privacy' ); ?></a>
			<a href="contribute.php" class="nav-tab"><?php esc_html_e( 'Contributing' ); ?></a>
		</nav>

		<div class="about__section">
			<div class="column">
				<h2>
					<?php
					printf(
						/* translators: %s: Retraceur version. */
						__( 'Retraceur %s' ),
						$display_version
					);
					?>
				</h2>
				<p class="is-subheading">
					<?php esc_html_e( 'Thanks for making Retraceur your very own Personal Online Publication Hub.' ); ?>
				</p>
			</div>
		</div>

		<div class="about__section">
			<div class="column is-vertically-aligned-center">
				<h3><?php esc_html_e( 'Your personal presence on the Web keeps evolving.' ); ?></h3>
				<p>
					<strong>
						<?php esc_html_e( 'Retraceur 5.0.0 marks another milestone in building an independent and open Personal Online Publication Hub.' ); ?>
					</strong>
					<br /><?php esc_html_e( 'This release extends the discovery and update mechanisms previously introduced for Plugins and Blocks to Themes.' ); ?>
				</p>
				<div class="about__image svg">
					<img src="https://wsrv.nl/?url=https://raw.githubusercontent.com/retraceur/ressources/refs/heads/main/images/theme-gallery.svg" alt="" />
				</div>

				<hr class="is-invisible is-large" />

				<h3><?php esc_html_e( 'Themes join the discovery process' ); ?></h3>
				<p>
					<strong>
						<?php esc_html_e( 'Retraceur’s Discovery API now supports Themes.' ); ?>
					</strong>
					<br /><?php esc_html_e( 'Theme developers can make their creations discoverable by Retraceur sites without relying on a centralized directory.' ); ?>
					<br /><?php esc_html_e( 'You can explore new ways to customize your site while remaining in control of the resources you choose to use.' ); ?>
					<br />
					<strong>
						<?php esc_html_e( 'More freedom to create, more opportunities to discover.' ); ?>
					</strong>
				</p>
				<h3><?php esc_html_e( 'Update Themes without leaving your dashboard' ); ?></h3>
				<p>
					<?php esc_html_e( 'The new Theme Update API completes this approach.' ); ?>
					<br /><?php esc_html_e( 'Retraceur can now check whether newer versions of installed Themes are available and offer to update them directly from your site’s administration.' ); ?>
					<br /><?php esc_html_e( 'Theme discovery and maintenance now follow the same independent approach already established for Plugins and Blocks.' ); ?>
					<br />
					<strong>
						<?php esc_html_e( 'Your Themes evolve. Your site stays in your hands.' ); ?>
					</strong>
				</p>
			</div>
		</div>

		<div class="about__section has-2-columns">
			<div class="column is-vertically-aligned-center">
				<div class="about__image svg">
					<img src="https://raw.githubusercontent.com/retraceur/ressources/refs/heads/main/images/celebrate.svg" alt="" />
				</div>
			</div>
			<div class="column is-vertically-aligned-center">
				<h3><?php esc_html_e( 'An administration experience that keeps getting better' ); ?></h3>
				<p><?php esc_html_e( 'This release also brings several improvements to the administration experience:' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Site Identity: the Identity panel is now available in the Site Editor, making it easier to manage the information that represents your online presence.' ); ?></li>
					<li><?php esc_html_e( 'Theme installation: uploading a Theme is now available directly from its dedicated management screen.' ); ?></li>
					<li><?php esc_html_e( 'Administration navigation: the admin bar is now available on every administration screen.' ); ?></li>
					<li><?php esc_html_e( 'New Blocks: the Playlist and Tabs Blocks expand your options for publishing and presenting content.' ); ?></li>
				</ul>
			</div>
		</div>

		<hr class="is-invisible is-large" />

		<div class="about__section has-1-column">
			<div class="column">
				<p class="is-subheading italic">
					<?php esc_html_e( 'An open-source project also grows through' ); ?><br />
					<?php esc_html_e( 'the people who choose to take part in it.' ); ?>
				</p>
			</div>
		</div>

		<div class="about__section has-2-columns">
			<div class="column">
				<h3><?php esc_html_e( 'Celebrating our first new contributor!' ); ?></h3>
				<p>
					<strong>
					<?php
					printf(
						/* translators: %s is the link to the Contributors page. */
						esc_html__( 'Retraceur welcomes %s beyond its original creator!' ),
						sprintf(
							'<a href="%1$s#contributors">%2$s</a>',
							esc_url( self_admin_url( 'credits.php' ) ),
							__( 'its first contributor' )
						)
					);
					?>
					</strong>
					<br />
				</p>
			</div>
			<div class="column is-vertically-aligned-bottom">
				<p>
					<?php esc_html_e( 'This is a meaningful milestone for a project built from the beginning around independence and a willingness to share resources and responsibilities.' ); ?>
					<br /><?php esc_html_e( 'Thank you for this first contribution, and welcome aboard!' ); ?>
				</p>
			</div>
		</div>

		<hr class="is-large" />

		<div class="return-to-dashboard">
			<?php
			if ( isset( $_GET['updated'] ) && current_user_can( 'update_core' ) ) {
				printf(
					'<a href="%1$s">%2$s</a> | ',
					esc_url( self_admin_url( 'update-core.php' ) ),
					is_multisite() ? __( 'Go to Updates' ) : __( 'Go to Dashboard &rarr; Updates' )
				);
			}

			printf(
				'<a href="%1$s">%2$s</a>',
				esc_url( self_admin_url() ),
				is_blog_admin() ? __( 'Go to Dashboard &rarr; Home' ) : __( 'Go to Dashboard' )
			);
			?>
			<a href="https://bsky.app/profile/retraceur.bsky.social" target="_blank">Bluesky</a>
			<a href="https://github.com/retraceur/coeur" target="_blank">GitHub</a>
			<?php
			printf(
				'<a href="%1$s" target="_blank">%2$s</a>',
				esc_url( _x( 'https://retraceur.github.io/', 'Retraceur Documentation site' ) ),
				esc_html__( 'Documentation', 'Retraceur About page' )
			);
			?>
	</div>

<?php require_once ABSPATH . 'wp-admin/admin-footer.php'; ?>

<?php

// These are strings we may use to describe maintenance/security releases, where we aim for no new strings.
return;

__( 'Maintenance Release' );
__( 'Maintenance Releases' );

__( 'Security Release' );
__( 'Security Releases' );

__( 'Maintenance and Security Release' );
__( 'Maintenance and Security Releases' );

/* translators: %s: Retraceur version number. */
__( '<strong>Version %s</strong> addressed one security issue.' );
/* translators: %s: Retraceur version number. */
__( '<strong>Version %s</strong> addressed some security issues.' );

/* translators: 1: Retraceur version number, 2: Plural number of bugs. */
_n_noop(
	'<strong>Version %1$s</strong> addressed %2$s bug.',
	'<strong>Version %1$s</strong> addressed %2$s bugs.'
);

/* translators: 1: Retraceur version number, 2: Plural number of bugs. Singular security issue. */
_n_noop(
	'<strong>Version %1$s</strong> addressed a security issue and fixed %2$s bug.',
	'<strong>Version %1$s</strong> addressed a security issue and fixed %2$s bugs.'
);

/* translators: 1: Retraceur version number, 2: Plural number of bugs. More than one security issue. */
_n_noop(
	'<strong>Version %1$s</strong> addressed some security issues and fixed %2$s bug.',
	'<strong>Version %1$s</strong> addressed some security issues and fixed %2$s bugs.'
);

/* translators: %s: Documentation URL. */
__( 'For more information, see <a href="%s">the release notes</a>.' );

/* translators: 1: Retraceur version number, 2: Link to update Retraceur */
__( 'Important! Your version of Retraceur (%1$s) is no longer supported, you will not receive any security updates for your website. To keep your site secure, please <a href="%2$s">update to the latest version of Retraceur</a>.' );

/* translators: 1: Retraceur version number, 2: Link to update Retraceur */
__( 'Important! Your version of Retraceur (%1$s) will stop receiving security updates in the near future. To keep your site secure, please <a href="%2$s">update to the latest version of Retraceur</a>.' );

/* translators: %s: The major version of Retraceur for this branch. */
__( 'This is the final release of Retraceur %s' );
