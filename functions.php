<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );







/****************************************************************
 * Enqueue CSS and JS files -> ends
****************************************************************/
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
		
		// CSS
		wp_enqueue_style(
			'child-style',
			get_stylesheet_directory_uri() . '/assets/css/child-style.css',
			array(), // dependencies (optional)
			filemtime(get_stylesheet_directory() . '/assets/css/child-style.css') // cache-busting
		);

		// JS
		wp_enqueue_script(
			'child-main',
			get_stylesheet_directory_uri() . '/assets/js/child-main.js',
			array('jquery'), // load after jQuery
			filemtime(get_stylesheet_directory() . '/assets/js/child-main.js'), // cache-busting
			true // load in footer
		);
		
		wp_enqueue_script(
            'admin-main',
            get_stylesheet_directory_uri() . '/assets/js/admin-main.js',
            ['jquery'],
            '1.0',
            true
        );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

function admin_enqueue_scripts_callback($hook) {
	wp_enqueue_style(
		'admin-style',
		get_stylesheet_directory_uri() . '/assets/css/admin-style.css',
		array(), // dependencies (optional)
		filemtime(get_stylesheet_directory() . '/assets/css/admin-style.css') // cache-busting
	);
	
	
    wp_enqueue_script(
       'admin-main',
       get_stylesheet_directory_uri() . '/assets/js/admin-main.js',
       ['jquery'],
       '1.0',
       true
    );
	
    wp_enqueue_style(
        'great-vibes-font',
        'https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap',
        [],
        null
    );

}
add_action('admin_enqueue_scripts', 'admin_enqueue_scripts_callback');


/****************************************************************
 * Enqueue CSS and JS files -> starts
****************************************************************/







/****************************************************************
 * Redirect frontend pages to wp/admin -> starts
****************************************************************/

function redirect_frontend_to_admin() {
    // Don't run for admin, AJAX, REST, CLI, cron, or theme/plugin editors
    if (
        is_admin() ||
        ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ||
        ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ||
        ( defined( 'WP_CLI' ) && WP_CLI ) ||
        ( defined( 'DOING_CRON' ) && DOING_CRON ) ||
        strpos( $_SERVER['REQUEST_URI'], '/wp-json/' ) !== false ||
        strpos( $_SERVER['REQUEST_URI'], '/wp-admin/theme-editor.php' ) !== false ||
        strpos( $_SERVER['REQUEST_URI'], '/wp-admin/plugin-editor.php' ) !== false
    ) {
        return;
    }

    // Only redirect real frontend requests (GET requests from browsers)
    if ( !is_user_logged_in() && $_SERVER['REQUEST_METHOD'] === 'GET' ) {
        wp_redirect( admin_url() );
        exit;
    }
}
add_action( 'template_redirect', 'redirect_frontend_to_admin' );


/****************************************************************
 * Redirect frontend pages to wp/admin -> ends
****************************************************************/








/****************************************************************
 * Post Take Over Lock Removal -> starts
****************************************************************/


add_filter('wp_check_post_lock_window', '__return_false');


/****************************************************************
 * Post Tak Over Lock Removal -> ends
****************************************************************/





/****************************************************************
 * Signle Sign On links -> starts
****************************************************************/
function get_signle_sign_on_link_for_post($user_id, $post_id) {
    $user = get_userdata($user_id);

    // Reuse token if it already exists
    $token = get_user_meta($user_id, '_magic_login_token', true);

    if (empty($token)) {
        $token = wp_generate_password(32, false);
        update_user_meta($user_id, '_magic_login_token', $token);
    }

    $link = add_query_arg([
        'login_key' => $token,
        'post_id'   => $post_id
    ], admin_url('post.php?action=edit&post=' . $post_id));

	return $link;
}

function authenticate_via_magic_link() {
    if (isset($_GET['login_key']) && isset($_GET['post_id'])) {
        $token   = sanitize_text_field($_GET['login_key']);
        $post_id = intval($_GET['post_id']);

        // Find user with matching token
        $users = get_users([
            'meta_key'   => '_magic_login_token',
            'meta_value' => $token,
            'number'     => 1,
            'fields'     => 'all'
        ]);

        if (!empty($users)) {
            $user = $users[0];

            // Login user
            wp_set_current_user($user->ID);
            wp_set_auth_cookie($user->ID);

            // Redirect to edit page
            wp_safe_redirect(admin_url("post.php?post={$post_id}&action=edit"));
            exit;
        }

        wp_die('Invalid login link.');
    }
}
add_action('init', 'authenticate_via_magic_link');


/****************************************************************
 * Signle Sign On links -> ends
****************************************************************/








/****************************************************************
 * TCPDF Class -> starts
****************************************************************/
$tcpdf_path = get_stylesheet_directory() . '/vendor/tcpdf/tcpdf.php';

if ( file_exists( $tcpdf_path ) ) {
    require_once $tcpdf_path;

    class MYPDF extends TCPDF {
        // Page header
        public function Header() {
            $hhtml = '';
            $this->writeHTML($hhtml, true, false, true, false, '');
        }

        // Page footer
        public function Footer() {
            $fhtml = '';
            $this->writeHTML($fhtml, true, false, true, false, '');
        }
    }

} else {
    error_log('TCPDF library not found at: ' . $tcpdf_path);
}




/****************************************************************
 * TCPDF Class -> starts
****************************************************************/













/****************************************************************
 * Redirect users to login page always -> ends
****************************************************************/

// add_action('template_redirect', function () {
//     if (!is_user_logged_in()) {
//         // Allow login, registration, and password reset pages
//         if (!is_page('login') && !is_page('register') && !is_page('lost-password') && !is_page('my-account')) {
//             auth_redirect(); // Redirects to wp-login.php automatically
//         }
//     }
// });

// // Redirect users to dashboard after login
// add_filter('login_redirect', function ($redirect_to, $request, $user) {
//     return admin_url(); // Always go to dashboard
// }, 10, 3);

/****************************************************************
 * Redirect users to login page always -> ends
****************************************************************/






