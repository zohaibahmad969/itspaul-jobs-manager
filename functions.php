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
       filemtime(get_stylesheet_directory() . '/assets/js/child-main.js'), // cache-busting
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
 * Adding Admin template files -> starts
****************************************************************/

// $time_tracking_template = get_stylesheet_directory() . '/admin-templates/time-tracking.php';
// if ( file_exists( $time_tracking_template ) ) {
//     require_once $time_tracking_template;
// }


/***********************
 *  Ajax Functions
***********************/
$ajax_functions__generate_pdf = get_stylesheet_directory() . '/inc/ajax/generate-pdf.php';
if ( file_exists( $ajax_functions__generate_pdf ) ) {
    require_once $ajax_functions__generate_pdf;
}
$ajax_functions__generate_pdf_quotes = get_stylesheet_directory() . '/inc/ajax/generate-pdf-quotes.php';
if ( file_exists( $ajax_functions__generate_pdf_quotes ) ) {
    require_once $ajax_functions__generate_pdf_quotes;
}

$ajax_functions__get_customer_specfic_data = get_stylesheet_directory() . '/inc/ajax/get_customer_specfic_data.php';
if ( file_exists( $ajax_functions__get_customer_specfic_data ) ) {
    require_once $ajax_functions__get_customer_specfic_data;
}

$ajax_functions__get_company_specfic_fields_data = get_stylesheet_directory() . '/inc/ajax/get_company_specfic_fields_data.php';
if ( file_exists( $ajax_functions__get_company_specfic_fields_data ) ) {
    require_once $ajax_functions__get_company_specfic_fields_data;
}


/***********************
 *  Off Work Page
***********************/
$off_work_page = get_stylesheet_directory() . '/inc/admin-pages/off-work-page.php';
if ( file_exists( $off_work_page ) ) {
    require_once $off_work_page;
}

/***********************
 *  Work Hours Page
***********************/
$operator_workhours_template = get_stylesheet_directory() . '/inc/admin-pages/operator-workhours.php';
if ( file_exists( $operator_workhours_template ) ) {
    require_once $operator_workhours_template;
}


/***************************
 *  Quotes CPT Enhancements
***************************/
$roles = (array) wp_get_current_user()->roles;
if ( in_array('administrator', $roles) || in_array('owner', $roles) || in_array('sales_agent', $roles) || in_array('admin', $roles) ) {
    $quotes_cpt_enhancements = get_stylesheet_directory() . '/inc/admin-pages/quotes/quotes-cpt-enhancements.php';
    if ( file_exists( $quotes_cpt_enhancements ) ) {
        require_once $quotes_cpt_enhancements;
    }
}



/****************************************************************
 * Adding Admin template files -> ends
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
 * Disable all admin notices -> starts
****************************************************************/

add_action('admin_init', function() {
    remove_all_actions('admin_notices');      // Normal notices
    remove_all_actions('all_admin_notices');  // Catch-all
});

/****************************************************************
 * Disable all admin notices -> ends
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
 * Default Number of posts to show -> start
****************************************************************/

add_filter('edit_posts_per_page', 'set_default_admin_posts_per_page', 10, 2);
function set_default_admin_posts_per_page($per_page, $post_type) {
    // Change 'job' to your post type slug or remove condition for all types
    if ($post_type === 'job' || $post_type === 'quote') {
        return 50000; 
    }

    return $per_page;
}
/****************************************************************
 * Default Number of posts to show -> ends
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
        $current_date = current_time('Y-m-d');

		// Build the dynamic URL
		$url = admin_url("edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date={$current_date}&filter_action=Filter&paged=1&action2=-1");
        wp_safe_redirect( $url );
        exit;
    }
}
add_action( 'admin_init', 'redirect_from_dashboard_to_jobs' );


add_action('trashed_post', function($post_id) {
    // Check if the trashed post is of type 'job'
    if (get_post_type($post_id) === 'job') {

        // For all users:
        $current_date = current_time('Y-m-d'); 

		// Build the dynamic URL
		$url = admin_url("edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date={$current_date}&filter_action=Filter&paged=1&action2=-1");
        wp_safe_redirect( $url );
        exit;
    }
});




/****************************************************************
 * Redirect logged-in users to jobs page always -> ends
****************************************************************/









/****************************************************************
 * Redirect users to jobs page after saving job post -> starts
****************************************************************/

add_action('acf/save_post', function($post_id) {
    // Only for 'job' post type
    if (get_post_type($post_id) !== 'job') {
        return;
    }

    // Only run in admin area
    if (!is_admin()) {
        return;
    }
	
	if (get_field('is_popup_editing', $post_id) === "1") {
        return;
    }

	if(get_field('job_status', $post_id) === "Complete"){
		update_field('job_status', 'Job Ticket Received', $post_id);
	}
	
    // Get the updated ACF field
    $job_date = get_field('job_date', $post_id);

    if ($job_date) {
        // Convert to YYYY-MM-DD format for URL
        $timestamp = strtotime(str_replace('/', '-', $job_date));
        $formatted_date = $timestamp ? date('Y-m-d', $timestamp) : $job_date;

        // Add redirect filter dynamically
        add_filter('redirect_post_location', function($location) use ($formatted_date) {
            // Build clean redirect URL to job list filtered by that date
            $url = add_query_arg([
                'post_type'     => 'job',
                'job_date'      => $formatted_date,
                'filter_action' => 'Filter',
            ], admin_url('edit.php'));

            return $url;
        });
    }else{
		 // Add redirect filter dynamically
        add_filter('redirect_post_location', function($location) {
            // Build clean redirect URL to job list
            $url = add_query_arg([
                'post_type'     => 'job',
            ], admin_url('edit.php'));

            return $url;
        });
	}
}, 20); // priority 20 ensures ACF fields are already saved





/****************************************************************
 * Redirect users to jobs page after saving job post -> ends
****************************************************************/










/****************************************************************
 * Rename Dashboard to Schedule -> starts
****************************************************************/

add_action('admin_menu', function() {
    global $menu;
    foreach ($menu as $key => $item) {
        // Look for the Dashboard menu item
        if ($item[2] === 'index.php') {
            $menu[$key][0] = 'Schedule';
            break;
        }
    }
});

/****************************************************************
 * Rename Dashboard to Schedule -> ends
****************************************************************/














/****************************************************************
 * Setup Wordpress Menu under File and add buttons to Menu -> starts
****************************************************************/

