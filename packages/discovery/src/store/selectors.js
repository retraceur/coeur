/**
 * WP dependencies.
 */
import { __, sprintf } from '@wordpress/i18n';
import { createSelector } from '@wordpress/data'

/**
 * Internal dependencies.
 */
import { isVersionSatisfied } from './utils/version';

const EMPTY_ARRAY = [];

/**
 * Returns the discovery settings.
 *
 * @param {Object} state Global application state.
 * @return {Object} The discovery settings.
 */
export const getSettings = ( state ) => {
	return state.settings || {};
};

/**
 * Returns whether a repository is compatible with the current
 * Retraceur and PHP versions.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {{ compatible: boolean, reasons: string[] }} Compatibility result.
 */
export const getRepositoryCompatibility = createSelector(
	( state, repository ) => {
		const details  = state?.details?.[ repository ] ?? {};
		const versions = state?.settings?.versions ?? {};
		const reasons  = [];

		if ( details.requires_retraceur && versions.retraceur ) {
			if ( ! isVersionSatisfied( versions.retraceur, details.requires_retraceur ) ) {
				reasons.push(
					sprintf(
						/* Translators: 1: required version, 2: installed version. */
						__( 'Requires Retraceur %1$s or higher. You are running %2$s.' ),
						details.requires_retraceur,
						versions.retraceur
					)
				);
			}
		}

		if ( details.requires_php && versions.php ) {
			if ( ! isVersionSatisfied( versions.php, details.requires_php ) ) {
				reasons.push(
					sprintf(
						/* Translators: 1: required version, 2: installed version. */
						__( 'Requires PHP %1$s or higher. You are running %2$s.' ),
						details.requires_php,
						versions.php
					)
				);
			}
		}

		return {
			compatible: reasons.length === 0,
			reasons,
		};
	},
	( state, repository ) => [
		state?.details?.[ repository ],
		state?.settings?.versions,
	]
);

/**
 * Returns the version of Retraceur the latest release of a repository was
 * tested with (as declared by its author), and whether it covers the running one.
 *
 * It is informative only: it must not prevent a repository from being installed.
 * A release which does not declare any version is considered as tested, as there
 * is nothing to warn about.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {{ version: string, running: string, isTested: boolean }} Tested result.
 */
export const getRepositoryTested = createSelector(
	( state, repository ) => {
		const version = state?.details?.[ repository ]?.tested_retraceur ?? '';
		const running = state?.settings?.versions?.retraceur ?? '';

		// Pre-release suffix of the running version is ignored (eg: 5.0.0-beta1).
		const isTested = ! version || ! running || isVersionSatisfied( version, running.replace( /-.*$/, '' ) );

		return { version, running, isTested };
	},
	( state, repository ) => [
		state?.details?.[ repository ],
		state?.settings?.versions,
	]
);

/**
 * Returns whether the repositories are being requested.
 *
 * @param {Object} state Global application state.
 *
 * @return {boolean} Whether the repositories are being requested.
 */
export function isRequestingRepositories( state ) {
	return state?.isRequestingRepositories ?? false;
}

/**
 * Returns the repositories.
 *
 * @param {Object} state Global application state.
 * @param {string} repositoryType repository type (block, plugin or theme).
 * @param {number} page The current loaded page.
 * @param {number} perPage The number of items to include in a page.
 *
 * @return {Array} Repositories.
 */
export function getRepositories( state, repositoryType, page = 1, perPage = 10 ) {
	return state?.resultsByPage?.[ page ] ?? EMPTY_ARRAY;
}

/**
 * Returns the amount of repositories and remaining pages.
 *
 * @param {Object} state Global application state.
 *
 * @return {Object} The amount of repositories and remaining pages.
 */
export const getRepositoriesPaginationInfo = createSelector(
	( state ) => ( {
		totalItems: state?.totalItems ?? 0,
		totalPages: state?.totalPages ?? 0,
	} ),
	( state ) => [ state?.totalItems, state?.totalPages ]
);

/**
 * Returns whether the releases for a given repository are being requested.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {boolean} Whether the releases are being requested.
 */
export function isRequestingReleases( state, repository ) {
	return state?.loadingReleases?.[ repository ] ?? false;
}

/**
 * Returns a repository releases.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {Array} Releases.
 */
export function getReleases( state, repository ) {
	return state?.releases?.[ repository ] ?? EMPTY_ARRAY;
}

/**
 * Returns whether the details for a given repository are being requested.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {boolean} Whether the details are being requested.
 */
export function isRequestingRepository( state, repository ) {
	return state?.loadingDetails?.[ repository ] ?? false;
}

/**
 * Returns a repository with its complementary details merged in.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {Object} Repository with details.
 */
export const getRepository = createSelector(
	( state, repository ) => {
		const base    = state?.repositoriesByFullName?.[ repository ] ?? {};
		const details = state?.details?.[ repository ] ?? {};
		return { ...base, ...details };
	},
	( state, repository ) => [
		state?.repositoriesByFullName?.[ repository ],
		state?.details?.[ repository ],
	]
);

/**
 * Returns whether the changelog for a given repository is being requested.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {boolean} Whether the changelog is being requested.
 */
export function isRequestingChangelog( state, repository ) {
	return state?.loadingChangelogs?.[ repository ] ?? false;
}

/**
 * Returns the changelog for a given repository.
 *
 * @param {Object} state      Global application state.
 * @param {string} repository The repository full name.
 *
 * @return {string|null} The changelog HTML content, or null if not yet fetched.
 */
export function getChangelog( state, repository ) {
	return state?.changelogs?.[ repository ] ?? null;
}

/**
 * Returns the repository for which installation has been requested.
 *
 * @param {Object} state Global application state.
 *
 * @return {Object|null} The repository to install, or null.
 */
export function getInstallationRequest( state ) {
    return state?.installationRequest ?? null;
}