/****************************************************************
 * Redirect logged-in users to jobs page always -> starts
****************************************************************/

function redirect_from_dashboard_to_jobs() {
    global $pagenow;

    // Only act when user is on the Dashboard (index.php in admin)
    if ( $pagenow === 'index.php' || $pagenow === 'profile.php' ) {
        // Optional: only for a specific role
        // $user = wp_get_current_user();
        // if ( in_array( 'operator', (array) $user->roles, true ) ) {
        //     wp_safe_redirect( admin_url( 'edit.php?post_type=job' ) );
        //     exit;
        // }

        // For all users:
        $current_date = date('Y-m-d');

		// Build the dynamic URL
		$url = admin_url("edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date={$current_date}&filter_action=Filter&paged=1&action2=-1");
        wp_safe_redirect( $url );
        exit;
    }
}
add_action( 'admin_init', 'redirect_from_dashboard_to_jobs' );



/****************************************************************
 * Redirect logged-in users to jobs page always -> ends
****************************************************************/









/****************************************************************
 * Add submenu under Users -> starts
****************************************************************/

function add_sub_menu_to_users() {
    // Add submenu under Users
    add_users_page(
        'Owners', // Page title
        'Owners', // Menu title
        'list_users',   // Capability
        'users.php?role=owner', // Menu slug
        ''
    );
    add_users_page(
        'Customers', // Page title
        'Customers', // Menu title
        'list_users',   // Capability
        'users.php?role=customer', // Menu slug
        ''
    );
    add_users_page(
        'Operators', // Page title
        'Operators', // Menu title
        'list_users',   // Capability
        'users.php?role=operator', // Menu slug
        ''
    );
    add_users_page(
        'Sales Agent', // Page title
        'Sales Agent', // Menu title
        'list_users',   // Capability
        'users.php?role=sales_agent', // Menu slug
        ''
    );
    add_users_page(
        'Helpers', // Page title
        'Helpers', // Menu title
        'list_users',   // Capability
        'users.php?role=helper', // Menu slug
        ''
    );
    add_users_page(
        'Viewers', // Page title
        'Viewers', // Menu title
        'list_users',   // Capability
        'users.php?role=viewer', // Menu slug
        ''
    );
}
add_action('admin_menu', 'add_sub_menu_to_users' );

/****************************************************************
 * Add submenu under Users -> ends
****************************************************************/









/****************************************************************
 * Admin Popup -> starts
****************************************************************/

function admin_popup_in_admin_footer() {
    ?>
    <!-- Popup HTML -->
    <div id="admin-popup" style="display:none;">
        <div class="popup-overlay"></div>
        <div class="popup-content">
            <span class="close-popup">&times;</span>
            <iframe id="admin-popup-iframe" src="" frameborder="0"></iframe>
        </div>
    </div>
<?php
}
add_action('admin_footer', 'admin_popup_in_admin_footer');

/****************************************************************
 * Admin Popup -> ends
****************************************************************/








/****************************************************************
 * Hide ACF fields based on User Roles -> starts
****************************************************************/

function hide_acf_fields_based_on_user_roles() {
    // Get current user
    $user = wp_get_current_user();
	$roles = (array) $user->roles;

    // Check role
    if ( in_array( 'customer', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
			body.post-type-job.post-php .acf-field,
			#job-order-attributediv{
				display: none;
			}
			body.post-type-job.post-php .acf-field[data-name="customer_acknowledgement"],
			body.post-type-job.post-php .acf-field[data-name="email_pdf_copy_to_customer"],
			body.post-type-job.post-php .acf-field[data-name="signature"]{
				display: block;
			}
        </style>';
    }
	
	if ( in_array( 'owner', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
			li#menu-posts,
			li#menu-comments,
			li#menu-tools,
			li#toplevel_page_loginpress-settings,
			#toplevel_page_hello-elementor,
			#menu-appearance,
			#menu-settings,
			#toplevel_page_edit-post_type-acf-field-group,
			#toplevel_page_wp-mail-smtp,
			#toplevel_page_wpide,
			#role > option:nth-child(7),
			#role > option:nth-child(8),
			#role > option:nth-child(9),
			#role > option:nth-child(10),
			#role > option:nth-child(11),
			#role > option:nth-child(12){
			display: none;
			}
        </style>';
    }
	
	if ( in_array( 'sales_agent', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
			li#menu-posts,
			li#menu-comments,
			li#menu-tools,
			li#toplevel_page_loginpress-settings,
			#toplevel_page_hello-elementor,
			#menu-appearance,
			#menu-settings,
			#toplevel_page_edit-post_type-acf-field-group,
			#toplevel_page_wp-mail-smtp,
			#toplevel_page_wpide,
			#toplevel_page_pmxi-admin-home,
			#role > option:nth-child(7),
			#role > option:nth-child(8),
			#role > option:nth-child(9),
			#role > option:nth-child(10),
			#role > option:nth-child(11),
			#role > option:nth-child(12){
			display: none;
			}
        </style>';
    }
	
	
	
	
	
	// Check if current user is admin or owner
    $is_admin_like = in_array('administrator', $roles, true) || in_array('owner', $roles, true);
	if ( $is_admin_like ) : ?>
		<style>
			body.post-type-job .wrap .page-title-action:nth-child(2) {
				display: inline-block !important;
			}
		</style>
	<?php endif; ?>


    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            <?php if ($is_admin_like) : ?>
                // Admin / Manager view
                if ($('body.post-type-job.post-php .page-title-action').length) {
                    $('body.post-type-job.post-php .page-title-action').after(`
                        <a href="/wp-admin/edit.php?post_type=job" class="page-title-action">View All Jobs</a>
                        <a href="#" class="page-title-action job-pdf-download">Download Job Order</a>
                        <a href="" class="page-title-action">Refresh Status</a>
                        <div style="margin-top: 5px;">
                            <a href="#" page="/wp-admin/user-new.php?role=customer" class="page-title-action add-new-item">Add Customer</a>
                            <a href="#" page="/wp-admin/user-new.php" class="page-title-action add-new-item">Add Employee</a>
                        </div>
                    `);
                }

                if ($('body.post-type-job.edit-php .page-title-action').length) {
                    $('body.post-type-job.edit-php .page-title-action').after(`
                        <a href="" class="page-title-action">Refresh Status</a>
                        <a href="#" page="/wp-admin/user-new.php?role=customer" class="page-title-action add-new-item">Add Customer</a>
                        <a href="#" page="/wp-admin/user-new.php" class="page-title-action add-new-item">Add Employee</a>
                    `);
                }
			
			
				// Appending Add Buttons for CPT fields and User Fields
				$('body.post-type-job.post-php .acf-field-select[data-name="customer"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=customer">Add Customer</a>');
				$('body.post-type-job.post-php .acf-field-select[data-name="operator"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=operator">Add Operator</a>');
				$('body.post-type-job.post-php .acf-field-user[data-name="sales_agent"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=sales_agent">Add Sales Agent</a>');
				$('body.post-type-job.post-php .acf-field-post-object[data-name="company"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/post-new.php?post_type=company">Add Company</a>');
				$('body.post-type-job.post-php .acf-field-select[data-name="work_type"] .acf-label').append('<a href="#" class="add-new-item add-work-type-btn" page="#">Add Work Type</a>');
			
			
            <?php else : ?>
                // Customer / operator view
                if ($('body.post-type-job.post-php .page-title-action').length) {
                    $('body.post-type-job.post-php .page-title-action').after(`
                        <a href="/wp-admin/edit.php?post_type=job" class="page-title-action">View All Jobs</a>
                        <a href="#" class="page-title-action job-pdf-download">Download Job Order</a>
                    `);
                }
            <?php endif; ?>
        });
    </script>
