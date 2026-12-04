/**
 * WP dependencies
 */
import { __ } from '@wordpress/i18n';

const repositoryTypes = {
	plugin: {
		itemsListUrl: 'plugins.php',
		activateLabel: __( 'Activate Plugin' ),
		goToLabel: __( 'Go to Plugins' ),
		emptyHeading: __( 'No available Plugins yet' ),
		emptyDescription: __( 'Get started by building & publishing a Plugin.' ),
		/* translators: use the documentation URL of your language. */
		docsUrl: __( 'https://retraceur.github.io/plugins/publish/' ),
	},
	block: {
		itemsListUrl: 'blocks.php',
		activateLabel: __( 'Activate Block' ),
		goToLabel: __( 'Go to Blocks' ),
		emptyHeading: __( 'No available Blocks yet' ),
		emptyDescription: __( 'Get started by building & publishing a Block.' ),
		/* translators: use the documentation URL of your language. */
		docsUrl: __( 'https://retraceur.github.io/plugins/publish/' ),
	},
	theme: {
		itemsListUrl: 'themes.php',
		activateLabel: __( 'Activate Theme' ),
		goToLabel: __( 'Go to Themes' ),
		emptyHeading: __( 'No available Themes yet' ),
		emptyDescription: __( 'Get started by building & publishing a Theme.' ),
		/* translators: use the documentation URL of your language. */
		docsUrl: __( 'https://retraceur.github.io/themes/publish/' ),
	},
};

export const getRepositoryTypeStrings = ( type ) => repositoryTypes[ type ] ?? repositoryTypes.plugin;
