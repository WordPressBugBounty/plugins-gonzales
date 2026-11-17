<?php

define( 'ABSPATH', __DIR__ . '/' );

$current_user_allowed = false;
$tests_completed      = false;

// An action that runs ends the request with exit; fail instead of stopping silently.
register_shutdown_function(
	function () {
		global $tests_completed;

		if ( ! $tests_completed ) {
			fwrite( STDERR, "Admin page capability tests stopped early.\n" );
			exit( 1 );
		}
	}
);
$registered_capability = null;

function apply_filters( $hook, $value ) {
	return $value;
}

function current_user_can( $capability ) {
	global $current_user_allowed;

	return $current_user_allowed;
}

function wp_die( $message = '', $title = '', $args = array() ) {
	throw new RuntimeException( (string) $message, isset( $args['response'] ) ? (int) $args['response'] : 0 );
}

function get_post_type_object( $post_type ) {
	return (object) array(
		'cap' => (object) array(
			'edit_posts' => 'edit_' . $post_type . 's',
		),
	);
}

function add_submenu_page( $parent, $page_title, $menu_title, $capability ) {
	global $registered_capability;
	$registered_capability = $capability;
}

function add_menu_page( $page_title, $menu_title, $capability ) {
	global $registered_capability;
	$registered_capability = $capability;
}

function add_action() {
}

function admin_url( $path = '' ) {
	return 'https://example.test/wp-admin/' . $path;
}

function network_admin_url( $path = '' ) {
	return admin_url( $path );
}

class Wbcr_FactoryPages480_Page {
	public $id;
	public $plugin;
	protected $request;
	protected $scripts;
	protected $styles;

	public function __construct( $plugin = null ) {
	}

	public function assets( $scripts, $styles ) {
	}
}

class Test_Request {
	private $values;

	public function __construct( array $values ) {
		$this->values = $values;
	}

	public function get( $name, $default = null ) {
		return array_key_exists( $name, $this->values ) ? $this->values[ $name ] : $default;
	}

	public function getAll() {
		return $this->values;
	}
}

class Test_Plugin {
	public function getPluginName() {
		return 'wbcr_gonzales';
	}
}

class Test_Asset_List {
	public function isEmpty() {
		return true;
	}
}

require dirname( __DIR__ ) . '/libs/factory/pages/includes/admin-page.class.php';

class Test_Admin_Page extends Wbcr_FactoryPages480_AdminPage {
	public $executions = 0;

	public function __construct() {
	}

	public function initialize( array $request ) {
		$this->id      = 'settings';
		$this->plugin  = new Test_Plugin();
		$this->request = new Test_Request( $request );
		$this->scripts = new Test_Asset_List();
		$this->styles  = new Test_Asset_List();
	}

	public function executeByName( $action ) {
		++$this->executions;
	}
}

function assert_same( $expected, $actual, $message ) {
	if ( $expected !== $actual ) {
		throw new RuntimeException( $message . ': expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) );
	}
}

$ajax_page = new Test_Admin_Page();
$ajax_page->initialize(
	array(
		'fy_page'   => 'settings',
		'fy_plugin' => 'wbcr_gonzales',
		'fy_action' => 'index',
		'fy_ajax'   => true,
	)
);

try {
	$ajax_page->connect();
	throw new RuntimeException( 'Unauthorized direct action was not rejected.' );
} catch ( RuntimeException $error ) {
	assert_same( 403, $error->getCode(), 'Unauthorized direct action response' );
}

assert_same( 0, $ajax_page->executions, 'Unauthorized direct action execution count' );
assert_same( 'manage_options', $ajax_page->capabilitiy, 'Default page capability' );

$normal_page = new Test_Admin_Page();
$normal_page->initialize( array( 'page' => 'settings-wbcr_gonzales' ) );
$normal_page->connect();

assert_same( 0, $normal_page->executions, 'Unauthorized registered-page execution count' );
assert_same( 'manage_options', $registered_capability, 'Registered menu capability' );

$post_type_page                 = new Test_Admin_Page();
$post_type_page->menu_post_type = 'book';
$post_type_page->initialize( array() );
$post_type_page->connect();

assert_same( 'edit_books', $post_type_page->capabilitiy, 'Post type page capability' );

$current_user_allowed = true;

$allowed_page = new Test_Admin_Page();
$allowed_page->initialize( array( 'page' => 'settings-wbcr_gonzales' ) );
$allowed_page->connect();

assert_same( 1, $allowed_page->executions, 'Authorized registered-page execution count' );

$tests_completed = true;
echo "Admin page capability tests passed.\n";