<?php
}
add_action( 'admin_head', 'hide_acf_fields_based_on_user_roles' );



/****************************************************************
 * Hide ACF fields based on User Roles -> ends
****************************************************************/











/****************************************************************
 * Auto select all companies when creating new user -> starts
****************************************************************/
function auto_select_all_companies_when_creating_new_user($value, $post_id, $field) {
    // If value already exists (editing), keep it
    if (!empty($value)) {
        return $value;
    }

    // Get all posts from the related post type
    $args = array(
        'post_type'      => 'company', // Change this to your related post type
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
    );

    $all_posts = get_posts($args);

    // Return all post IDs as default selection
    return $all_posts;
}
add_filter('acf/load_value/name=select_what_company_this_customer_belongs_to', 'auto_select_all_companies_when_creating_new_user' , 10, 3);

/****************************************************************
 * Auto select all companies when creating new user -> ends
****************************************************************/












/***********************************************************************
 * Dynamically make the field Notes (Work Descrioption) read-only -> starts
***********************************************************************/
function job_fields_readonly($field) {
    // Get current user
    $user = wp_get_current_user();

    // Allowed roles (who can edit specific fields)
    $allowed_roles = array('administrator', 'owner');

    // Fields to make readonly for non-allowed users
    $readonly_fields = array(
        'customer_acknowledgement',
		'job_status',
        'company',
        'location',
        'work_type',
        'operator',
        'customer',
        'sales_agent',
		'helper',
        'job_date',
        'po_number',
        'job_number',
        'notes',
        'city',
        'state',
        'phone',
        'forman'
    );

    // 🔹 If user is a helper → disable all fields
    if (in_array('helper', (array) $user->roles, true)) {
        $field['readonly'] = 1;
        $field['disabled'] = 1;
        return $field;
    }

    // 🔹 Otherwise, check normal readonly logic
    if (in_array($field['name'], $readonly_fields, true) && !array_intersect($allowed_roles, (array) $user->roles)) {
        $field['readonly'] = 1;
        $field['disabled'] = 1;
    }

    return $field;
}
add_filter('acf/load_field', 'job_fields_readonly');




function job_fields_readonly_js() {
	$user = wp_get_current_user();

	// ✅ Apply only for helper or viewer
	if (in_array('helper', (array) $user->roles, true) || in_array('viewer', (array) $user->roles, true)) {
		?>
		<script>
		jQuery(document).ready(function ($) {
			// Add disabled attribute to all radio & checkbox fields
			$('.acf-field input[type="radio"], .acf-field input[type="checkbox"]').attr('disabled', true);
			$('.acf-field[data-name="signature"] button').hide();
		});
		</script>
		<?php
	}
}
add_action('admin_head', 'job_fields_readonly_js');




/***********************************************************************
 * Dynamically make the field (Operator Descrioption) read-only -> starts
***********************************************************************/









/****************************************************************
 * Auto refresh Job edit screen every 5 minutes -> starts
****************************************************************/

function auto_refresh_job_edit_screen() {
    global $post;

    // Check if it's a 'job' post type
    if ($post && $post->post_type === 'job') {
        ?>
        <script type="text/javascript">
            (function() {
                // 5 minutes = 300000 milliseconds
                const refreshInterval = 300000;

                setTimeout(() => {
                    console.log("Auto-refreshing Job edit page...");
                    location.reload();
                }, refreshInterval);
            })();
        </script>
        <?php
    }
}
add_action('admin_footer-post.php', 'auto_refresh_job_edit_screen' );

/****************************************************************
 * Auto refresh Job edit screen every 5 minutes -> ends
****************************************************************/