add_action('admin_menu', function() {
    // 1️⃣ Add a non-clickable top-level menu called "File"
    add_menu_page(
        'Files',            // Page title
        'File',             // Menu title
        'manage_options',   // Capability
        'file-menu',        // Menu slug
        '__return_null',    // Dummy callback (no actual page)
        'dashicons-portfolio', // Icon
        6                   // Position
    );

    // 2️⃣ Move "Media" under "File"
    remove_menu_page('upload.php');
    add_submenu_page(
        'file-menu',
        'Media Library',
        'Media',
        'upload_files',
        'upload.php'
    );

    // 3️⃣ Move "Jobs" under "File"
    remove_menu_page('edit.php?post_type=job');
    // Get total published job count
    $job_counts = wp_count_posts('job');
    $total_jobs = isset($job_counts->publish) ? intval($job_counts->publish) : 0;
    $menu_title = sprintf('Jobs (%d)', $total_jobs);
    add_submenu_page(
        'file-menu',
        $menu_title,
        $menu_title,  // shows "Jobs (12)"
        'edit_posts',
        'edit.php?post_type=job'
    );
	
	// Submenu: City taxonomy
    add_submenu_page(
        'file-menu',                                  // Parent slug
        'Cities',                                       // Page title
        'Cities',                                       // Menu title
        'edit_posts',                             // Capability
        'edit-tags.php?taxonomy=city&post_type=job' // Link to taxonomy
    );

    // Submenu: Province taxonomy
    add_submenu_page(
        'file-menu',                                      // Parent slug
        'Provinces',                                       // Page title
        'Provinces',                                       // Menu title
        'edit_posts',                                 // Capability
        'edit-tags.php?taxonomy=province&post_type=job' // Link to taxonomy
    );
	
	// Move "Company" under "File"
    remove_menu_page('edit.php?post_type=company');
    add_submenu_page(
        'file-menu',
        'Companies',
        'Companies',
        'edit_posts',
        'edit.php?post_type=company'
    );
	
	// Move "All Import" under "File"
	remove_menu_page('pmxi-admin-home');
    add_submenu_page(
        'file-menu',
        'Import Users',
        'Import Users',
        'manage_options',
        'admin.php?page=pmxi-admin-manage'
    );
	
	
	// Add Menu Pages
	add_menu_page('Add Customer', 'Add Customer', 'list_users', 'user-new.php?role=customer', '', 'dashicons-universal-access');
	add_menu_page('Add Employee', 'Add Employee', 'list_users', 'user-new.php', '', 'dashicons-groups');
	add_menu_page('Add New Job', 'Add New Job', 'edit_posts', 'post-new.php?post_type=job', '', 'dashicons-hammer');
	

	add_users_page('Owners', 'Owners', 'list_users', 'users.php?role=owner', '');
	add_users_page('Customers', 'Customers', 'list_users', 'users.php?role=customer', '');
	add_users_page('Operators', 'Operators', 'list_users', 'users.php?role=operator', '');
	add_users_page('Sales Agent', 'Sales Agent', 'list_users', 'users.php?role=sales_agent', '');
	add_users_page('Admin', 'Admin', 'list_users', 'users.php?role=admin', '');
	add_users_page('Helpers', 'Helpers', 'list_users', 'users.php?role=helper', '');
	add_users_page('Viewers', 'Viewers', 'list_users', 'users.php?role=viewer', '');

});



// ✅ Keep "File" menu highlighted when on Media or Job pages
// Hook: Assign 'File' as parent menu for Media + Job CPT
add_filter('parent_file', function ($parent_file) {
    global $current_screen;

    if (
        isset($current_screen->post_type)
        && in_array($current_screen->post_type, ['job', 'company'], true)
    ) {
        $parent_file = 'file-menu';
// 		echo "<script>console.log('Current Screen:', " . json_encode($current_screen->post_type) . ");</script>";
    } elseif ($current_screen->base === 'upload') {
        $parent_file = 'file-menu';
    }
	

    return $parent_file;
});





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
		<!-- Loader -->
        <div class="popup-content">
			<div class="loader-wrapper">
				<span class="loader job-status-loading dashicons dashicons-update spin"></span>
			</div>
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
 * ACF date field should start week from Sunday -> starts
****************************************************************/

add_filter('acf/load_field/type=date_picker', function ($field) {
    $field['first_day'] = 0; // 0 = Sunday, 1 = Monday
    return $field;
});

/****************************************************************
 * ACF date field should start week from Sunday -> ends
****************************************************************/





/****************************************************************
 * Duplicate Jobs Posts -> starts
****************************************************************/

/**
 * Enqueue admin scripts/styles for Job edit screen
 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    // Only on post edit screen
    if ( $hook !== 'post.php' && $hook !== 'post-new.php' ) {
        return;
    }

    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'job' ) {
        return;
    }

    // jQuery UI Datepicker (WP core)
    wp_enqueue_script( 'jquery-ui-datepicker' );

    // Register MultiDatesPicker (use reliable CDN)
    wp_register_script(
        'jquery-ui-multidatespicker',
        'https://cdn.jsdelivr.net/gh/dubrox/Multiple-Dates-Picker-for-jQuery-UI/jquery-ui.multidatespicker.js',
        array( 'jquery', 'jquery-ui-datepicker' ),
        '1.6.6',
        true
    );
    wp_enqueue_script( 'jquery-ui-multidatespicker' );

    // jQuery UI CSS (theme)
    wp_enqueue_style( 'jquery-ui-style', 'https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css' );

    // Thickbox (used for modal)
    wp_enqueue_script( 'thickbox' );
    wp_enqueue_style( 'thickbox' );

    // Make ajaxurl and nonce available to JS
    wp_localize_script( 'jquery-ui-multidatespicker', 'jobDuplicateData', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'duplicate_job_nonce' ),
        'post_id'  => get_the_ID(),
    ) );
} );

/**
 * Output the button + modal HTML. Keep JS minimal here — we will attach initialization
 * only after the MultiDatesPicker script is loaded (see wp_add_inline_script below).
 */
add_action( 'post_submitbox_misc_actions', function () {
    global $post;

    if ( ! $post || $post->post_type !== 'job' ) {
        return;
    }

    $user  = wp_get_current_user();
    $roles = (array) $user->roles;

    // Allow only owner or admin to see the button
    if ( in_array( 'owner', $roles, true )  || in_array('sales_agent', $roles, true) || in_array('admin', $roles, true) || current_user_can( 'administrator' ) ) :
        ?>
        <div class="misc-pub-section">
            <button type="button" class="button button-secondary" id="duplicate-job-button">Duplicate Job</button>
        </div>

        <div id="duplicate-job-modal" style="display:none;">
            <h2 style="margin-bottom:10px;">Select Dates to Duplicate</h2>
            <div id="job-date-picker" style="margin-bottom:10px;"></div>
            <p>
                <button class="button button-primary" id="confirm-duplicate-job">Duplicate</button>
                <button class="button" id="cancel-duplicate-job">Cancel</button>
            </p>
        </div>
        <?php
    endif;
} );


/**
 * Initialize the multi-date picker and modal *after* the plugin script is loaded.
 * We attach this inline script to the same handle so it's printed after the plugin.
 */
add_action( 'admin_print_scripts', function () {
    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'job' ) {
        return;
    }

    // Make sure the script handle exists (registered earlier). If not, bail.
    if ( ! wp_script_is( 'jquery-ui-multidatespicker', 'registered' ) ) {
        return;
    }

    $inline_js = <<<'JS'
				jQuery(document).ready(function($){
					// Ensure plugin exists before calling
					if (typeof $.fn.multiDatesPicker !== 'function') {
						console.error('multiDatesPicker plugin not available.');
						return;
					}

					var $picker = $('#job-date-picker');

					// Initialize MultiDatesPicker with options
					$picker.multiDatesPicker({
						dateFormat: 'yy-mm-dd',
						firstDay: 0 // 👈 Start week on Sunday
					});

					$('#duplicate-job-button').on('click', function(){
						// Open Thickbox inline modal
						tb_show('Duplicate Job by Dates', '#TB_inline?width=500&height=420&inlineId=duplicate-job-modal');
					});

					$('#confirm-duplicate-job').on('click', function(){
						$('#confirm-duplicate-job').text('Duplicating...');
						var dates = $picker.multiDatesPicker('getDates'); // returns array of date strings
						if (!dates || dates.length === 0) {
							alert('Please select at least one date.');
							return;
						}

						var post_id = jobDuplicateData.post_id || $('#post_ID').val();

						$.post(jobDuplicateData.ajax_url, {
							action: 'duplicate_job_by_dates',
							security: jobDuplicateData.nonce,
							post_id: post_id,
							dates: dates.join(',')
						}, function(response){
							if (response && response.success) {
								$('#confirm-duplicate-job').text('Duplicate');
								// optionally reload to show new posts
								window.location.href = response.data.jobs_list_link
							} else {
								var msg = response && response.data && response.data.message ? response.data.message : 'An error occurred';
								alert(msg);
							}
							tb_remove();
						}).fail(function(){
							alert('Request failed. Check console / network.');
							tb_remove();
						});
					});

					$('#cancel-duplicate-job').on('click', function(){
						tb_remove();
					});
				});
				JS;

    // Attach inline script to the multidatespicker handle (so it prints after)
    wp_add_inline_script( 'jquery-ui-multidatespicker', $inline_js );
}, 20 );

