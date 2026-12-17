<?php
/**
 * Dashboard data.
 *
 * @package DevDiggers CAPTCHA
 * @version 1.0.0
 */

namespace DDWCAdvancedCAPTCHA\Helper\Dashboard;

use DDWCAdvancedCAPTCHA\Helper\Integrations\DDWCAC_Integrations_Helper;
use DDWCAdvancedCAPTCHA\Helper\Logs\DDWCAC_Logs_Helper;
use DevDiggers\Framework\Includes\DDFW_Dashboard_Data;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDWCAC_Dashboard_Helper' ) ) {
	/**
	 * Dashboard helper class
	 */
	class DDWCAC_Dashboard_Helper {
		/**
		 * Configuration
		 *
		 * @var array
		 */
		protected $configuration;

		/**
		 * Construct
		 *
		 * @param array $configuration Configuration.
		 */
		public function __construct( $configuration ) {
			$this->configuration = $configuration;
		}

		/**
		 * All data the dashboard renders.
		 *
		 * @return array
		 */
		public function ddwcac_get_dashboard_data() {
			$logs     = new DDWCAC_Logs_Helper();
			$range    = DDFW_Dashboard_Data::get_date_range();
			$previous = $this->ddwcac_get_previous_range( $range );
			$current  = $logs->ddwcac_get_range_stats( $range['from'], $range['to'] );
			$before   = $logs->ddwcac_get_range_stats( $previous['from'], $previous['to'] );
			$labels   = ddwcac_get_form_labels();

			$total        = $current['passed'] + $current['stopped'];
			$total_before = $before['passed'] + $before['stopped'];
			$rate         = $total ? round( $current['stopped'] / $total * 100, 1 ) : 0;

			$forms = array_map(
				function ( $row ) use ( $labels ) {
					return [
						'label' => $labels[ $row['form'] ] ?? $row['form'],
						'value' => (int) $row['total'],
					];
				},
				$current['forms']
			);

			$types = array_map(
				fn( $row ) => [
					'label' => ddwcac_get_reason( $row['reason'] ),
					'value' => (int) $row['total'],
				],
				$current['types']
			);

			return [
				'date_range' => $range,
				'summary'    => [
					'total'   => $this->ddwcac_make_summary( $total, $total_before ),
					'stopped' => $this->ddwcac_make_summary( $current['stopped'], $before['stopped'] ),
					'passed'  => $this->ddwcac_make_summary( $current['passed'], $before['passed'] ),
					'rate'    => [
						'value'   => $rate,
						'stopped' => $current['stopped'],
						'total'   => $total,
					],
					'ips'     => $this->ddwcac_make_summary( $current['unique_ips'], $before['unique_ips'] ),
				],
				'charts'     => [
					'trend' => DDFW_Dashboard_Data::build_time_series( $range['from'], $range['to'], $current['by_day'] ),
					'forms' => $forms,
					'types' => $types,
				],
				'tables'     => [
					'ips'    => $current['ips'],
					'recent' => $logs->ddwcac_get_recent_stopped( 6 ),
				],
				'health'     => $this->ddwcac_get_health(),
			];
		}

		/**
		 * Protection checklist shown on the dashboard.
		 *
		 * @return array List of [ ok, title, desc, url ].
		 */
		protected function ddwcac_get_health() {
			$config    = $this->configuration;
			$type      = $config['captcha_type'];
			$providers = [
				'google'     => __( 'Google reCAPTCHA', 'devdiggers-captcha' ),
				'cloudflare' => __( 'Cloudflare Turnstile', 'devdiggers-captcha' ),
				'h'          => __( 'hCaptcha', 'devdiggers-captcha' ),
			];
			$tabs      = [
				'builtin'    => 'builtin',
				'google'     => 'google',
				'cloudflare' => 'cloudflare',
				'h'          => 'hcaptcha',
			];
			$helper    = new DDWCAC_Integrations_Helper();
			$counts    = $helper->ddwcac_get_counts( $helper->ddwcac_get_catalog() );
			$forms     = $counts['forms'];
			$int_url   = ddwcac_get_dashboard_url( [ 'menu' => 'integrations' ] );
			$checkout  = array_intersect( [ 'users_checkout', 'guest_checkout' ], $config['woocommerce_forms'] );
			$tab_url   = function ( $tab ) {
				return ddwcac_get_dashboard_url(
					[
						'menu' => 'configuration',
						'tab'  => $tab,
					]
				);
			};

			return [
				[
					'ok'    => 'yes' === $config['enabled'],
					'title' => __( 'Protection switched on', 'devdiggers-captcha' ),
					'desc'  => __( 'DevDiggers CAPTCHA is enabled in General settings.', 'devdiggers-captcha' ),
					'url'   => $tab_url( 'general' ),
				],
				[
					'ok'    => ddwcac_is_provider_ready( $type, $config ),
					/* translators: %s: provider name. */
					'title' => 'builtin' === $type ? __( 'Built-in CAPTCHA active', 'devdiggers-captcha' ) : sprintf( __( '%s keys saved', 'devdiggers-captcha' ), $providers[ $type ] ?? $type ),
					'desc'  => 'builtin' === $type ? __( 'Self-hosted, so it needs no keys. Switch to a hosted provider any time.', 'devdiggers-captcha' ) : __( 'Both the site key and secret are required before any widget shows.', 'devdiggers-captcha' ),
					'url'   => $tab_url( $tabs[ $type ] ?? 'general' ),
				],
				[
					'ok'    => $forms > 0,
					/* translators: %d: number of protected forms. */
					'title' => sprintf( _n( '%d form protected', '%d forms protected', $forms, 'devdiggers-captcha' ), $forms ),
					'desc'  => __( 'Login, registration and store forms bots target.', 'devdiggers-captcha' ),
					'url'   => $tab_url( 'forms' ),
				],
				[
					'ok'    => ! empty( $checkout ),
					'title' => __( 'Checkout protected', 'devdiggers-captcha' ),
					'desc'  => __( 'Blocks card-testing bots on classic and block checkout.', 'devdiggers-captcha' ),
					'url'   => $tab_url( 'forms' ),
				],
				[
					'ok'    => 'yes' === $config['honeypot_enabled'],
					'title' => __( 'Invisible honeypot on', 'devdiggers-captcha' ),
					'desc'  => __( 'Catches form-filling bots before the CAPTCHA runs.', 'devdiggers-captcha' ),
					'url'   => $tab_url( 'defense' ),
				],
			];
		}

		/**
		 * Summary value with change against the previous period.
		 *
		 * @param float $value    Current.
		 * @param float $previous Previous.
		 * @return array
		 */
		protected function ddwcac_make_summary( $value, $previous ) {
			// Nothing in the previous period: no percentage to show, the card says so instead of a fake 100%.
			return [
				'value'       => $value,
				'previous'    => $previous,
				'change'      => $previous > 0 ? round( ( $value - $previous ) / $previous * 100, 1 ) : null,
				'is_positive' => $value >= $previous,
			];
		}

		/**
		 * Same-length range just before the active one.
		 *
		 * @param array $range Range with from/to.
		 * @return array
		 */
		protected function ddwcac_get_previous_range( $range ) {
			$from = strtotime( $range['from'] );
			$days = max( 1, (int) round( ( strtotime( $range['to'] ) - $from ) / DAY_IN_SECONDS ) + 1 );

			return [
				'from' => gmdate( 'Y-m-d', $from - $days * DAY_IN_SECONDS ),
				'to'   => gmdate( 'Y-m-d', $from - DAY_IN_SECONDS ),
			];
		}
	}
}