/****************************************************************
 * Show operators, helpers, customers only assigned jobs -> starts
****************************************************************/
function filter_jobs_by_assigned_operator( $query ) {
    global $pagenow;

    // Only affect admin list table for 'job' post type main query
    if ( ! is_admin() || $pagenow !== 'edit.php' || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->get( 'post_type' ) !== 'job' ) {
        return;
    }

    $user_id = get_current_user_id();
    if ( ! $user_id ) {
        $query->set( 'post__in', array( 0 ) );
        return;
    }

    $user  = wp_get_current_user();
    $roles = (array) $user->roles;

    // Let admin-like roles see all jobs
    if ( current_user_can( 'administrator' ) || in_array( 'owner', $roles, true ) || in_array( 'viewer', $roles, true ) ) {
        return;
    }

    // Prepare meta_query
    $meta_query = array( 'relation' => 'OR' );

    // Helper function to create both '=' and 'LIKE' comparisons
    $build_meta_check = function( $meta_key ) use ( $user_id ) {
        return array(
            'relation' => 'OR',
            array(
                'key'     => $meta_key,
                'value'   => $user_id,
                'compare' => '=',
            ),
            array(
                'key'     => $meta_key,
                'value'   => '"' . $user_id . '"',
                'compare' => 'LIKE',
            ),
        );
    };

    // Add field conditions based on user roles
    if ( in_array( 'operator', $roles, true ) ) {
        $meta_query[] = $build_meta_check( 'operator' );
    }

    if ( in_array( 'customer', $roles, true ) ) {
        $meta_query[] = $build_meta_check( 'customer' );
    }

    if ( in_array( 'helper', $roles, true ) ) {
        $meta_query[] = $build_meta_check( 'helper' );
    }

    // If user has no matching role, show nothing
    if ( count( $meta_query ) === 1 ) {
        $query->set( 'post__in', array( 0 ) );
        return;
    }

    // Apply to query
    $query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'filter_jobs_by_assigned_operator' );



/****************************************************************
 * Show operators only assigned jobs -> ends
****************************************************************/




/****************************************************************
 * Add Job CPT All Custom Capabillities to Admin Role -> starts
****************************************************************/

add_action('admin_init', function () {
    $role = get_role('administrator');
    if ($role) {
        $caps = [
            'read_job',
            'read_private_jobs',
            'edit_job',
            'edit_jobs',
            'edit_others_jobs',
            'edit_published_jobs',
            'publish_jobs',
            'delete_job',
            'delete_jobs',
            'delete_others_jobs',
            'delete_published_jobs',
        ];
        foreach ($caps as $cap) {
            if (!$role->has_cap($cap)) {
                $role->add_cap($cap);
            }
        }
    }
});


/****************************************************************
 * Add Job CPT All Custom Capabillities to Admin Role -> starts
****************************************************************/









/*************************************************************************
 * Update Work Type, Locations for chosen company on Job Posts -> starts
*************************************************************************/

