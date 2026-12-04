/**
 * WP dependencies.
 */
import apiFetch from '@wordpress/api-fetch';

/**
 * Internal dependencies.
 */
import {
	fetchRepositories,
	receiveRepositories,
	fetchReleases,
	receiveReleases,
	fetchRepository,
    receiveRepository,
	fetchChangelog,
	receiveChangelog,
} from './actions';

/**
 * Returns the repository type (plugin, block or theme) set in the discovery settings.
 */
const getRepositoryType = ( select ) => select.getSettings()?.repositoryType || 'plugin';

export const getRepositories = ( repositoryType, page = 1, perPage = 10 ) => async ( { dispatch } ) => {
	try {
		dispatch( fetchRepositories() );
		const items = await apiFetch( {
			path: `/wp/v2/discover/repositories?type=${ repositoryType }&page=${ page }&per_page=${ perPage }`,
		} );

		const { repositories, total_items, total_pages } = items;

		const totalItems = parseInt( total_items, 10 ) || 0;
		const totalPages = parseInt( total_pages, 10 ) || 0;

		dispatch( receiveRepositories( repositories, totalItems, totalPages, page ) );
	} catch {}
};

export const getReleases = ( repository ) => async ( { dispatch, select } ) => {
	if ( ! repository ) {
		return;
	}

	try {
		dispatch( fetchReleases( repository ) );
		const type = getRepositoryType( select );
		const releases = await apiFetch( {
			path: `/wp/v2/discover/releases?repository=${ repository }&type=${ type }`,
		} );

		dispatch( receiveReleases( releases, repository ) );
	} catch {}
};

export const getRepository = ( repository ) => async ( { dispatch, select } ) => {
	if ( ! repository ) {
		return;
	}

	try {
		dispatch( fetchRepository( repository ) );
		const type = getRepositoryType( select );
		const repositoryDetails = await apiFetch( {
			path: `/wp/v2/discover/repository?name=${ repository }&type=${ type }`,
		} );

		dispatch( receiveRepository( repositoryDetails, repository ) );
	} catch {}
};

/**
 * Fetches the changelog for a given repository from the discovery API.
 * Only triggered when getChangelog() is called from a component —
 * i.e. when the Changelog tab is active.
 *
 * @param {string} repository The repository full name.
 */
export const getChangelog = ( repository ) => async ( { dispatch, select } ) => {
	if ( ! repository ) {
		return;
	}

	try {
		dispatch( fetchChangelog( repository ) );
		const type = getRepositoryType( select );
		const result = await apiFetch( {
			path: `/wp/v2/discover/changelog?repository=${ repository }&type=${ type }`,
		} );

		dispatch( receiveChangelog( result.content, repository ) );
	} catch {}
};
