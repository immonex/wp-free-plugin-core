<?php
/**
 * Class Cache_Buster
 *
 * @package immonex\WordPressFreePluginCore
 */

namespace immonex\WordPressFreePluginCore\V2_14_5;

/**
 * Exclude immonex plugin related JS/CSS from "optimizations" of common caching solutions.
 */
class Cache_Buster {

	/**
	 * Plugin slug
	 *
	 * @var string
	 */
	private $plugin_slug;

	/**
	 * Constructor
	 *
	 * @since 2.4.6
	 *
	 * @param string $plugin_slug Plugin slug.
	 */
	public function __construct( $plugin_slug ) {
		$this->plugin_slug = $plugin_slug;
	} // __construct

	/**
	 * Register cache related hooks.
	 *
	 * @since 2.4.6
	 */
	public function init() {
		/**
		 * LiteSpeed Cache (LSCache)
		 */
		if ( is_plugin_active( 'litespeed-cache/litespeed-cache.php' ) ) {
			add_filter( 'litespeed_optm_uri_exc', [ $this, 'add_lscache_excludes' ] );
			add_filter( 'litespeed_optimize_js_excludes', [ $this, 'add_lscache_excludes' ] );
			add_filter( 'litespeed_optm_js_defer_exc', [ $this, 'add_lscache_excludes' ] );
			add_filter( 'litespeed_optm_gm_js_exc', [ $this, 'add_lscache_excludes' ] );
		}

		/**
		 * Autoptimize
		 */
		if ( is_plugin_active( 'autoptimize/autoptimize.php' ) ) {
			add_filter( 'autoptimize_filter_js_exclude', [ $this, 'autoptimize_exclude' ], 20 );
			add_filter( 'autoptimize_filter_css_exclude', [ $this, 'autoptimize_exclude' ], 20 );
		}

		/**
		 * WP-Optimize
		 */
		if ( is_plugin_active( 'wp-optimize/wp-optimize.php' ) ) {
			add_filter( 'wp-optimize-minify-default-exclusions', [ $this, 'wpoptimize_exclude' ], 20 );
		}
	} // init

	/**
	 * Add plugin folder to Add LiteSpeed Cache (LSCache) JS exclude lists
	 * (filter callback).
	 *
	 * @see https://docs.litespeedtech.com/lscache/lscwp/api/#exclude-javascript-from-optimization
	 *
	 * @since 2.4.6
	 *
	 * @param string[] $excludes Current excludes or empty array.
	 *
	 * @return string[] Extended excludes.
	 */
	public function add_lscache_excludes( $excludes ) {
		return array_unique(
			array_merge(
				$excludes,
				[ $this->plugin_slug ]
			)
		);
	} // add_lscache_excludes

	/**
	 * Exclude plugin JS/CSS from Autoptimize "optimizations" (filter callback).
	 *
	 * @since 2.6.0
	 *
	 * @param string $value Current exclusion patterns/terms.
	 *
	 * @return string Extended list of exclusion patterns/terms.
	 */
	public function autoptimize_exclude( $value ) {
		$exclude_string = 'immonex';

		if ( false === strpos( $value, $exclude_string ) ) {
			$value .= ", {$exclude_string}";
		}

		return $value;
	} // autoptimize_exclude

	/**
	 * Exclude immonex JS/CSS from WP-Optimize minification (filter callback).
	 *
	 * @since 2.14.5-beta
	 *
	 * @param string[] $excludes Default exclusions.
	 *
	 * @return string Extended list of exclusion patterns/terms.
	 */
	public function wpoptimize_exclude( $excludes ) {
		if ( ! in_array( 'immonex', $excludes, true ) ) {
			$excludes[] = 'immonex';
		}

		return $excludes;
	} // wpoptimize_exclude

} // Cache_Buster