function get_company_specfic_fields_data() {
    $company_id  = intval($_POST['company_id']);
    $post_id     = intval($_POST['post_id']); // current post ID from JS
    $locations   = [];
    $services    = [];
    $operators     = [];
	$customers   = [];
	$helpers   = [];

    if ($company_id) {
        // Get services repeater from Company
        if (have_rows('services', $company_id)) {
            while (have_rows('services', $company_id)) {
                the_row();
                $services[] = get_sub_field('service'); // Adjust subfield name if needed
            }
        }

        // Get locations repeater from Company
        if (have_rows('locations', $company_id)) {
            while (have_rows('locations', $company_id)) {
                the_row();
                $locations[] = get_sub_field('location_name'); // Adjust subfield name if needed
            }
        }

        // Get operators of the selected company
        $users = get_users([
			'role' => 'operator',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);

        foreach ($users as $user) {
            $operators[] = [
                'id'   => $user->ID,
                'text' => $user->user_login . ' (' . $user->display_name . ')',
				'truck_number' => get_field( 'truck_number' , 'user_'.$user->ID)
            ];
        }
		
		
		// Get customers of the selected company
        $users = get_users([
			'role' => 'customer',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);

        foreach ($users as $user) {
            $customers[] = [
                'id'   => $user->ID,
                'text' => $user->user_login . ' (' . $user->display_name . ')',
				'company' => get_field( 'company' , 'user_'.$user->ID)
            ];
        }
		
		
		// Get helpers of the selected company
        $users = get_users([
			'role' => 'helper',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);

        foreach ($users as $user) {
            $helpers[] = [
                'id'   => $user->ID,
                'text' => $user->user_login . ' (' . $user->display_name . ')',
				'company' => get_field( 'company' , 'user_'.$user->ID)
            ];
        }
    }

    // Get saved values for current post
    $saved_location = $post_id ? get_field('location', $post_id) : '';
    $saved_work_type = $post_id ? get_field('work_type', $post_id) : '';
    $saved_operator = $post_id ? get_field('operator', $post_id) : '';
	$saved_trucknumber = $post_id ? get_field('trucknumber', $post_id) : '';
	$saved_customer = $post_id ? get_field('customer', $post_id) : '';
	$saved_helper = $post_id ? get_field('helper', $post_id) : '';

    // Send back structured JSON data
    wp_send_json_success([
        'locations' => [
            'options' => $locations,
            'saved'   => $saved_location,
        ],
        'services' => [
            'options' => $services,
            'saved'   => $saved_work_type,
        ],
        'operators' => [
            'options' => $operators,
            'saved'   => $saved_operator,
			'saved_trucknumber' => $saved_trucknumber
        ],
        'customers' => [
            'options' => $customers,
            'saved'   => $saved_customer,
        ],
        'helpers' => [
            'options' => $helpers,
            'saved'   => $saved_helper,
        ],
    ]);
}
add_action('wp_ajax_get_company_specfic_fields_data', 'get_company_specfic_fields_data');




/****************************************************************
 * Update Work Type for chosen company on Job Posts -> ends
****************************************************************/






/*************************************************************************
 * Update Formans based on chosen customer on Job Posts -> starts
*************************************************************************/

function get_customer_specfic_data() {
    $customer_id  = intval($_POST['customer_id']);
    $post_id      = intval($_POST['post_id']); // current post ID from JS
    $formans   = [];

    if ($customer_id) {
        // Get formans repeater from Company
        if (have_rows('formans', 'user_'.$customer_id)) {
            while (have_rows('formans', 'user_'.$customer_id)) {
                the_row();

                $name  = get_sub_field('name');
                $phone = get_sub_field('phone');

                // Build formatted string safely
                $formans[] = trim($name . ($phone ? " ({$phone})" : ''));
            }
        }
    }

    // Get saved values for current post
    $saved_formans = $post_id ? get_field('job_site_information_forman', $post_id) : '';

    // Send back structured JSON data
    wp_send_json_success([
        'formans' => [
            'options' => $formans,
            'saved'   => $saved_formans,
        ],
    ]);
}
add_action('wp_ajax_get_customer_specfic_data', 'get_customer_specfic_data');




/****************************************************************
 * Update Formans based on chosen customer on Job Posts -> ends
****************************************************************/








/****************************************************************
 * Add custom columns to Job CPT list. -> starts
****************************************************************/
function add_job_custom_columns( $columns ) {
	
	// Remove the default Date column
    unset( $columns['date'] );
	
    // Insert new columns after the title column
    $new_columns = [];

    foreach ( $columns as $key => $value ) {
        $new_columns[ $key ] = $value;

        if ( $key === 'title' ) {
// 			$new_columns['order_number'] = __( 'Order Number', 'textdomain' );
            $new_columns['operator'] = __( 'Worker Name', 'textdomain' );
            $new_columns['start_time'] = __( 'Start Time', 'textdomain' );
            $new_columns['finish_time'] = __( 'Finish Time', 'textdomain' );
            $new_columns['customer'] = __( 'Customer', 'textdomain' );
            $new_columns['location'] = __( 'Site Location', 'textdomain' );
            $new_columns['city'] = __( 'City', 'textdomain' );
			$new_columns['truck_number'] = __( 'Truck Number', 'textdomain' );
            $new_columns['status'] = __( 'Status', 'textdomain' );
        }
    }

    return $new_columns;
}
add_filter( 'manage_job_posts_columns', 'add_job_custom_columns' );

/**
 * Render content for custom columns.
 */
function render_job_custom_columns( $column, $post_id ) {
    switch ( $column ) {
		case 'order_number':
            echo $post_id;
            break;
		
        case 'operator':
            $operator_ids = get_field('operator', $post_id);
			if (!empty($operator_ids) && is_array($operator_ids)) {
				foreach ($operator_ids as $operator_id) {
					$operator = get_user_by('id', $operator_id);
					if ($operator) {
						echo esc_html($operator->display_name);
					}
				}
			} else {
				echo '<em>-</em>';
			}
            break;
			
		case 'truck_number':
		$operator_ids = get_field('operator', $post_id);

		if (!empty($operator_ids) && is_array($operator_ids)) {
			$truck_numbers = [];

			foreach ($operator_ids as $operator_id) {
				$truck_number = get_field('truck_number', 'user_' . $operator_id);
				if (!empty($truck_number)) {
					$truck_numbers[] = esc_html($truck_number);
				}
			}

			if (!empty($truck_numbers)) {
				echo implode(', ', $truck_numbers);
			} else {
				echo '<em>-</em>';
			}
		} else {
			echo '<em>-</em>';
		}
		break;

			
		case 'start_time':
            $start_time = get_field( 'start_time', $post_id );
            if ( $start_time ) {
                echo esc_html( $start_time );
            } else {
                echo '<em>-</em>';
            }
            break;
			
		case 'finish_time':
            $finish_time = get_field( 'finish_time', $post_id );
            if ( $finish_time ) {
                echo esc_html( $finish_time );
            } else {
                echo '<em>-</em>';
            }
            break;
			
		case 'customer':
            $customer_id = get_field('customer', $post_id);
			$customer = get_user_by('id', $customer_id);
			if ($customer) {
				echo esc_html($customer->display_name);
			} else {
				echo '<em>-</em>';
			}
            break;
		
		case 'location':
            $location = get_field( 'job_site_information_location', $post_id );
            if ( $location ) {
                echo esc_html( $location );
            } else {
                echo '<em>-</em>';
            }
            break;
		
		case 'city':
            $city = get_field( 'job_site_information_city', $post_id );
            if ( $city ) {
                echo esc_html( $city );
            } else {
                echo '<em>-</em>';
            }
            break;
		
		case 'status':
			$status = get_field( 'job_status', $post_id );

			if ( $status ) {
				// Define colors for each status
				$colors = [
					'Open'       => '#0073aa', // blue
					'In Route'   => '#9b59b6', // purple
					'In Progress'=> '#e67e22', // orange
					'Confirm'    => '#f39c12', // yellow-ish
					'Complete'   => '#27ae60', // green
				];

				$color = isset( $colors[$status] ) ? $colors[$status] : '#333';

				echo '<span style="background-color:' . esc_attr($color) . ';color:#fff;padding:2px 8px 4px;border-radius:4px;display:inline-block;min-width:80px;text-align:center;">' 
					. esc_html( $status ) . 
				'</span>';
			} else {
				echo '<em>-</em>';
			}
			break;
    }
}
add_action( 'manage_job_posts_custom_column', 'render_job_custom_columns', 10, 2 );

/**
 * Make custom columns sortable (optional).
 */
function job_custom_columns_sortable( $columns ) {
    $columns['status'] = 'status';
    return $columns;
}
add_filter( 'manage_edit-job_sortable_columns', 'job_custom_columns_sortable' );

/****************************************************************
 * Add custom columns to Job CPT list. -> ends
****************************************************************/











/****************************************************************
 * Filter Jobs List via Calendar on job_date field -> starts
****************************************************************/
// 1️⃣ Add date filter dropdown in admin
add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== 'job') {
        return;
    }

    $selected = isset($_GET['job_date']) ? sanitize_text_field($_GET['job_date']) : '';
    ?>
    <input type="date" name="job_date" value="<?php echo esc_attr($selected); ?>" placeholder="Filter by Job Date" />
    <?php
});