/**
 * AJAX handler to duplicate posts by dates (same as before, with nonce check)
 */
add_action( 'wp_ajax_duplicate_job_by_dates', function () {
    check_ajax_referer( 'duplicate_job_nonce', 'security' );

    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( array( 'message' => 'Permission denied' ) );
    }

    $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
    $dates_raw = isset( $_POST['dates'] ) ? sanitize_text_field( wp_unslash( $_POST['dates'] ) ) : '';

    if ( ! $post_id || empty( $dates_raw ) ) {
        wp_send_json_error( array( 'message' => 'Invalid data.' ) );
    }

    $dates_array = array_filter( array_map( 'trim', explode( ',', $dates_raw ) ) );

    $original_post = get_post( $post_id );
    if ( ! $original_post ) {
        wp_send_json_error( array( 'message' => 'Original post not found.' ) );
    }

    $created = array();

    foreach ( $dates_array as $date ) {
        $new_post_id = wp_insert_post( array(
            'post_title'   => $original_post->post_title,
            'post_content' => $original_post->post_content,
            'post_status'  => 'publish',
            'post_type'    => $original_post->post_type,
        ) );

        if ( $new_post_id && ! is_wp_error( $new_post_id ) ) {

			// Copy all meta from original post
			$meta = get_post_meta( $post_id );
			foreach ( $meta as $key => $values ) {
				foreach ( $values as $value ) {
					// Avoid copying old ACF reference if we are going to override it below
					if ( $key === '_job_date' ) {
						continue;
					}
					update_post_meta( $new_post_id, $key, maybe_unserialize( $value ) );
				}
			}

			// ✅ Set or override job_date meta (ensure both value + ACF field reference)
			if ( ! empty( $date ) ) {
				// Format date as ACF stores it (Ymd)
				$formatted_date = date( 'Ymd', strtotime( sanitize_text_field( $date ) ) );

				// Update date and Reset other Acf Fields
				$acf_fields = [
					'job_date' => ['value' => $formatted_date, 'key' => 'field_68d62863938b9'],
					'customer_acknowledgement_signature_image' => ['value' => '', 'key' => 'field_68ddf1c2a9d66'],
					'shop_time' => ['value' => '', 'key' => 'field_6903f8706cc4b'],
					'start_time' => ['value' => '', 'key' => 'field_68d62648938b4'],
					'arrive_time' => ['value' => '', 'key' => 'field_68dcc96331631'],
					'depart_time' => ['value' => '', 'key' => 'field_68dcc9d931632'],
					'finish_time' => ['value' => '', 'key' => 'field_68d6278e938b5'],
					'work_description_by_worker' => ['value' => '', 'key' => 'field_68e71a8ea52be'],
				];

				foreach ($acf_fields as $field_name => $data) {
					update_post_meta($new_post_id, $field_name, $data['value']);        // actual value
					update_post_meta($new_post_id, '_' . $field_name, $data['key']);    // ACF field key
				}

			}
			
			// Set Job Status to Open
			update_post_meta( $new_post_id, 'job_status', 'Open' ); // the actual value
			update_post_meta( $new_post_id, '_job_status', 'field_68d62c5d39798' );

			$created[] = $new_post_id;
		}

    }
	
	$last_date = end( $dates_array ); // gets the last selected date safely
	$jobs_list_link = admin_url( "edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date={$last_date}&filter_action=Filter&paged=1&action2=-1" );
	
    wp_send_json_success( array( 'message' => 'Jobs duplicated: ' . count( $created ), 'posts' => $created, 'jobs_list_link' => $jobs_list_link ) );
} );


/****************************************************************
 * Duplicate Jobs Posts -> ends
****************************************************************/













/****************************************************************
 * ACF Time Pickers to have 15 minutes increments -> starts
****************************************************************/

add_action('acf/input/admin_footer', function() {
    ?>
    <script type="text/javascript">
    (function($){
        if (typeof acf !== 'undefined') {

            acf.add_filter('time_picker_args', function(args, field) {
                args.timeFormat = 'h:mm tt';
                args.altTimeFormat = 'HH:mm';
                args.stepMinute = 15;
                return args;
            });

        }
    })(jQuery);
    </script>
    <?php
});

/****************************************************************
 * ACF Time Pickers to have 15 minutes increments -> ends
****************************************************************/











/****************************************************************
 * Custom Columns in Users Listing -> starts
****************************************************************/

add_filter( 'manage_users_columns', function( $columns ) {
    // Build new columns in the proper order
    $new_columns = [];
    foreach ( $columns as $key => $label ) {
        $new_columns[$key] = $label;
        // Insert "Full Name" immediately after username column
        if ( $key === 'username' ) {
            $new_columns['full_name'] = 'Full Name';
        }
    }
    // Add Actions column at the end
    $new_columns['custom_actions'] = 'Actions';
    // Remove the default 'name' column
    unset( $new_columns['name'] );
    return $new_columns;
});


// Add Delete link in the column
add_filter('manage_users_custom_column', function ($output, $column_name, $user_id) {
    if ($column_name === 'custom_actions') {

        // Prevent deleting self or admins
        if (get_current_user_id() === $user_id || user_can($user_id, 'administrator')) {
            return '<em>—</em>';
        }

        // Create WordPress native delete link with nonce
        $delete_url = wp_nonce_url(
            admin_url("users.php?action=delete&user={$user_id}"),
            'bulk-users'
        );

        return sprintf(
            '<a href="%s" class="button" style="background:#d63638;color:#fff!important;border:none;">Delete</a>',
            esc_url($delete_url)
        );
    }
	
	if ($column_name === 'full_name') {

        $full_name = get_field('full_name', 'user_' . $user_id); 
        return $full_name ? esc_html($full_name) : '<em>—</em>';
    }

    return $output;
}, 10, 3);

/****************************************************************
 * Custom Columns in Users Listing -> ends
****************************************************************/














/****************************************************************
 * Hide ACF fields based on User Roles -> starts
****************************************************************/

