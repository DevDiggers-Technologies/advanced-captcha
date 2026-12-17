<?php
/**
 * Configuration tabs.
 *
 * @package DevDiggers CAPTCHA
 * @version 1.0.0
 */

namespace DDWCAdvancedCAPTCHA\Templates\Admin\Configuration;

use DevDiggers\Framework\Includes\DDFW_Layout;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDWCAC_Configuration_Template' ) ) {
	/**
	 * Configuration template class.
	 */
	class DDWCAC_Configuration_Template {
		/**
		 * Configuration.
		 *
		 * @var array
		 */
		protected $config;

		/**
		 * Hidden inputs that let an emptied multi-select save as empty.
		 *
		 * @var string
		 */
		protected $hidden = '';

		/**
		 * Construct.
		 *
		 * @param array $configuration Configuration.
		 */
		public function __construct( $configuration ) {
			$this->config = $configuration;
		}

		/**
		 * General tab.
		 *
		 * @return void
		 */
		public function general() {
			$roles = [];
			foreach ( get_editable_roles() as $key => $role ) {
				$roles[ $key ] = translate_user_role( $role['name'] );
			}

			$this->render(
				[
					[
						'header' => [
							'heading'     => __( 'Protection', 'devdiggers-captcha' ),
							'description' => __( 'Switch protection on and pick the challenge visitors see. The Built-in CAPTCHA works straight away with no account or keys.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field( 'checkbox', 'enabled', __( 'Enable protection', 'devdiggers-captcha' ), __( 'Turn every check on or off at once: the CAPTCHA and the invisible honeypot.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Protect the selected forms', 'devdiggers-captcha' ) ] ),
							$this->field(
								'select',
								'captcha_type',
								__( 'CAPTCHA provider', 'devdiggers-captcha' ),
								__( 'Built-in needs no keys and sends no data to third parties. Cloudflare Turnstile is the friendliest hosted option, usually invisible to real customers. Each hosted provider has its own tab for keys.', 'devdiggers-captcha' ),
								[
									'options' => [
										'builtin'    => __( 'Built-in CAPTCHA (no keys needed)', 'devdiggers-captcha' ),
										'cloudflare' => __( 'Cloudflare Turnstile', 'devdiggers-captcha' ),
										'google'     => __( 'Google reCAPTCHA', 'devdiggers-captcha' ),
										'h'          => __( 'hCaptcha', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field(
								'select',
								'language',
								__( 'Widget language', 'devdiggers-captcha' ),
								__( 'Auto follows the site language, and the visitor language on WPML sites.', 'devdiggers-captcha' ),
								[
									'options' => [
										'auto'  => __( 'Auto detect', 'devdiggers-captcha' ),
										'ar'    => __( 'Arabic', 'devdiggers-captcha' ),
										'zh-CN' => __( 'Chinese (Simplified)', 'devdiggers-captcha' ),
										'zh-TW' => __( 'Chinese (Traditional)', 'devdiggers-captcha' ),
										'nl'    => __( 'Dutch', 'devdiggers-captcha' ),
										'en'    => __( 'English', 'devdiggers-captcha' ),
										'fr'    => __( 'French', 'devdiggers-captcha' ),
										'de'    => __( 'German', 'devdiggers-captcha' ),
										'hi'    => __( 'Hindi', 'devdiggers-captcha' ),
										'id'    => __( 'Indonesian', 'devdiggers-captcha' ),
										'it'    => __( 'Italian', 'devdiggers-captcha' ),
										'ja'    => __( 'Japanese', 'devdiggers-captcha' ),
										'ko'    => __( 'Korean', 'devdiggers-captcha' ),
										'fa'    => __( 'Persian', 'devdiggers-captcha' ),
										'pl'    => __( 'Polish', 'devdiggers-captcha' ),
										'pt-BR' => __( 'Portuguese (Brazil)', 'devdiggers-captcha' ),
										'ru'    => __( 'Russian', 'devdiggers-captcha' ),
										'es'    => __( 'Spanish', 'devdiggers-captcha' ),
										'tr'    => __( 'Turkish', 'devdiggers-captcha' ),
										'uk'    => __( 'Ukrainian', 'devdiggers-captcha' ),
										'vi'    => __( 'Vietnamese', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'textarea', 'error_message', __( 'Error message', 'devdiggers-captcha' ), __( 'Shown when the CAPTCHA is missing or wrong. Keep it short and friendly.', 'devdiggers-captcha' ) ),
						],
					],
					[
						'header' => [
							'heading'     => __( 'Who skips the checks', 'devdiggers-captcha' ),
							'description' => __( 'Trusted people never see a challenge. Trusted IPs are managed on the Firewall screen.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field(
								'select',
								'excluded_user_roles',
								__( 'Trusted user roles', 'devdiggers-captcha' ),
								__( 'Logged in users with these roles skip every check, for example Shop Manager or Wholesale Customer.', 'devdiggers-captcha' ),
								[
									'options'     => $roles,
									'placeholder' => __( 'No trusted roles', 'devdiggers-captcha' ),
								]
							),
						],
					],
				],
				'general'
			);
		}

		/**
		 * Forms tab.
		 *
		 * @return void
		 */
		public function forms() {
			$this->render(
				[
					[
						'header'            => [
							'heading'     => __( 'Which forms are protected?', 'devdiggers-captcha' ),
							'description' => __( 'WordPress, WooCommerce, Contact Form 7, WPForms and Fluent Forms are switched on from the Integrations screen, one card per plugin.', 'devdiggers-captcha' ),
						],
						'after_header_html' => '<p><a class="button" href="' . esc_url( ddwcac_get_dashboard_url( [ 'menu' => 'integrations' ] ) ) . '">' . esc_html__( 'Open Integrations', 'devdiggers-captcha' ) . '</a></p>',
					],
					[
						'header' => [
							'heading'     => __( 'Placement', 'devdiggers-captcha' ),
							'description' => __( 'Where the widget sits on pages where you have a choice.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field(
								'select',
								'woocommerce_checkout_form_position',
								__( 'Checkout position', 'devdiggers-captcha' ),
								__( 'Where the CAPTCHA sits on the classic checkout page. Just above the Place Order button is the most natural spot.', 'devdiggers-captcha' ),
								[
									'options' => [
										'before_place_order'     => __( 'Above the Place Order button', 'devdiggers-captcha' ),
										'after_place_order'      => __( 'Below the Place Order button', 'devdiggers-captcha' ),
										'before_payment_methods' => __( 'Above the payment methods', 'devdiggers-captcha' ),
										'before_billing_details' => __( 'Above the billing details', 'devdiggers-captcha' ),
										'after_billing_details'  => __( 'Below the billing details', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'text', 'shortcode', __( 'Shortcode', 'devdiggers-captcha' ), __( 'Place the CAPTCHA in any custom form, then verify it in the form handler with ddwcac_check_captcha_response().', 'devdiggers-captcha' ) ),
						],
					],
				],
				'forms'
			);
		}

		/**
		 * Bot defense tab.
		 *
		 * @return void
		 */
		public function defense() {
			$this->render(
				[
					[
						'header' => [
							'heading'     => __( 'Invisible checks', 'devdiggers-captcha' ),
							'description' => __( 'These run on every protected form before the CAPTCHA, cost customers nothing and stop most automated spam on their own.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field( 'checkbox', 'honeypot_enabled', __( 'Honeypot', 'devdiggers-captcha' ), __( 'Adds a hidden field people never see. Bots that fill in every field are rejected straight away.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Add an invisible honeypot', 'devdiggers-captcha' ) ] ),
							$this->field(
								'number',
								'honeypot_min_time',
								__( 'Minimum fill time (seconds)', 'devdiggers-captcha' ),
								__( 'Forms submitted faster than this after the page loaded are rejected. Real people need a few seconds; 2 is safe, 0 switches it off.', 'devdiggers-captcha' ),
								[
									'custom_attributes' => [
										'min' => '0',
										'max' => '30',
									],
								]
							),
						],
					],
					[
						'header'            => [
							'heading'     => __( 'Country rules', 'devdiggers-captcha' ),
							'description' => __( 'Refuse protected forms from countries you do not sell to.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'country-rules',
							__( 'Shut out the countries your spam comes from, in Pro', 'devdiggers-captcha' ),
							__( 'Most fake signups and card testing runs come from a handful of countries you never ship to. Pro refuses them before any CAPTCHA is even shown.', 'devdiggers-captcha' ),
							[
								__( 'Block a list of countries, or allow only the countries you sell to', 'devdiggers-captcha' ),
								__( 'Uses Cloudflare\'s country header or WooCommerce geolocation, no extra service or API key', 'devdiggers-captcha' ),
								__( 'Applies to every protected form: login, registration, checkout, reviews and form plugins', 'devdiggers-captcha' ),
							]
						),
					],
				],
				'defense'
			);
		}

		/**
		 * Fraud shield tab.
		 *
		 * @return void
		 */
		public function fraud() {
			// The store's own failed payments make the case better than any copy.
			$failed = function_exists( 'wc_get_orders' ) ? count(
				wc_get_orders(
					[
						'status'       => 'failed',
						'date_created' => '>' . ( time() - 30 * DAY_IN_SECONDS ),
						'return'       => 'ids',
						'limit'        => 500,
					]
				)
			) : 0;

			$this->render(
				[
					[
						'header'            => [
							'heading'     => __( 'Card-testing shield', 'devdiggers-captcha' ),
							'description' => __( 'Card testers push hundreds of stolen cards through checkout, costing gateway fees and risking your merchant account.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'card-testing',
							__( 'Stop card testing before your gateway suspends you, in Pro', 'devdiggers-captcha' ),
							( $failed
								/* translators: %s: number of failed orders. */
								? sprintf( _n( 'Your store had %s failed payment in the last 30 days.', 'Your store had %s failed payments in the last 30 days.', $failed, 'devdiggers-captcha' ), number_format_i18n( $failed ) ) . ' '
								: '' ) . __( 'A CAPTCHA alone does not stop a human-assisted card testing run. Pro counts failed payments per IP and per billing email and locks both out of checkout once the pattern is clear.', 'devdiggers-captcha' ),
							[
								__( 'Works with every gateway that marks orders Failed: Stripe, PayPal, Square, Authorize.net and more', 'devdiggers-captcha' ),
								__( 'Set how many failed payments are allowed and within how many minutes', 'devdiggers-captcha' ),
								__( 'Limit how many orders one IP can place per hour', 'devdiggers-captcha' ),
								__( 'Runs on the classic and the block checkout', 'devdiggers-captcha' ),
							]
						),
					],
					[
						'header'            => [
							'heading'     => __( 'Email guard', 'devdiggers-captcha' ),
							'description' => __( 'Throwaway inboxes are how bots create fake accounts and abuse coupons and trials.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'email-guard',
							__( 'Refuse throwaway email addresses, in Pro', 'devdiggers-captcha' ),
							__( 'Fake accounts and coupon abuse almost always use a disposable inbox. Pro refuses them at registration, checkout and in comments.', 'devdiggers-captcha' ),
							[
								__( 'A built-in list of around 180 disposable email services, kept with the plugin', 'devdiggers-captcha' ),
								__( 'Your own blocked domains, subdomains included', 'devdiggers-captcha' ),
								__( 'Pick where it runs and write the message customers see', 'devdiggers-captcha' ),
							]
						),
					],
				],
				'fraud'
			);
		}

		/**
		 * Lockout and IPs tab.
		 *
		 * @return void
		 */
		public function lockout() {
			$this->render(
				[
					[
						'header'            => [
							'heading'     => __( 'Brute-force lockout', 'devdiggers-captcha' ),
							'description' => __( 'A CAPTCHA only slows attackers down. Lockout stops them.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'lockout',
							__( 'Lock out attackers instead of letting them retry forever, in Pro', 'devdiggers-captcha' ),
							__( 'Credential stuffing bots try thousands of passwords. Pro locks an IP out of every protected form after a few failures, and lets a real customer back in with one click.', 'devdiggers-captcha' ),
							[
								__( 'Choose the failed attempts allowed, the time window and the lockout length', 'devdiggers-captcha' ),
								__( 'A permanent block list with single IPs, wildcards and ranges', 'devdiggers-captcha' ),
								__( 'Live list of locked out IPs on the Firewall screen, with Lift Lockout and Block buttons', 'devdiggers-captcha' ),
								__( 'Your own message for locked out visitors', 'devdiggers-captcha' ),
							]
						),
					],
					[
						'header' => [
							'heading'     => __( 'Visitor IP', 'devdiggers-captcha' ),
							'description' => __( 'Make sure trusted IPs and the logs see the real visitor. The trusted list lives on the Firewall screen.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field(
								'select',
								'ip_header',
								__( 'Visitor IP source', 'devdiggers-captcha' ),
								__( 'Behind Cloudflare, a load balancer or a reverse proxy every visitor shares the proxy IP, so the logs would show one address for everyone. Pick the header your proxy sets. Leave on Direct connection otherwise, because these headers can be forged.', 'devdiggers-captcha' ),
								[
									'options' => [
										'REMOTE_ADDR'    => __( 'Direct connection (REMOTE_ADDR)', 'devdiggers-captcha' ),
										'HTTP_CF_CONNECTING_IP' => __( 'Cloudflare (CF-Connecting-IP)', 'devdiggers-captcha' ),
										'HTTP_X_FORWARDED_FOR' => __( 'Proxy or load balancer (X-Forwarded-For)', 'devdiggers-captcha' ),
										'HTTP_X_REAL_IP' => __( 'Nginx proxy (X-Real-IP)', 'devdiggers-captcha' ),
									],
								]
							),
						],
					],
				],
				'lockout'
			);
		}

		/**
		 * Notifications tab.
		 *
		 * @return void
		 */
		public function notifications() {
			$this->render(
				[
					[
						'header'            => [
							'heading'     => __( 'Email notifications', 'devdiggers-captcha' ),
							'description' => __( 'Know when your store is under attack without opening the dashboard.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'notifications',
							__( 'Hear about an attack while it is happening, in Pro', 'devdiggers-captcha' ),
							__( 'Pro emails you the moment an IP is locked out and sends a short report every Monday.', 'devdiggers-captcha' ),
							[
								__( 'Lockout alerts for brute force and card testing, at most one every 15 minutes', 'devdiggers-captcha' ),
								__( 'A weekly report: verifications, bots stopped, lockouts and the top offending IP', 'devdiggers-captcha' ),
								__( 'Send them to any address, not only the site admin', 'devdiggers-captcha' ),
							]
						),
					],
				],
				'notifications'
			);
		}

		/**
		 * Advanced tab.
		 *
		 * @return void
		 */
		public function advanced() {
			$this->render(
				[
					[
						'header' => [
							'heading'     => __( 'Reliability & logging', 'devdiggers-captcha' ),
							'description' => __( 'How the plugin behaves when a provider is down, and whether it keeps a record of every check.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field( 'checkbox', 'fail_open', __( 'Provider outage', 'devdiggers-captcha' ), __( 'When Google, Cloudflare or hCaptcha cannot be reached, let customers through instead of blocking checkout and login. The honeypot still runs, and the attempt is logged as a provider error.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Keep forms working during an outage', 'devdiggers-captcha' ) ] ),
							$this->field( 'checkbox', 'logging_enabled', __( 'Verification log', 'devdiggers-captcha' ), __( 'Records every check (form, result, reason, IP) for the dashboard and the Logs screen. Older entries are removed automatically once a day.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Log verifications', 'devdiggers-captcha' ) ] ),
							$this->field(
								'number',
								'log_retention',
								__( 'Keep logs for (days)', 'devdiggers-captcha' ),
								__( 'How long verification log entries are kept, from 1 day up to a year. A longer history helps spot slow, repeated attacks.', 'devdiggers-captcha' ),
								[
									'custom_attributes' => [
										'min' => '1',
										'max' => '365',
									],
								]
							),
						],
					],
					[
						'header'            => [
							'heading'     => __( 'Import & export', 'devdiggers-captcha' ),
							'description' => __( 'Copy your setup to another store, or keep a backup before changing things.', 'devdiggers-captcha' ),
						],
						'after_header_html' => $this->pro_card(
							'import-export',
							__( 'Set up every store the same way in seconds, in Pro', 'devdiggers-captcha' ),
							__( 'Agencies and store owners with several sites export the whole configuration to a file and import it anywhere.', 'devdiggers-captcha' ),
							[
								__( 'One JSON file with every setting, secret keys only if you choose', 'devdiggers-captcha' ),
								__( 'Every imported value is checked before it is saved', 'devdiggers-captcha' ),
							]
						),
					],
				],
				'advanced'
			);
		}

		/**
		 * Built-in CAPTCHA tab.
		 *
		 * @return void
		 */
		public function builtin() {
			$this->render(
				[
					[
						'header' => [
							'heading'     => __( 'Built-in CAPTCHA', 'devdiggers-captcha' ),
							'description' => __( 'A self-hosted challenge drawn by your own server. No account, no keys, no cookies and nothing sent to a third party, so it needs no extra GDPR consent.', 'devdiggers-captcha' ),
						],
						'fields' => [
							$this->field(
								'select',
								'builtin_mode',
								__( 'Challenge', 'devdiggers-captcha' ),
								__( 'A quick sum is easiest for customers. Characters are harder for bots to guess.', 'devdiggers-captcha' ),
								[
									'options' => [
										'math' => __( 'Simple sum (7 + 4 =)', 'devdiggers-captcha' ),
										'text' => __( 'Distorted characters (K7M3P)', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'text', 'builtin_label', __( 'Label', 'devdiggers-captcha' ), __( 'Shown above the challenge.', 'devdiggers-captcha' ) ),
						],
					],
				],
				'builtin',
				'builtin'
			);
		}

		/**
		 * Google reCAPTCHA tab.
		 *
		 * @return void
		 */
		public function google() {
			$this->render(
				[
					[
						'header' => [
							'heading'        => __( 'Google reCAPTCHA', 'devdiggers-captcha' ),
							'description'    => __( 'Create keys for this domain in the reCAPTCHA admin console. v2 and v3 keys are different: keys made for one version do not work with the other.', 'devdiggers-captcha' ),
							'header_buttons' => [
								[
									'label'  => __( 'Get keys', 'devdiggers-captcha' ),
									'url'    => 'https://www.google.com/recaptcha/admin/create',
									'target' => '_blank',
								],
							],
						],
						'fields' => [
							$this->field(
								'select',
								'google_captcha_version',
								__( 'Version', 'devdiggers-captcha' ),
								__( 'v2 Checkbox shows the "I am not a robot" box. v2 Invisible only challenges suspicious visitors. v3 never interrupts anyone and scores every request instead.', 'devdiggers-captcha' ),
								[
									'id'      => 'ddwcac-google-captcha-version',
									'options' => [
										'v2_checkbox'  => __( 'v2 Checkbox', 'devdiggers-captcha' ),
										'v2_invisible' => __( 'v2 Invisible', 'devdiggers-captcha' ),
										'v3'           => __( 'v3 Invisible score', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'text', 'google_site_key', __( 'Site key', 'devdiggers-captcha' ), __( 'The public key for the version above.', 'devdiggers-captcha' ) ),
							$this->field( 'password', 'google_site_secret', __( 'Secret key', 'devdiggers-captcha' ), __( 'The private key. It never leaves your server.', 'devdiggers-captcha' ) ),
							$this->field(
								'select',
								'google_captcha_theme',
								__( 'Theme', 'devdiggers-captcha' ),
								__( 'Light or dark checkbox (v2 Checkbox only).', 'devdiggers-captcha' ),
								[
									'options'     => [
										'light' => __( 'Light', 'devdiggers-captcha' ),
										'dark'  => __( 'Dark', 'devdiggers-captcha' ),
									],
									'input_class' => [ 'ddwcac-google-v2-enable' ],
								]
							),
							$this->field(
								'select',
								'google_captcha_size',
								__( 'Size', 'devdiggers-captcha' ),
								__( 'Compact fits narrow sidebars and popups (v2 Checkbox only).', 'devdiggers-captcha' ),
								[
									'options'     => [
										'normal'  => __( 'Normal', 'devdiggers-captcha' ),
										'compact' => __( 'Compact', 'devdiggers-captcha' ),
									],
									'input_class' => [ 'ddwcac-google-v2-enable' ],
								]
							),
							$this->field(
								'checkbox',
								'google_disable_submit',
								__( 'Submit button', 'devdiggers-captcha' ),
								__( 'Keeps the submit button disabled until the box is ticked (v2 Checkbox only).', 'devdiggers-captcha' ),
								[
									'checkbox_label' => __( 'Disable submit until verified', 'devdiggers-captcha' ),
									'input_class'    => [ 'ddwcac-google-v2-enable' ],
								]
							),
							$this->field(
								'number',
								'google_v3_score',
								__( 'Minimum score', 'devdiggers-captcha' ),
								__( 'Scores run from 0.0 (bot) to 1.0 (human). Submissions below this are refused; 0.5 suits most stores (v3 only).', 'devdiggers-captcha' ),
								[
									'custom_attributes' => [
										'min'  => '0',
										'max'  => '1',
										'step' => '0.1',
									],
									'input_class'       => [ 'ddwcac-google-v3-enable' ],
								]
							),
							$this->field(
								'checkbox',
								'google_hide_badge',
								__( 'Badge', 'devdiggers-captcha' ),
								__( 'Hides the floating badge and shows Google\'s required notice under the form instead, as Google allows (v3 only).', 'devdiggers-captcha' ),
								[
									'checkbox_label' => __( 'Replace the badge with a text notice', 'devdiggers-captcha' ),
									'input_class'    => [ 'ddwcac-google-v3-enable' ],
								]
							),
							$this->field(
								'select',
								'google_domain',
								__( 'Script domain', 'devdiggers-captcha' ),
								__( 'Use recaptcha.net where google.com is blocked, for example in China.', 'devdiggers-captcha' ),
								[
									'options' => [
										'google.com'    => 'google.com',
										'recaptcha.net' => 'recaptcha.net',
									],
								]
							),
						],
					],
				],
				'google',
				'google'
			);
		}

		/**
		 * Cloudflare Turnstile tab.
		 *
		 * @return void
		 */
		public function cloudflare() {
			$this->render(
				[
					[
						'header' => [
							'heading'        => __( 'Cloudflare Turnstile', 'devdiggers-captcha' ),
							'description'    => __( 'Free, privacy-first and usually invisible: most customers never click anything. Your site does not need to use Cloudflare.', 'devdiggers-captcha' ),
							'header_buttons' => [
								[
									'label'  => __( 'Get keys', 'devdiggers-captcha' ),
									'url'    => 'https://dash.cloudflare.com/?to=/:account/turnstile', // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- A link to the Cloudflare dashboard, nothing is loaded from it.
									'target' => '_blank',
								],
							],
						],
						'fields' => [
							$this->field( 'text', 'cloudflare_site_key', __( 'Site key', 'devdiggers-captcha' ), __( 'From your Turnstile widget settings.', 'devdiggers-captcha' ) ),
							$this->field( 'password', 'cloudflare_site_secret', __( 'Secret key', 'devdiggers-captcha' ), __( 'The private key. It never leaves your server.', 'devdiggers-captcha' ) ),
							$this->field(
								'select',
								'cloudflare_captcha_theme',
								__( 'Theme', 'devdiggers-captcha' ),
								__( 'Auto follows the visitor\'s light or dark mode.', 'devdiggers-captcha' ),
								[
									'options' => [
										'auto'  => __( 'Auto', 'devdiggers-captcha' ),
										'light' => __( 'Light', 'devdiggers-captcha' ),
										'dark'  => __( 'Dark', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field(
								'select',
								'cloudflare_captcha_size',
								__( 'Size', 'devdiggers-captcha' ),
								__( 'Flexible stretches to the width of the form.', 'devdiggers-captcha' ),
								[
									'options' => [
										'normal'   => __( 'Normal', 'devdiggers-captcha' ),
										'flexible' => __( 'Flexible', 'devdiggers-captcha' ),
										'compact'  => __( 'Compact', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'checkbox', 'cloudflare_disable_submit', __( 'Submit button', 'devdiggers-captcha' ), __( 'Keeps the submit button disabled until Turnstile has verified the visitor.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Disable submit until verified', 'devdiggers-captcha' ) ] ),
						],
					],
				],
				'cloudflare',
				'cloudflare'
			);
		}

		/**
		 * HCaptcha tab.
		 *
		 * @return void
		 */
		public function hcaptcha() {
			$this->render(
				[
					[
						'header' => [
							'heading'        => __( 'hCaptcha', 'devdiggers-captcha' ),
							'description'    => __( 'A privacy-focused alternative to reCAPTCHA, popular with stores serving the EU.', 'devdiggers-captcha' ),
							'header_buttons' => [
								[
									'label'  => __( 'Get keys', 'devdiggers-captcha' ),
									'url'    => 'https://dashboard.hcaptcha.com/sites',
									'target' => '_blank',
								],
							],
						],
						'fields' => [
							$this->field( 'text', 'h_site_key', __( 'Site key', 'devdiggers-captcha' ), __( 'From your hCaptcha site settings.', 'devdiggers-captcha' ) ),
							$this->field( 'password', 'h_site_secret', __( 'Secret key', 'devdiggers-captcha' ), __( 'Your account secret. It never leaves your server.', 'devdiggers-captcha' ) ),
							$this->field(
								'select',
								'h_captcha_theme',
								__( 'Theme', 'devdiggers-captcha' ),
								__( 'Light or dark widget.', 'devdiggers-captcha' ),
								[
									'options' => [
										'light' => __( 'Light', 'devdiggers-captcha' ),
										'dark'  => __( 'Dark', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field(
								'select',
								'h_captcha_size',
								__( 'Size', 'devdiggers-captcha' ),
								__( 'Compact fits narrow sidebars and popups.', 'devdiggers-captcha' ),
								[
									'options' => [
										'normal'  => __( 'Normal', 'devdiggers-captcha' ),
										'compact' => __( 'Compact', 'devdiggers-captcha' ),
									],
								]
							),
							$this->field( 'checkbox', 'h_disable_submit', __( 'Submit button', 'devdiggers-captcha' ), __( 'Keeps the submit button disabled until the challenge is solved.', 'devdiggers-captcha' ), [ 'checkbox_label' => __( 'Disable submit until verified', 'devdiggers-captcha' ) ] ),
						],
					],
				],
				'hcaptcha',
				'h'
			);
		}


		/**
		 * Live preview with a key test, shown above the provider tab's Save button.
		 *
		 * @param string $type Provider.
		 * @return string
		 */
		protected function ddwcac_get_preview( $type ) {
			$ready = ddwcac_is_provider_ready( $type, $this->config );
			ob_start();
			?>
			<div class="ddfw-fields-section ddwcac-preview" data-type="<?php echo esc_attr( $type ); ?>">
				<div class="ddfw-fields-section-header">
					<h3><?php esc_html_e( 'Live preview & key test', 'devdiggers-captcha' ); ?></h3>
					<p><?php esc_html_e( 'This is the widget your customers see, using the saved settings. Solve it and press Test to confirm the provider accepts your keys before you rely on them.', 'devdiggers-captcha' ); ?></p>
				</div>
				<?php if ( $ready ) : ?>
					<div class="ddwcac-preview-stage">
						<?php echo wp_kses( ddwcac_get_captcha_field( '', $type, true ), ddwcac_kses_captcha() ); ?>
					</div>
					<p class="ddwcac-preview-actions">
						<button type="button" class="button button-primary ddwcac-preview-test"><?php esc_html_e( 'Test', 'devdiggers-captcha' ); ?></button>
						<span class="ddwcac-preview-result" role="status" aria-live="polite"></span>
					</p>
				<?php else : ?>
					<div class="ddwcac-dash-empty"><strong><?php esc_html_e( 'Save a site key and secret key to see the preview.', 'devdiggers-captcha' ); ?></strong></div>
				<?php endif; ?>
			</div>
			<?php
			return ob_get_clean();
		}

		/**
		 * Field definition with the saved value. Multi-selects get the [] name and a clearing input.
		 *
		 * @param string $type        Field type.
		 * @param string $key         Option key without prefix.
		 * @param string $label       Label.
		 * @param string $description Description.
		 * @param array  $extra       Extra framework args.
		 * @return array
		 */
		protected function field( $type, $key, $label, $description, $extra = [] ) {
			$value = $this->config[ $key ] ?? ddwcac_get_option_defaults()[ $key ] ?? '';
			$name  = '_ddwcac_' . $key;

			if ( is_array( $value ) ) {
				$name                      .= '[]';
				$extra['custom_attributes'] = array_merge( [ 'multiple' => 'multiple' ], $extra['custom_attributes'] ?? [] );
				$this->hidden              .= '<input type="hidden" name="_ddwcac_' . esc_attr( $key ) . '[]" value="" />';
			}

			if ( ! empty( $extra['placeholder'] ) && 'select' === $type ) {
				$extra['custom_attributes']['data-placeholder'] = $extra['placeholder'];
			}

			return array_merge(
				[
					'type'        => $type,
					'id'          => 'ddwcac-' . str_replace( '_', '-', $key ),
					'name'        => $name,
					'label'       => $label,
					'description' => $description,
					'value'       => $value,
				],
				$extra
			);
		}

		/**
		 * Upgrade card for a section that is Pro from top to bottom.
		 *
		 * @param string   $image       Screenshot name in assets/images/pro.
		 * @param string   $heading     Heading.
		 * @param string   $description Description.
		 * @param string[] $features    Feature bullets.
		 * @return string
		 */
		protected function pro_card( $image, $heading, $description, $features ) {
			return ddfw_get_upgrade_to_pro_section(
				[
					'image_url'     => ddwcac_get_pro_image( $image ),
					'heading'       => $heading,
					'description'   => $description,
					'list_features' => $features,
					'upgrade_url'   => 'https://devdiggers.com/product/woocommerce-advanced-captcha/',
				]
			);
		}

		/**
		 * Render a tab's sections inside its own settings group.
		 *
		 * @param array  $sections Sections.
		 * @param string $group    Tab key.
		 * @param string $preview  Provider whose live preview goes last, above Save.
		 * @return void
		 */
		protected function render( $sections, $group, $preview = '' ) {
			$sections[0]['after_header_html'] = $this->hidden . ( $sections[0]['after_header_html'] ?? '' );
			$this->hidden                     = '';

			if ( $preview ) {
				$sections[] = [ 'after_header_html' => $this->ddwcac_get_preview( $preview ) ];
				add_filter( 'ddfw_kses_allowed_form_html', [ $this, 'ddwcac_allow_captcha_html' ] );
			}

			// A tab with no settings of its own (only Pro cards) gets no form, so no Save button posts to an unregistered group.
			$has_settings = ! empty( \DDWCAdvancedCAPTCHA\Includes\Admin\DDWCAC_Admin_Functions::GROUPS[ $group ] );

			( new DDFW_Layout() )->get_form_section_layout( $sections, $has_settings ? "ddwcac-{$group}-configuration-fields" : '' );

			remove_filter( 'ddfw_kses_allowed_form_html', [ $this, 'ddwcac_allow_captcha_html' ] );
		}

		/**
		 * Let the framework keep the CAPTCHA widget markup (SVG text, positioning) in the preview.
		 *
		 * @param array $allowed Allowed HTML.
		 * @return array
		 */
		public function ddwcac_allow_captcha_html( $allowed ) {
			foreach ( ddwcac_kses_captcha() as $tag => $attributes ) {
				$allowed[ $tag ] = array_merge( $allowed[ $tag ] ?? [], $attributes );
			}

			return $allowed;
		}
	}
}