// 2️⃣ Modify query to filter by ACF field
add_action('pre_get_posts', function ($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    global $pagenow;
    if ($pagenow === 'edit.php' && isset($_GET['post_type']) && $_GET['post_type'] === 'job') {
        if (!empty($_GET['job_date'])) {
            $date = sanitize_text_field($_GET['job_date']);

            // Convert from YYYY-MM-DD (input format) to Ymd (ACF stores this way)
            $timestamp = strtotime($date);
            if ($timestamp) {
                $formatted_date = date('Ymd', $timestamp);
                $query->set('meta_query', [
                    [
                        'key' => 'job_date',
                        'value' => $formatted_date,
                        'compare' => '=',
                    ]
                ]);
            }
        }
    }
});

/****************************************************************
 * Filter Jobs List via Calendar on job_date field -> ends
****************************************************************/








/****************************************************************
 * Send Email to Operator when a job assigned -> starts
 * Send Email to Helper when a job assigned -> starts
 * Send Email to Customer for Acknowledgemnt -> starts
 * Send Email to Customer for Signed Acknowledgemnt -> starts
****************************************************************/
function send_emails_to_users_on_job_post_publish_update($post_id) {
    // Only run for jobs post type
    if (get_post_type($post_id) !== 'job') {
        return;
    }

    // Prevent autosave / revision issues
    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
        return;
    }

    $job_title = get_the_title($post_id);
    $job_status = get_field('job_status', $post_id);
	
    // Fetch required fields
    $customer_id = get_field('customer', $post_id);
	$customer = get_userdata($customer_id);
	$customer_email = (is_object($customer) && isset($customer->user_email)) ? $customer->user_email : "";
	$company_id = get_field('company', $post_id);
	if ($company_id) {
		$thumb_url = wp_get_attachment_image_url(get_post_thumbnail_id($company_id), 'full');
	}

	
	/**********************************************************************************
	 * Check if job_status is complete and email_pdf_copy_to_customer is true 
	 * then send customer acknowledgement email
	**********************************************************************************/
	
	if ($job_status === "Complete") {
		
		$customer_email = get_field('customer_acknowledgement_customer_email', $post_id);
        if ( $customer_email ) {

			// Single Signon job link
 			// $job_link = get_signle_sign_on_link_for_post($customer->ID, $post_id);
				
			// Check if already sent then return
			if ( 
					! get_post_meta($post_id, '_job_complete_customer_signed_pdf_email_sent', true) &&
					get_field('customer_acknowledgement_email_pdf_copy_to_customer', $post_id) == true
				) {

					$pdf_data = generate_job_pdf($post_id);
					if ( $pdf_data && isset($pdf_data['url'], $pdf_data['path']) ) {
						$job_order_url  = $pdf_data['url'];  // For clickable link in email
						$job_order_path = $pdf_data['path']; // For attachment
						$subject = "Acknowledgement Received - Job Completed";
						$message = "
							<p>Dear {$customer->display_name},</p>
							<p>Thank you for confirming the completion of your job: {$job_title}.</p> 
							<p>Your acknowledgement has been successfully recorded. Please find attached the signed acknowledgement PDF for your records.</p>
							<p>We appreciate your trust in {$company_name} and look forward to serving you again.</p>
							<p>Best regards,<br><strong>{$company_name}</strong></p>
							<img src='{$thumb_url}' alt='Company' width='140px'>
						";

						wp_mail(
							$customer_email,
							$subject,
							$message,
							array('Content-Type: text/html; charset=UTF-8'),
							array($job_order_path)
						);

						update_post_meta($post_id, '_job_complete_customer_signed_pdf_email_sent', 1);
					}
				}
		}

    }
	
	

	
    /*****************************************************************************
	 * Send Job Assigned Email to Assigned operator
	*****************************************************************************/
	
    $new_operator_ids = get_field('operator', $post_id);
	if (!is_array($new_operator_ids)) {
		$new_operator_ids = [];
	}

	// Get previously assigned operators (stored as array)
	$old_operator_ids = get_post_meta($post_id, '_old_operator_ids', true);
	$old_operator_ids = $old_operator_ids ? (array) maybe_unserialize($old_operator_ids) : [];

	// Find newly added operators
	$new_assigned_operators = array_diff($new_operator_ids, $old_operator_ids);

	// 🧠 Always update the stored list (even if empty or changed)
	update_post_meta($post_id, '_old_operator_ids', $new_operator_ids);

	// If new operators, send emails
	if (!empty($new_assigned_operators)) {
		// Job info
		$job_title = get_the_title($post_id);
		$company_name = get_bloginfo('name');
		$thumb_url = get_the_post_thumbnail_url($post_id, 'medium'); // optional

		foreach ($new_assigned_operators as $operator_id) {
			$new_operator = get_user_by('id', $operator_id);
			if (!$new_operator) {
				continue;
			}

			$operator_email = $new_operator->user_email;
			if (!$operator_email) {
				continue;
			}

			$job_link = get_signle_sign_on_link_for_post($operator_id, $post_id);

			$subject = "You have been assigned a new job";
			$message = "
				<h2>New Job Assigned</h2>
				<p>Hello {$new_operator->display_name},</p>
				<p>You have been assigned a new job: <strong>{$job_title}</strong>.</p>
				<p>View Job Details: <a href='{$job_link}'>{$job_title}</a></p>
				<p>Best regards,<br><strong>{$company_name}</strong></p>
				" . ($thumb_url ? "<img src='{$thumb_url}' alt='Company' width='140px'>" : "") . "
			";

			wp_mail(
				$operator_email,
				$subject,
				$message,
				['Content-Type: text/html; charset=UTF-8']
			);
		}
	}

	
	
	
	/*****************************************************************************
	 * Send Job Assigned Email to Assigned helper
	*****************************************************************************/
	
    $new_helper_ids = get_field('helper', $post_id);
	if (!is_array($new_helper_ids)) {
		$new_helper_ids = [];
	}

	// Get previously assigned helpers (stored as array)
	$old_helper_ids = get_post_meta($post_id, '_old_helper_ids', true);
	$old_helper_ids = $old_helper_ids ? (array) maybe_unserialize($old_helper_ids) : [];

	// Find newly added helper
	$new_assigned_helpers = array_diff($new_helper_ids, $old_helper_ids);

	// 🧠 Always update the stored list (even if empty or changed)
	update_post_meta($post_id, '_old_helper_ids', $new_helper_ids);

	// If new helpers, send emails
	if (!empty($new_assigned_helpers)) {
		// Job info
		$job_title = get_the_title($post_id);
		$company_name = get_bloginfo('name');
		$thumb_url = get_the_post_thumbnail_url($post_id, 'medium'); // optional

		foreach ($new_assigned_helpers as $helper_id) {
			$new_helper = get_user_by('id', $helper_id);
			if (!$new_helper) {
				continue;
			}

			$helper_email = $new_helper->user_email;
			if (!$helper_email) {
				continue;
			}

			$job_link = get_signle_sign_on_link_for_post($helper_id, $post_id);

			$subject = "You have been assigned a new job";
			$message = "
				<h2>New Job Assigned</h2>
				<p>Hello {$new_helper->display_name},</p>
				<p>You have been assigned a new job: <strong>{$job_title}</strong>.</p>
				<p>View Job Details: <a href='{$job_link}'>{$job_title}</a></p>
				<p>Best regards,<br><strong>{$company_name}</strong></p>
				" . ($thumb_url ? "<img src='{$thumb_url}' alt='Company' width='140px'>" : "") . "
			";

			wp_mail(
				$helper_email,
				$subject,
				$message,
				['Content-Type: text/html; charset=UTF-8']
			);
		}
	}
	
}
add_action('acf/save_post', 'send_emails_to_users_on_job_post_publish_update', 20);