function hide_acf_fields_based_on_user_roles() {
    // Get current user
    $user = wp_get_current_user();
	$roles = (array) $user->roles;
	
	
	// 	default css for all roles
	if ( ! current_user_can('administrator') ) {
		echo '<style>
			a.acf-icon.-plus,
			#special-equipment-adder,
			body.users-php #the-list .row-actions{
				display: none;
			}
			.acf-field[data-name="job_status"] li:has(input[value="Closed"]) {
				pointer-events: none;
				color: #7b7b7b;
			}
		</style>';
	}
	
	// Check role
    if ( in_array( 'owner', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
				.acf-field[data-name="job_status"] li:has(input[value="Closed"]) {
					pointer-events: unset;
					color: #3c434a;
				}
			</style>';
    }
	
	// Check role
    if ( in_array( 'viewer', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
				#toplevel_page_file-menu,
				#toplevel_page_off-work{
					display: none!important;
				}
			</style>';
    }
	
	
    // Check role
    if ( in_array( 'customer', $roles, true ) ) {
        // Add custom CSS to hide ACF fields
        echo '<style>
				body.post-type-job.post-php .acf-field,
				#special-equipmentdiv{
					display: none;
				}
				body.post-type-job.post-php .acf-field[data-name="customer_acknowledgement"],
				body.post-type-job.post-php .acf-field[data-name="email_pdf_copy_to_customer"],
				body.post-type-job.post-php .acf-field[data-name="signature"]{
					display: block;
				}
			</style>';
    }
	
	// Check role
    if ( !in_array( 'owner', $roles, true ) && !in_array( 'sales_agent', $roles, true ) && !in_array( 'admin', $roles, true ) && ( in_array( 'operator', $roles, true ) || in_array( 'helper', $roles, true ) || in_array( 'viewer', $roles, true ) ) ) {
		// Enable click for operator to Site Address and call forman
		echo '
		<script>
		jQuery(document).ready(function($){

			window.setInterval(function(){
				$(".acf-field[data-name=\'forman\'] .acf-selection, .acf-field[data-name=\'job_site_information\'] .acf-field[data-name=\'location\']").css({
					"pointer-events": "auto"
				});
				$("body > .select2-container--open").hide();
			}, 100);

			$(".acf-field[data-name=\'job_site_information\'] .acf-field[data-name=\'location\']").click(function(){
				let locationVal = $(this).find("input[type=text]").val();
				let map_link = "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(locationVal);
				window.open(map_link, "_blank");
			});

		});
		</script>';
	}


	
	if ( ! in_array('administrator', $roles, true) ) {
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
			#role > option[value="subscriber"],
			#role > option[value="contributor"],
			#role > option[value="author"],
			#role > option[value="editor"],
			.ms-drop.bottom > li:nth-child(7),
			.ms-drop.bottom > ul > li:nth-child(8),
			.ms-drop.bottom > ul > li:nth-child(9),
			.ms-drop.bottom > ul > li:nth-child(10),
			.ms-drop.bottom > ul > li:nth-child(11),
			.ms-drop.bottom > ul > li:nth-child(12),
			#wp-admin-bar-site-name,
			#wp-admin-bar-updates,
			#wp-admin-bar-comments,
			#wp-admin-bar-new-content,
			#toplevel_page_twilio-options,
			#toplevel_page_time-tracking{
				display: none;
			}
			
			a.acf-icon.-plus,
			#special-equipment-adder{
				display: block;
			}
        </style>';
    }
	
	
	
	// Check if current user is admin or owner
    $is_admin_like = in_array('administrator', $roles, true) || in_array('owner', $roles, true) || in_array('sales_agent', $roles, true) || in_array('admin', $roles, true);
	if ( $is_admin_like ) : ?>
		<style>
			body.post-type-job .wrap .page-title-action:nth-child(2) {
				display: inline-block !important;
			}
		</style>
	<?php endif; ?>


    <script type="text/javascript">
        jQuery(document).ready(function ($) {
			const current_date = '<?php echo date("Y-m-d"); ?>'; // gives YYYY-MM-DD format
            <?php if ($is_admin_like) : ?>
                // Admin / Manager view
                if ($('body.post-type-job.post-php .page-title-action').length) {
                    $('body.post-type-job.post-php .page-title-action').after(`
                        <a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                        <a href="#" class="page-title-action post-pdf-download">Download Job Order</a>
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="/wp-admin/admin.php?page=off-work" class="page-title-action">Off Work</a>
						<a href="/wp-admin/admin.php?page=work-hours" class="page-title-action">Work Hours</a>
                        <a href="#" page="/wp-admin/user-new.php?role=customer" class="page-title-action add-new-item">Add Customer</a>
                        <a href="#" page="/wp-admin/user-new.php" class="page-title-action add-new-item">Add Employee</a>
                    `);
                }
			
				// Job Post New Page
                if ($('body.post-type-job.post-new-php h1.wp-heading-inline').length) {
                    $('body.post-type-job.post-new-php h1.wp-heading-inline').after(`
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="/wp-admin/admin.php?page=off-work" class="page-title-action">Off Work</a>
						<a href="/wp-admin/admin.php?page=work-hours" class="page-title-action">Work Hours</a>
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                    `);
                }

                if ($('body.post-type-job.edit-php .page-title-action').length) {
                    $('body.post-type-job.edit-php .page-title-action').after(`
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="/wp-admin/admin.php?page=off-work" class="page-title-action">Off Work</a>
						<a href="/wp-admin/admin.php?page=work-hours" class="page-title-action">Work Hours</a>
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
						<a href="#" class="page-title-action send-notification-btn add-new-item green-button" page="#" data-popup-attr="&isAssignWorkerPopup=true" empty-message="Please choose a job first">Assign/Send Worker</a>
						<a href="edit.php?post_type=quote" class="page-title-action grey-button">Quotes</a>	
						<a href="#" class="page-title-action post-pdf-download" style="display:none;">Download Job Order</a>	
                    `);
                }
			
			
				//	Schedule and Add New Job Button on every page but not on quotes page
				if (
					($('body.taxonomy-city h1.wp-heading-inline, body.taxonomy-province h1.wp-heading-inline').length || 
					!$("body").hasClass("post-type-job")) &&
					!$("body").hasClass("post-type-quote")
				) {
                    $('body h1.wp-heading-inline, body h1#add-new-user').after(`
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                        <a href="/wp-admin/post-new.php?post_type=job" class="page-title-action">Add New Job</a>
                    `);
                }
			
			
				// Appending Add Buttons for CPT fields and User Fields
				$('body.post-type-job .acf-field-select[data-name="customer"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=customer">Add Customer</a>');
				$('body.post-type-job .acf-field-select[data-name="operator"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=operator">Add Operator</a>');
				$('body.post-type-job .acf-field-user[data-name="sales_agent"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=sales_agent">Add Sales Agent</a>');
				$('body.post-type-job .acf-field-select[data-name="helper"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/user-new.php?role=helper">Add Helper</a>');
				$('body.post-type-job .acf-field-post-object[data-name="company"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/post-new.php?post_type=company">Add Company</a>');
				$('body.post-type-job .acf-field-select[data-name="work_type"] .acf-label').append('<a href="#" class="add-new-item add-work-type-btn" page="#" data-refresh-field="work_type" empty-message="Please choose a company first">Add Work Type</a>');
			$('body.post-type-job .acf-field-select[data-name="location"] .acf-label').append('<a href="#" class="add-new-item add-location-btn" page="#"  data-refresh-field="location" empty-message="Please choose a company first">Add Location</a>');
			$('body.post-type-job .acf-field-taxonomy[data-name="city"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/edit-tags.php?taxonomy=city&post_type=job">Manage Cities</a>');
			$('body.post-type-job .acf-field-taxonomy[data-name="province"] .acf-label').append('<a href="#" class="add-new-item" page="/wp-admin/edit-tags.php?taxonomy=province&post_type=job">Manage Provinces</a>');
			$('body.post-type-job .acf-field-select[data-name="forman"] .acf-label').append('<a href="#" class="add-new-item add-forman-btn" page="#"  data-refresh-field="forman" empty-message="Please choose a customer first">Add Forman</a>');
			
			
			
			// Quotes Pages
			if ($('body.post-type-quote.post-php .page-title-action').length) {
                    $('body.post-type-quote.post-php .page-title-action').after(`
                        <a href="edit.php?s=&post_status=all&post_type=quote&action=-1&m=0&quote_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action grey-button">Quotes</a>
                        <a href="#" class="page-title-action post-pdf-download">Download Quote Pdf</a>
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                    `);
                }
			
				// Job Post New Page
                if ($('body.post-type-job.quote-new-php h1.wp-heading-inline').length) {
                    $('body.post-type-job.quote-new-php h1.wp-heading-inline').after(`
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="edit.php?s=&post_status=all&post_type=quote&action=-1&m=0&quote_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action grey-button">Quotes</a>
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                    `);
                }

                if ($('body.post-type-quote.edit-php .page-title-action').length) {
                    $('body.post-type-quote.edit-php .page-title-action').after(`
                        <a href="" class="page-title-action">Refresh Status</a>
						<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
						<a href="#" class="page-title-action send-notification-btn add-new-item green-button" page="#" data-popup-attr="&isSendQuotePopup=true" empty-message="Please choose a quote first">Send Quote</a>
						<a href="edit.php?s=&post_status=all&post_type=quote&action=-1&m=0&quote_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action grey-button">Quotes</a>
						<a href="#" class="page-title-action post-pdf-download" style="display:none;">Download Quote Pdf</a>	
                    `);
                }
            <?php else : ?>
                // Customer / operator view
				// Job Edit Page
                if ($('body.post-type-job.post-php .page-title-action').length) {
                    $('body.post-type-job.post-php .page-title-action').after(`
                        <a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=${current_date}&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
                        <a href="#" class="page-title-action post-pdf-download">Download Job Order</a>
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
    $allowed_roles = array('administrator', 'owner', 'sales_agent', 'admin');

    // Fields to make readonly for non-allowed users
    $readonly_fields = array(
        'company',
        'location',
        'work_type',
		'work_type_quotes',
        'operator',
		'order_sequence',
        'customer',
        'sales_agent',
		'helper',
        'job_date',
		'quote_date',
        'po_number',
        'job_number',
        'notes',
        'city',
        'province',
        'phone',
        'forman',
		'estimator',
		'email',
		'exclusion',
		'qty',
		'description',
		'unit',
		'price',
		'at_shop',
		'start_time'
    );

    // If user is a helper → disable all fields   (skip if it also has operator role)
	if ((in_array('helper', (array) $user->roles, true) || in_array('viewer', (array) $user->roles, true) )
		&& !in_array('operator', (array) $user->roles, true)) {
        $field['readonly'] = 1;
		$field['wrapper']['class'] .= ' acf-force-readonly'; // handling via JS with this class
        return $field;
    }

    // 🔹 Otherwise, check normal readonly logic
    if (in_array($field['name'], $readonly_fields, true) && !array_intersect($allowed_roles, (array) $user->roles)) {
        $field['readonly'] = 1;
		$field['wrapper']['class'] .= ' acf-force-readonly'; // handling via JS with this class
    }


    return $field;
}
add_filter('acf/load_field', 'job_fields_readonly');




function job_fields_readonly_js() {
	$user = wp_get_current_user();
	$roles = (array) $user->roles;
	
	if (( in_array( 'helper', $roles, true ) || in_array( 'viewer', $roles, true ) )
        && ! in_array( 'operator', $roles, true )) {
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

function auto_refresh_job_pages() {
    global $typenow, $post;

    // Check post type in both edit & listing screens
    $current_post_type = $typenow;

    if (!$current_post_type && isset($post->post_type)) {
        $current_post_type = $post->post_type;
    }

    // Only output script for 'job' post type
    if ($current_post_type !== 'job') {
        return;
    }
    ?>

    <script type="text/javascript">
        (function () {
            const refreshInterval = 300000; // 5 minutes

            setTimeout(() => {
                console.log("Auto-refreshing Job admin page...");
                location.reload();
            }, refreshInterval);
        })();
    </script>

    <?php
}
add_action('admin_footer-post.php', 'auto_refresh_job_pages');
add_action('admin_footer-edit.php', 'auto_refresh_job_pages');


/****************************************************************
 * Auto refresh Job edit screen every 5 minutes -> ends
****************************************************************/












/****************************************************************
 * Add custom columns to Job CPT list. -> starts
****************************************************************/


// Show post id as prefix to title
add_filter( 'the_title', 'add_post_id_prefix_to_title', 10, 2 );
function add_post_id_prefix_to_title( $title, $post_id ) {
    // Only apply in admin list table for your post type
    if ( is_admin() && (get_post_type( $post_id ) === 'job' || get_post_type( $post_id ) === 'quote') ) {
        return $post_id . ' - ' . $title;
    }

    return $title;
}


function add_job_custom_columns( $columns ) {
	
	// Remove the default Date column
    unset( $columns['date'] );
	
    // Insert new columns after the title column
    $new_columns = [];
    $new_columns['status'] = __( 'Status', 'textdomain' );

    foreach ( $columns as $key => $value ) {
        $new_columns[ $key ] = $value;

        if ( $key === 'title' ) {
			$new_columns['order_sequence'] = __( 'Sequence', 'textdomain' );
            $new_columns['operator'] = __( 'Worker Name', 'textdomain' );
			$new_columns['helper'] = __( 'Helper', 'textdomain' );
            $new_columns['start_time'] = __( 'Start', 'textdomain' );
            $new_columns['arrive_time'] = __( 'Arrival', 'textdomain' );
            $new_columns['customer'] = __( 'Customer', 'textdomain' );
            $new_columns['location'] = __( 'Site Location', 'textdomain' );
            $new_columns['city'] = __( 'City', 'textdomain' );
			$new_columns['truck_number'] = __( 'Truck No.', 'textdomain' );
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
		
		case 'order_sequence':
            $order_sequence = get_field( 'order_sequence', $post_id );
            if ( !$order_sequence ) {
                $order_sequence = '-';
            }
			
			$shop_time = get_field('shop_time', $post_id);
			$finish_time = get_field('finish_time', $post_id);

			echo '<span class="operator-times-data" data-shop-time="' . esc_attr($shop_time) . '" data-finish-time="' . esc_attr($finish_time) . '">' . esc_html($order_sequence) . '</span>';
        	break;
			
        case 'operator':
		$operator_ids = get_field('operator', $post_id);

		if (!empty($operator_ids) && is_array($operator_ids)) {
			$operator_names = [];

			foreach ($operator_ids as $operator_id) {
				$operator = get_user_by('id', $operator_id);

				if ($operator) {
					$full_name = get_field('full_name', 'user_' . $operator_id);
					$name_to_show = !empty($full_name) ? $full_name : $operator->display_name;

					$operator_names[] = esc_html(trim($name_to_show));
				}
			}
			echo !empty($operator_names) ? implode(', ', $operator_names) : '<em>-</em>';
		} else {
			echo '<em>-</em>';
		}
		break;
			
		case 'helper':
		$helper_ids = get_field('helper', $post_id);

		if (!empty($helper_ids) && is_array($helper_ids)) {
			$helper_names = [];

			foreach ($helper_ids as $helper_id) {
				$helper = get_user_by('id', $helper_id);

				if ($helper) {
					$full_name = get_field('full_name', 'user_' . $helper_id);
					$name_to_show = !empty($full_name) ? $full_name : $helper->display_name;

					$helper_names[] = esc_html(trim($name_to_show));
				}
			}
			echo !empty($helper_names) ? implode(', ', $helper_names) : '<em>-</em>';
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
			
		case 'arrive_time':
            $finish_time = get_field( 'arrive_time', $post_id );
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
				$full_name = get_field('full_name', 'user_' . $customer_id);
				$name_to_show = !empty($full_name) ? $full_name : $customer->display_name;
				echo esc_html($name_to_show);
			} else {
				echo '<em>-</em>';
			}
            break;
		
		case 'location':
            $location = get_field( 'job_site_information_location', $post_id );
            if ( $location ) {
                // Encode the location for Google Maps
				$map_link = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($location);
				echo '<a href="' . esc_url($map_link) . '" target="_blank" rel="noopener" style="text-decoration:underline;">' . esc_html($location) . '</a>';
            } else {
                echo '<em>-</em>';
            }
            break;
		
		case 'city':
            $city_id = get_field('job_site_information_city', $post_id);
			if ($city_id) {
				$term = get_term($city_id);
				if (!is_wp_error($term) && $term) {
					echo esc_html($term->name);
				} else {
					echo '<em>-</em>';
				}
			} else {
				echo '<em>-</em>';
			}
            break;
		
		case 'status':
    $status = get_field('job_status', $post_id);

    // All possible statuses
    $statuses = [
        'Open',
		'Sent',
        'In Route',
        'In Progress',
        'Complete',
        'Job Ticket Received',
        'Closed'
    ];

    $colors = [
		'Open'                   => ['bgcolor' => '#e3e3e3', 'textcolor' => '#000000'],
		'Sent'                   => ['bgcolor' => '#008000', 'textcolor' => '#ffffff'],
		'In Route'               => ['bgcolor' => '#f1c40f', 'textcolor' => '#000000'], // yellow
		'In Progress'            => ['bgcolor' => '#e67e22', 'textcolor' => '#ffffff'],
		'Complete'               => ['bgcolor' => '#3498db', 'textcolor' => '#ffffff'], // blue
		'Job Ticket Received'    => ['bgcolor' => '#9b59b6', 'textcolor' => '#ffffff'], // purple
		'Quote Ticket Received'  => ['bgcolor' => '#9b59b6', 'textcolor' => '#ffffff'], // purple
		'Closed'                 => ['bgcolor' => '#e74c3c', 'textcolor' => '#ffffff'], // red
	];

    $default_color = ['bgcolor' => '#333333', 'textcolor' => '#ffffff'];
	$color = isset($colors[$status]) ? $colors[$status] : $default_color;

    // Convert to initials
    $words = preg_split('/\s+/', trim($status));
    $initials = '';
    foreach ($words as $word) {
        $initials .= strtoupper($word[0]);
    }

			
	// Check if user is allowed to change status then allow change else show static status
	$user  = wp_get_current_user();
    $roles = (array) $user->roles;
	$is_admin_like = in_array('administrator', $roles, true) || in_array('owner', $roles, true) || in_array('viewer', $roles, true) || in_array('admin', $roles, true);

	echo '<div class="job-status-wrapper" data-post-id="' . esc_attr($post_id) . '">';

	// If user is admin → clickable badge + dropdown
	if ( $is_admin_like ) {
		echo '<span class="job-status-badge" style="background-color:' . esc_attr($color['bgcolor']) . ';color:' . esc_attr($color['textcolor']) . ';">' 
			. esc_html($initials) . 
		'</span>';

		echo '<select class="job-status-select" style="display:none;margin-top:4px;width:100%;">
			<option value="">Select Status</option>';

		foreach ($statuses as $s) {
			echo '<option value="' . esc_attr($s) . '" ' . selected($status, $s, false) . '>' . esc_html($s) . '</option>';
		}

		echo '</select>';
	}
	// If not admin → show non-clickable badge only
	else {
		echo '
		<span class="job-status-badge display-block-imp" style="background-color:' . esc_attr($color['bgcolor']) . ';color:' . esc_attr($color['textcolor']) . ';">' 
			. esc_html($initials) . 
		'</span>';
	}

	echo '</div>';
    break;


    }
}
add_action( 'manage_job_posts_custom_column', 'render_job_custom_columns', 10, 2 );


/****************************************************************
 * Add custom columns to Job CPT list. -> ends
****************************************************************/







/****************************************************************
 * Update Job Status -> starts
****************************************************************/

add_action('wp_ajax_update_post_status', function() {

    $post_id = intval($_POST['post_id']);
    $status  = sanitize_text_field($_POST['status']);

    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error(['message' => 'Permission denied']);
    }

    update_field('job_status', $status, $post_id);
	update_field('quote_status', $status, $post_id);

    // Colors and initials for return
    $colors = [
		'Open'                   => ['bgcolor' => '#e3e3e3', 'textcolor' => '#000000'],
		'Sent'                   => ['bgcolor' => '#008000', 'textcolor' => '#ffffff'],
		'In Route'               => ['bgcolor' => '#f1c40f', 'textcolor' => '#000000'], // yellow
		'In Progress'            => ['bgcolor' => '#d78b00', 'textcolor' => '#ffffff'],
		'Complete'               => ['bgcolor' => '#176aa1', 'textcolor' => '#ffffff'], // blue
		'Job Ticket Received'    => ['bgcolor' => '#9b59b6', 'textcolor' => '#ffffff'], // purple
		'Quote Ticket Received'  => ['bgcolor' => '#9b59b6', 'textcolor' => '#ffffff'], // purple
		'Closed'                 => ['bgcolor' => '#e74c3c', 'textcolor' => '#ffffff'], // red
	];
    $default_color = ['bgcolor' => '#333333', 'textcolor' => '#ffffff'];
	$color = isset($colors[$status]) ? $colors[$status] : $default_color;

    $words = preg_split('/\s+/', trim($status));
    $initials = '';
    foreach ($words as $word) {
        $initials .= strtoupper($word[0]);
    }

    wp_send_json_success(['color' => $color, 'initials' => $initials]);
});

/****************************************************************
 * Update Job Status -> ends
****************************************************************/













/****************************************************************
 * Show users only assigned jobs -> starts
****************************************************************/
add_action('pre_get_posts', function ($query) {
    // Only modify admin job list main query
    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    global $pagenow;
    if ( $pagenow !== 'edit.php' ) {
        return;
    }

    $post_type = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';
    if ( $post_type !== 'job' ) {
        return;
    }

    // Initialize meta_query
    $meta_query = [];

    // 🔹 1. Filter by selected job date if provided
    if ( ! empty($_GET['job_date']) ) {
        $date = sanitize_text_field($_GET['job_date']);
        $timestamp = strtotime($date);

        if ( $timestamp !== false && $timestamp > 0 ) {
            $formatted_date = date('Ymd', $timestamp);
            $meta_query[] = [
                'key'     => 'job_date',
                'value'   => $formatted_date,
                'compare' => '=',
            ];
        }
    }

    // 🔹 2. Role-based filtering by ACF user object field
    $user_id = get_current_user_id();
    if ( ! $user_id ) {
        $query->set('post__in', [0]);
        return;
    }

    $user  = wp_get_current_user();
    $roles = (array) $user->roles;

    // Allow full view for admin, owner, and viewer
    if ( current_user_can('administrator') || in_array('owner', $roles, true) || in_array('viewer', $roles, true) || in_array('sales_agent', $roles, true) || in_array('admin', $roles, true) ) {
        // Still sort for them below
    } else {
        // Build sub-meta-query for assigned users
        $assigned_query = ['relation' => 'OR'];

        // Helper function for both single/multiple user fields
        $build_meta_check = function($meta_key) use ($user_id) {
            return [
                'relation' => 'OR',
                [
                    'key'     => $meta_key,
                    'value'   => $user_id,
                    'compare' => '=',
                ],
                [
                    'key'     => $meta_key,
                    'value'   => '"' . $user_id . '"',
                    'compare' => 'LIKE',
                ],
            ];
        };
		
		
		// Define role priority (highest → lowest)
		$role_priority = ['helper', 'operator', 'customer'];
		
		$current_user = wp_get_current_user();
		$user_roles   = (array) $current_user->roles;

		$role_to_field = [
			'operator' => 'operator',
			'helper'   => 'helper',
			'customer' => 'customer',
		];

		// Add meta checks for every role the user has
		foreach ($role_to_field as $role => $field) {
			if (in_array($role, $user_roles, true)) {
				$assigned_query[] = $build_meta_check($field);
			}
		}

        // Add field conditions based on user role
        if ($primary_role === 'operator') {
			$assigned_query[] = $build_meta_check('operator');
		} elseif ($primary_role === 'helper') {
			$assigned_query[] = $build_meta_check('helper');
		} elseif ($primary_role === 'customer') {
			$assigned_query[] = $build_meta_check('customer');
		}
        $meta_query[] = $assigned_query;
    }

    // Apply meta query if built
    if ( ! empty($meta_query) ) {
        // Ensure proper relation
        if ( count($meta_query) > 1 ) {
            $meta_query['relation'] = 'AND';
        }
        $query->set('meta_query', $meta_query);
    }

	
	
    // Default sorting by operator (select field)
    // Primary Sorting -> Operator
    // Secondary Sorting -> Order Sequence
    $meta_query['operator_clause'] = ['key' => 'operator'];
    $meta_query['sequence_clause'] = ['key' => 'order_sequence'];

    // Apply the combined meta_query
    $query->set('meta_query', $meta_query);

    // Set ordering
    $query->set('orderby', [
        'operator_clause' => 'ASC',   // first sort by operator
        'sequence_clause' => 'ASC',   // then by sequence number
    ]);

    $query->set('order', 'ASC');

});


/****************************************************************
 * Show users only assigned jobs -> ends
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















/****************************************************************
 * Filter Jobs List via Calendar on job_date field -> starts
****************************************************************/

/**
 * 1) Render the date filter markup (no inline JS here)
 */
add_action('restrict_manage_posts', function ($post_type) {
	if ($post_type !== 'job') {
		return;
	}
	
	global $wpdb;

	$selected = isset($_GET['job_date']) ? sanitize_text_field($_GET['job_date']) : '';
	
	// --- Calculate current week (Sunday → Saturday) ---
	$today_iso   = current_time('Y-m-d\TH:i:sP');
	$today_date  = date('Y-m-d', strtotime($today_iso));
	$current_day = date('w', strtotime($today_iso)); // 0=Sunday
	$sunday_date = date('Y-m-d', strtotime("$today_date -$current_day days"));

	// --- Count jobs per day based on ACF field job_date (stored as Ymd) ---
	$week_counts = [];
	for ($i = 0; $i < 7; $i++) {
		$date = date('Y-m-d', strtotime("$sunday_date +$i days"));
		$timestamp = strtotime($date);

		if ($timestamp !== false && $timestamp > 0) {
			$formatted_date = date('Ymd', $timestamp); // Convert to ACF format
			$count = (int) $wpdb->get_var($wpdb->prepare("
				SELECT COUNT(p.ID)
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm
					ON p.ID = pm.post_id
				WHERE p.post_type = 'job'
				  AND p.post_status = 'publish'
				  AND pm.meta_key = 'job_date'
				  AND pm.meta_value = %s
			", $formatted_date));

			$week_counts[$i] = $count;
		} else {
			$week_counts[$i] = 0;
		}
	}
	?>
	<div style="display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap;">
		<button type="button" class="button show-all-accordians">Collapse All</button>
		<button type="button" class="button hide-all-accordians">Minimize All</button>
	</div>
	<div id="job-date-filter" style="display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap;">
		<div id="week-day-buttons">
			<?php
			// Generate Sunday → Saturday buttons dynamically
			$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
			foreach ($days as $i => $day) {
				$count = $week_counts[$i];
				$label = $count > 0 ? sprintf('%s (%d)', $day, $count) : $day;
				printf(
					'<button type="button" class="button week-day-btn" data-day="%s">%s</button>',
					esc_attr($day),
					esc_html($label)
				);
			}
			?>
		</div>
		<button type="button" id="job-date-prev" class="button" aria-label="Previous day">◀</button>
		<input
			type="date"
			name="job_date"
			id="job_date"
			value="<?php echo esc_attr($selected); ?>"
			lang="en-US"
			aria-label="Filter by Job Date"
		/>
		<button type="button" id="job-date-next" class="button" aria-label="Next day">▶</button>
	</div>
	<?php
});

add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'edit.php') return;

	$post_type = $_GET['post_type'] ?? '';
	if ($post_type !== 'job') return;
	
	// Show Row Actions if user is viewing Trashed Jobs
	if(isset($_GET['post_status']) && $_GET['post_status'] === "trash"){
		echo '<style>body.wp-admin.post-type-job.edit-php .wp-list-table .row-actions{display: block!important;}</style>';
	}

	// --- Get server-based dates (with timezone) ---
	$today_iso   = current_time('Y-m-d\TH:i:sP'); // site time with offset (e.g. 2025-10-29T00:00:00+05:00)
	$today_date  = date('Y-m-d', strtotime($today_iso));
	$current_day = date('w', strtotime($today_iso)); // 0=Sunday
	$sunday_date = date('Y-m-d', strtotime("$today_date -$current_day days"));

	$script = <<<JS
	jQuery(document).ready(function($) {
		try {
			const input      = $('#job_date');
			const form       = input.closest('form');
			const prevBtn    = $('#job-date-prev');
			const nextBtn    = $('#job-date-next');
			const dayButtons = $('.week-day-btn');

			if (!input.length) return;

			const today  = new Date('{$today_iso}');
			const sunday = new Date('{$sunday_date}T00:00:00'); // local site sunday base
			const selectedDate = input.val() ? new Date(input.val() + 'T00:00:00') : null;

			function submitWithNewDate(newDate) {
				input.val(newDate);
				form.find('input[name="paged"]').val('');
				form.trigger('submit');
			}

			function changeDate(days) {
				let current = input.val() ? new Date(input.val() + 'T00:00:00') : new Date(today);
				current.setDate(current.getDate() + days);
				const formatted = current.toISOString().split('T')[0];
				submitWithNewDate(formatted);
			}

			prevBtn.on('click', e => { e.preventDefault(); changeDate(-1); });
			nextBtn.on('click', e => { e.preventDefault(); changeDate(1); });

			if (dayButtons.length) {
				dayButtons.each(function(i) {
					const btn = $(this);
					const date = new Date(sunday);
					date.setDate(sunday.getDate() + i);

					const formatted = date.toISOString().split('T')[0];
					const isToday = date.toDateString() === today.toDateString();
					const isSelected = selectedDate && date.toDateString() === selectedDate.toDateString();

					btn.css({
						background: isSelected ? '#1e8cbe' : '',
						color:      isSelected ? '#fff' : '',
						border:     isToday && !isSelected ? '2px solid #1e8cbe' : ''
					});

					btn.on('click', e => {
						e.preventDefault();
						submitWithNewDate(formatted);
					});
				});
			}
		} catch (err) {
			console.error('Job date script error:', err);
		}
	});
	JS;

	wp_add_inline_script('jquery', $script);
});






/****************************************************************
 * Filter Jobs List via Calendar on job_date field -> ends
****************************************************************/











/****************************************************************
 * Delete Job Posts with Prompt Message -> starts
****************************************************************/

add_action( 'admin_head', function() {
    $screen = get_current_screen();
    if ( $screen->post_type === 'job' ) : ?>
        <style>
            /* Simple modal styling */
            #custom-trash-confirm {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.4);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            }
            #custom-trash-confirm .modal-content {
                background: #fff;
                padding: 20px 30px;
                border-radius: 8px;
                text-align: center;
                max-width: 400px;
                width: 90%;
                box-shadow: 0 5px 25px rgba(0,0,0,0.2);
            }
			#trash-message{
				font-size: 16px;
			}
            #custom-trash-confirm button {
                margin: 4px;
                padding: 8px 10px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
				min-width: 75px;
            }
            #custom-trash-confirm .yes-btn {
                background: #d63638;
                color: #fff;
            }
            #custom-trash-confirm .no-btn {
                background: #ccc;
            }
			@media (max-width: 767px){
				#custom-trash-confirm .modal-content {
					padding: 20px 10px;
				}
			}
        </style>

        <div id="custom-trash-confirm">
            <div class="modal-content">
                <p id="trash-message"></p>
                <button class="yes-btn">Yes</button>
                <button class="no-btn">Cancel</button>
            </div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function ($) {
            let targetUrl = '';

            $('a.submitdelete').on('click', function (e) {
                e.preventDefault();
                targetUrl = $(this).attr('href');
                const jobTitle = $("#title").val();
                $('#trash-message').text(`Are you sure you want to move "${jobTitle}" to Trash?`);
                $('#custom-trash-confirm').fadeIn(150).css("display","flex");
            });

            // Handle buttons
            $('#custom-trash-confirm .yes-btn').on('click', function () {
                window.location.href = targetUrl;
            });
            $('#custom-trash-confirm .no-btn').on('click', function () {
                $('#custom-trash-confirm').fadeOut(150);
            });
        });
        </script>
    <?php
    endif;
});


/****************************************************************
 * Delete Job Posts with Prompt Message -> ends
****************************************************************/





/****************************************************************
 * Update is_post_editing field -> starts
****************************************************************/
function update_is_post_editing_field_callback() {

    $post_id = intval($_POST['post_id'] ?? 0);
    $is_popup_editing = intval($_POST['is_popup_editing'] ?? 0);

    if (!$post_id) {
        wp_send_json_error('Missing post ID');
    }

    // Example: Update an ACF field or meta field
    update_field('is_popup_editing', $is_popup_editing, $post_id);

    wp_send_json_success('Field updated' . get_field('is_popup_editing', $post_id));
}
add_action('wp_ajax_update_is_post_editing_field', 'update_is_post_editing_field_callback');

/****************************************************************
 * Update is_post_editing field -> ends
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
	$customer_name = get_field('full_name', 'user_'.$customer_id);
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
	
	if ($job_status === "Job Ticket Received") {
		
		$customer_email = get_field('customer_acknowledgement_customer_email', $post_id);
        if ( $customer_email ) {
 			$job_link = get_signle_sign_on_link_for_post($customer->ID, $post_id);
				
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
							<p>Hello {$customer_name},</p>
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
	
	

	//Run only when updated via popup (Assign Worker)
    if (get_field('is_popup_editing', $post_id) !== "1") {
        return;
    }
	
	// again set to 0
	update_field('is_popup_editing', "0", $post_id);
	
    /*****************************************************************************
	 * Send Job Assigned Email to Assigned operator
	*****************************************************************************/
	
    $new_operator_ids = get_field('operator', $post_id);
	if (!is_array($new_operator_ids)) {
		$new_operator_ids = [];
	}

	// Get previously assigned operators (stored as array)
// 	$old_operator_ids = get_post_meta($post_id, '_old_operator_ids', true);
// 	$old_operator_ids = $old_operator_ids ? (array) maybe_unserialize($old_operator_ids) : [];

	// Find newly added operators
// 	$new_assigned_operators = array_diff($new_operator_ids, $old_operator_ids);

	// 🧠 Always update the stored list (even if empty or changed)
// 	update_post_meta($post_id, '_old_operator_ids', $new_operator_ids);

	// If new operators, send emails
	if (!empty($new_operator_ids)) {
		// Job info
		$job_title = get_the_title($post_id);
		$company_name = get_bloginfo('name');
		$thumb_url = get_the_post_thumbnail_url($post_id, 'medium'); // optional

		foreach ($new_operator_ids as $operator_id) {
			$new_operator = get_user_by('id', $operator_id);
			$new_operator_name = get_field('full_name', 'user_'.$operator_id);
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
				<p>Hello {$new_operator_name},</p>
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
			
			
			// Send text messages to operators
			$operator_phone = get_field('phone', 'user_'.$operator_id);
			if($operator_phone){
				
				// Build clean text message
				$message = "New Job Assigned!\n\n";
				$message .= "Hello {$new_operator_name},\n";
				$message .= "You have been assigned a new job: {$job_title}.\n";
				$message .= "View details: {$job_link}\n";
				$message .= "Best regards,\n{$company_name}";
				
				// Send SMS via WPSMS plugin
				if(function_exists('twl_send_sms')) {
					twl_send_sms(array(
						'number_to' => $operator_phone,
						'message'   => $message
					));
				}
			}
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
// 	$old_helper_ids = get_post_meta($post_id, '_old_helper_ids', true);
// 	$old_helper_ids = $old_helper_ids ? (array) maybe_unserialize($old_helper_ids) : [];

	// Find newly added helper
// 	$new_assigned_helpers = array_diff($new_helper_ids, $old_helper_ids);

	// 🧠 Always update the stored list (even if empty or changed)
// 	update_post_meta($post_id, '_old_helper_ids', $new_helper_ids);

	// If new helpers, send emails
	if (!empty($new_helper_ids)) {
		// Job info
		$job_title = get_the_title($post_id);
		$company_name = get_bloginfo('name');
		$thumb_url = get_the_post_thumbnail_url($post_id, 'medium'); // optional

		foreach ($new_helper_ids as $helper_id) {
			$new_helper = get_user_by('id', $helper_id);
			$new_helper_name = get_field('full_name', 'user_'.$helper_id);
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
				<p>Hello {$new_helper_name},</p>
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
			
			
			// Send text messages to operators
			$helper_phone = get_field('phone', 'user_'.$helper_id);
			if($helper_phone){
				
				// Build clean text message
				$message = "New Job Assigned!\n\n";
				$message .= "Hello {$new_helper_name},\n";
				$message .= "You have been assigned a new job: {$job_title}.\n";
				$message .= "View details: {$job_link}\n";
				$message .= "Best regards,\n{$company_name}";
				
				// Send SMS via WPSMS plugin
				if(function_exists('twl_send_sms')) {
					twl_send_sms(array(
						'number_to' => $helper_phone,
						'message'   => $message
					));
				}
			}
		}
	}
	
	update_field('job_status', "Sent", $post_id);
	
	
	
	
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

function move_publish_metabox_to_bottom_all() {
    $post_types = get_post_types([], 'names'); // get all post type names

    foreach ($post_types as $post_type) {
        remove_meta_box('submitdiv', $post_type, 'side');
        add_meta_box('submitdiv', __('Publish'), 'post_submit_meta_box', $post_type, 'normal', 'low');
    }
}
add_action('add_meta_boxes', 'move_publish_metabox_to_bottom_all');


/****************************************************************
 * Move Publish Meta Box to Bottom -> ends
****************************************************************/









/****************************************************************
 * Generate PDF Ajax Function -> starts
****************************************************************/

function ajax_generate_post_pdf() {
    if ( ! isset($_POST['post_id']) ) {
        wp_send_json_error('Missing Post ID');
    }

    $post_id = intval($_POST['post_id']);
	if (get_post_type($post_id) === 'job') {
		$pdf = generate_job_pdf($post_id);
	} elseif (get_post_type($post_id) === 'quote') {
		$pdf = generate_quote_pdf($post_id);
	}

    if ( $pdf ) {
        wp_send_json_success($pdf); // returns array(id, url, path)
    } else {
        wp_send_json_error('PDF generation failed');
    }
}
add_action('wp_ajax_generate_post_pdf', 'ajax_generate_post_pdf');
add_action('wp_ajax_nopriv_generate_post_pdf', 'ajax_generate_post_pdf'); // if non-logged in users can call
 
/****************************************************************
 * Generate Acknowledgement PDF Ajax Function -> ends
****************************************************************/