/****************************************************************
 * Send Email to operator when a job assigned -> ends
 * Send Email to helper when a job assigned -> ends
 * Send Email to Customer for Acknowledgemnt -> ends
 * Send Email to Customer for Signed Acknowledgemnt -> ends
****************************************************************/




/****************************************************************
 * Change Update Button Label For Customers -> starts
****************************************************************/

function change_update_button_for_customers() {
    // Only run in admin

    $user = wp_get_current_user();
	// Only apply for users with 'customer' role
    if ( is_admin() || in_array( 'owner', (array) $user->roles, true )  ) {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function ($) {
            // Change the button text on edit post screen
            const $updateButton = $('#publish');
            if ($updateButton.length) {
                $updateButton.val('Save');
            }
        });
        </script>
        <?php
    }
	
    // Only apply for users with 'customer' role
    if ( in_array( 'customer', (array) $user->roles, true ) ) {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function ($) {
            // Change the button text on edit post screen
            const $updateButton = $('#publish');

            if ($updateButton.length) {
                $updateButton.val('Submit');
            }
        });
        </script>
        <?php
    }
}
add_action( 'admin_head-post.php', 'change_update_button_for_customers' );

/****************************************************************
 * Change Update Button Label For Customers -> ends
****************************************************************/







/****************************************************************
 * Move Publish Meta Box to Bottom -> starts
****************************************************************/

function move_publish_metabox_to_bottom() {
    remove_meta_box('submitdiv', 'job', 'side');
	add_meta_box('submitdiv', __('Publish'), 'post_submit_meta_box', 'job', 'normal', 'low');
}
add_action('add_meta_boxes', 'move_publish_metabox_to_bottom');

/****************************************************************
 * Move Publish Meta Box to Bottom -> ends
****************************************************************/


























/****************************************************************
 * Customer Acknowledgement PDF Ajax Function -> starts
****************************************************************/

add_action('wp_ajax_generate_job_pdf', 'ajax_generate_job_pdf');
add_action('wp_ajax_nopriv_generate_job_pdf', 'ajax_generate_job_pdf'); // if non-logged in users can call

function ajax_generate_job_pdf() {
    if ( ! isset($_POST['job_id']) ) {
        wp_send_json_error('Missing Job ID');
    }

    $job_id = intval($_POST['job_id']);
    $pdf = generate_job_pdf($job_id);

    if ( $pdf ) {
        wp_send_json_success($pdf); // returns array(id, url, path)
    } else {
        wp_send_json_error('PDF generation failed');
    }
}

 
/****************************************************************
 * Customer Acknowledgement PDF Ajax Function -> ends
****************************************************************/
 
 










/****************************************************************
 * Customer Acknowledgement PDF -> starts
****************************************************************/

function generate_job_pdf($job_id) {
    if ( ! $job_id ) {
        return false;
    }

    // Ensure TCPDF is available
    if ( ! class_exists( 'TCPDF' ) || ! class_exists( 'MYPDF' ) ) {
        error_log('generate_job_pdf(): TCPDF or MYPDF class not found.');
        return false;
    }

    try {
        // Job data
		$job_title         = get_the_title($job_id);
		$job_date          = get_the_date('m/d/Y', $job_id);
		$customer_id       = get_field('customer', $job_id);
		$customer          = get_userdata($customer_id);
		$customer_name     = $customer->display_name;
		$customer_company  = get_field('company', 'user_'.$customer->ID);
		$company_id        = get_field('company', $job_id);
		$company_location  = get_field('location', $job_id);
		if ($company_id) {
			$company_logo = wp_get_attachment_image_url(get_post_thumbnail_id($company_id), 'full');
		}
		
		$operator_ids = get_field('operator', $job_id);
		$operator_ids = is_array($operator_ids) ? $operator_ids : array_filter([$operator_ids]);

		$operator_names = [];
		foreach ($operator_ids as $wid) {
			$operator = get_user_by('id', $wid);
			if ($operator) {
				$operator_names[] = $operator->display_name;
			}
		}
		
		// Getting chose company location data
		$company_location_data = [];
		if (have_rows('locations', $company_id)) {
			while (have_rows('locations', $company_id)) {
				the_row();
				$location_name = get_sub_field('location_name');

				if ($location_name === $company_location) {
					$company_location_data = [
						'name'        => $location_name,
						'address'     => get_sub_field('address'),
						'city'        => get_sub_field('city'),
						'state'       => get_sub_field('state'),
						'postal_code' => get_sub_field('postal_code'),
						'email'       => get_sub_field('email'),
						'phone'       => get_sub_field('phone'),
					];
					break;
				}
			}
		}

		
		
		$location     = get_field('job_location', $job_id);
		$technicians  = get_field('technicians', $job_id); // repeater or array of names
		$work_desc    = get_field('work_description', $job_id); // repeater

		$pdf = new MYPDF();
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor(get_bloginfo('name'));
		$pdf->SetTitle("Job Ticket - {$job_title}");
		$pdf->SetMargins(15, 15, 15);
		$pdf->SetAutoPageBreak(true, 25);
		$pdf->AddPage();

		// Header section
		$html = '
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="padding-bottom:5px;">
					<strong>'.get_the_title( $company_id ).'</strong><br>
					'.$company_location_data['address'].'<br>
					'.$company_location_data['city'].'
					'.$company_location_data['state'].'
					'.$company_location_data['postal_code'].'
					'.$company_location_data['phone'].'
				</td>
				<td style="text-align:center;padding-bottom:5px;">
					<span style="font-size: 20px;"><strong>JOB TICKET</strong></span><br>
					<span style="font-size: 20px;">'.$job_id.'</span>
				</td>
				<td width="30%" align="right" style="padding-bottom:5px;">
					<img src="' . $company_logo . '" height="60">
				</td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="padding-top:5px;">
					<table width="100%" cellspacing="0" cellpadding="0" border="0">
						<tr>
							<td><strong>Date Of Work:</strong> '.get_field( 'job_date', $job_id ).'</td>
							<td><strong>PO:</strong> '.get_field( 'po_number', $job_id ).'</td>
						</tr>
						<tr>
							<td><strong>Customer:</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$customer_name.'</td>
							<td><strong>Job Number:</strong> '.get_field( 'job_number', $job_id ).'</td>
						</tr>
						<tr>
							<td><strong>Company:</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$customer_company.'</td>
							<td><strong>Technician:</strong> ' . implode(', ', $operator_names) . '</td>
							<td></td>
						</tr>
						<tr>
							<td>
								<strong>Job Location:</strong> '.get_field( 'job_site_information_location', $job_id ).'<br>
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
								'.get_field( 'job_site_information_city', $job_id ).', 
								'.get_field( 'job_site_information_state', $job_id ).'
							</td>
							<td></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="width: 15%;"><strong>Quantity</strong></td>
				<td><strong>Work Description</strong></td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="width: 15%;">1.00</td>
				<td>'.get_field( 'work_type', $job_id ).'<br>'.get_field( 'work_description_by_operator', $job_id ).'<br></td>
			</tr>
		</table>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="font-size:10px;"><strong>Operator</strong></td>
				<td style="font-size:10px;"><strong>Started</strong></td>
				<td style="font-size:10px;"><strong>Arrived</strong></td>
				<td style="font-size:10px;"><strong>Departed</strong></td>
				<td style="font-size:10px;"><strong>Finished</strong></td>
				<td style="font-size:10px;border-top:1px solid black;border-left:1px solid black;"><strong>Travel</strong></td>
				<td style="font-size:10px;border-top:1px solid black;border-left:1px solid black;"><strong>On Site</strong></td>
				<td style="font-size:10px;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;"><strong>Shift</strong></td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="font-size:10px;">' . implode(', ', $operator_names) . '</td>
				<td style="font-size:10px;">'.get_field( 'start_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'arrive_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'depart_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'finish_time', $job_id ).'</td>
				<td style="font-size:10px;border-bottom:1px solid black;border-left:1px solid black;"></td>
				<td style="font-size:10px;border-bottom:1px solid black;border-left:1px solid black;"></td>
				<td style="font-size:10px;border-bottom:1px solid black;border-left:1px solid black;border-right:1px solid black;"></td>
			</tr>
		</table>
		<br>
		<hr>
		<table>
			<tr>
				<td>
					<br><br>
					<strong>Acknowledgement</strong>
					<br>
					<span style="font-size: 11px;">I agree that the work has been done satisfactory and is complete.
					<br><br>
					By signing this document the individual agrees that he/she represents the owner and/or contractor. <br>
					Payment Terms: Payment is due 30 days from the date of the invoice. All prices are subject to HST.<br><br>
					Note: We reserve the right to charge 2% monthly on all overdue invoices.</span>
				</td>
			</tr>
		</table>
		<br><br>
		<table width="100%">
			<tr>
				<td><strong>Accepted By:</strong></td>
				<td style="border-bottom: 1px solid black;"><strong>Electronic Copy Emailed.</strong></td>
			</tr>
			<tr>
				<td></td>
				<td style="border-top: 1px solid black;"></td>
			</tr>
			<tr>
				<td><img src="'.get_field('customer_acknowledgement_signature_image', $job_id).'" width="100px" /></td>
				<td></td>
			</tr>
			<tr>
				<td style="border-top: 1px solid black;">'.$customer_name.'</td>
				<td></td>
			</tr>
		</table>
		';

		$pdf->writeHTML($html, true, false, true, false, '');

        // Save in uploads
        $upload_dir = wp_upload_dir();
        if ( empty($upload_dir['path']) || ! is_writable($upload_dir['path']) ) {
            error_log('generate_job_pdf(): Upload directory not writable.');
            return false;
        }

        $filename  = 'job_order_' . wp_generate_password(5, false) . '.pdf';
        $file_path = $upload_dir['path'] . '/' . $filename;

        $pdf->Output($file_path, 'F');

        // Add to Media Library
        $attachment = array(
            'post_mime_type' => 'application/pdf',
            'post_title'     => sanitize_file_name($filename),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );
        $attach_id  = wp_insert_attachment($attachment, $file_path);

        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);

        return array(
            'id'   => $attach_id,
            'url'  => wp_get_attachment_url($attach_id), // Public link
            'path' => get_attached_file($attach_id),     // Absolute path for wp_mail
        );

    } catch ( Exception $e ) {
        error_log('generate_job_pdf() error: ' . $e->getMessage());
        return false;
    }
}




/****************************************************************
 * Customer Acknowledgement PDF -> ends
****************************************************************/