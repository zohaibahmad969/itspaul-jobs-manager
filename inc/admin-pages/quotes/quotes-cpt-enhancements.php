<?php


/****************************************************************
 * Redirect users to quotes page with today date -> starts
****************************************************************/

add_action('admin_init', function() {

    // Must be in admin
    if (!is_admin() || isset($_GET['all_posts']) || isset($_GET['post_status'])) return;

    // Check we are on the Quote CPT list page
    if (
        isset($_GET['post_type']) &&
        $_GET['post_type'] === 'quote' &&
        isset($_GET['page']) === false && // not another admin subpage
        is_admin() &&
        strpos($_SERVER['REQUEST_URI'], 'edit.php') !== false
    ) {

        // If already filtered, stop
        if (isset($_GET['quote_date'])) {
            return;
        }

        // Get today's date based on WP timezone
        $today = current_time('Y-m-d');

        // Build redirect URL
        $url = add_query_arg([
            'post_type'     => 'quote',
            'quote_date'    => $today,
            'filter_action' => 'Filter',
        ], admin_url('edit.php'));

        // Redirect
        wp_safe_redirect($url);
        exit;
    }
});



/****************************************************************
 * Redirect users to quotes page with today date -> starts
****************************************************************/













/****************************************************************
 * Redirect users to quotes page always -> starts
****************************************************************/

add_action('trashed_post', function($post_id) {
    // Check if the trashed post is of type 'quote'
    if (get_post_type($post_id) === 'quote') {

        // For all users:
        $current_date = date('Y-m-d');

		// Build the dynamic URL
		$url = admin_url("edit.php?s=&post_status=all&post_type=quote&action=-1&m=0&quote_date={$current_date}&filter_action=Filter&paged=1&action2=-1");
        wp_safe_redirect( $url );
        exit;
    }
});


/****************************************************************
 * Redirect logged-in users to quotes page always -> ends
****************************************************************/












/****************************************************************
 * Redirect users to quotes page after saving quote post -> starts
****************************************************************/

add_action('acf/save_post', function($post_id) {
    // Only for 'quote' post type
    if (get_post_type($post_id) !== 'quote') {
        return;
    }

    // Only run in admin area
    if (!is_admin()) {
        return;
    }
	
	if (get_field('is_popup_editing', $post_id) === "1") {
        return;
    }

	if(get_field('quote_status', $post_id) === "Complete"){
		update_field('quote_status', 'Quote Ticket Received', $post_id);
	}
	
    // Get the updated ACF field
    $quote_date = get_field('quote_date', $post_id);

    if ($quote_date) {
        // Convert to YYYY-MM-DD format for URL
        $timestamp = strtotime(str_replace('/', '-', $quote_date));
        $formatted_date = $timestamp ? date('Y-m-d', $timestamp) : $quote_date;

        // Add redirect filter dynamically
        add_filter('redirect_post_location', function($location) use ($formatted_date) {
            // Build clean redirect URL to quote list filtered by that date
            $url = add_query_arg([
                'post_type'     => 'quote',
                'quote_date'      => $formatted_date,
                'filter_action' => 'Filter',
            ], admin_url('edit.php'));

            return $url;
        });
    }else{
		 // Add redirect filter dynamically
        add_filter('redirect_post_location', function($location) {
            // Build clean redirect URL to quote list
            $url = add_query_arg([
                'post_type'     => 'quote',
            ], admin_url('edit.php'));

            return $url;
        });
	}
}, 20); // priority 20 ensures ACF fields are already saved





/****************************************************************
 * Redirect users to quotes page after saving quote post -> ends
****************************************************************/









/****************************************************************
 * Add custom columns to Quote CPT list. -> starts
****************************************************************/
function add_quote_custom_columns( $columns ) {
	
	// Remove the default Date column
    unset( $columns['date'] );
	
    // Insert new columns after the title column
    $new_columns = [];
    $new_columns['status'] = __( 'Status', 'textdomain' );

    foreach ( $columns as $key => $value ) {
        $new_columns[ $key ] = $value;

        if ( $key === 'title' ) {
            $new_columns['salesperson'] = __( 'Salesperson Name', 'textdomain' );
        }
    }

    return $new_columns;
}
add_filter( 'manage_quote_posts_columns', 'add_quote_custom_columns' );


/**
 * Render content for custom columns.
 */
function render_quote_custom_columns( $column, $post_id ) {
    switch ( $column ) {
		
		case 'status':
		$status = get_field('quote_status', $post_id);

		// All possible statuses
		$statuses = [
			'Open',
			'Sent',
			'In Route',
			'In Progress',
			'Complete',
			'Quote Ticket Received',
			'Closed'
		];

		$colors = [
			'Open'                 => ['bgcolor' => '#e3e3e3', 'textcolor' => '#000000'],
			'Sent'                 => ['bgcolor' => '#008000', 'textcolor' => '#ffffff'],
			'In Route'             => ['bgcolor' => '#f1c40f', 'textcolor' => '#000000'], // yellow
			'In Progress'          => ['bgcolor' => '#e67e22', 'textcolor' => '#ffffff'],
			'Complete'             => ['bgcolor' => '#3498db', 'textcolor' => '#ffffff'], // blue
			'Quote Ticket Received'  => ['bgcolor' => '#9b59b6', 'textcolor' => '#ffffff'], // purple
			'Closed'               => ['bgcolor' => '#e74c3c', 'textcolor' => '#ffffff'], // red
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
			
   		case 'salesperson':
		$salesperson_id = get_field('sales_agent', $post_id);
		$salesperson = get_user_by('id', $salesperson_id);
		if ($salesperson) {
			$full_name = get_field('full_name', 'user_' . $salesperson_id);
			$name_to_show = !empty($full_name) ? $full_name : $salesperson->display_name;

			echo esc_html(trim($name_to_show));
		} else {
			echo '<em>-</em>';
		}
		break;


    }
}
add_action( 'manage_quote_posts_custom_column', 'render_quote_custom_columns', 10, 2 );


/****************************************************************
 * Add custom columns to Quote CPT list. -> ends
****************************************************************/













/****************************************************************
 * Show users posts according to $_GET['quote_date'] -> starts
****************************************************************/
add_action('pre_get_posts', function ($query) {
    // Only modify admin quote list main query
    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    global $pagenow;
    if ( $pagenow !== 'edit.php' ) {
        return;
    }

    $post_type = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';
    if ( $post_type !== 'quote' ) {
        return;
    }

    // Initialize meta_query
    $meta_query = [];
	
  // Filter by selected quote date if provided
    if ( ! empty($_GET['quote_date']) ) {
        $date = sanitize_text_field($_GET['quote_date']);
        $timestamp = strtotime($date);

        if ( $timestamp !== false && $timestamp > 0 ) {
            $formatted_date = date('Ymd', $timestamp);
            $meta_query[] = [
                'key'     => 'quote_date',
                'value'   => $formatted_date,
                'compare' => '=',
            ];
        }
    }

    // Apply meta query if built
    if ( ! empty($meta_query) ) {
        // Ensure proper relation
        if ( count($meta_query) > 1 ) {
            $meta_query['relation'] = 'AND';
        }
        $query->set('meta_query', $meta_query);
    }

	
	
    // Default sorting by sales_agent (select field)
    // Primary Sorting -> sales_agent
    $meta_query['sales_agent_clause'] = ['key' => 'sales_agent'];

    // Apply the combined meta_query
    $query->set('meta_query', $meta_query);

    // Set ordering
    $query->set('orderby', [
        'sales_agent_clause' => 'ASC',   // first sort by sales_agent
    ]);

    $query->set('order', 'ASC');

});
/****************************************************************
 * Show users posts according to $_GET['quote_date'] -> ends
****************************************************************/











/****************************************************************
 * Filter Quotes List via Calendar on quote_date field -> starts
****************************************************************/

/**
 * 1) Render the date filter markup (no inline JS here)
 */
add_action('restrict_manage_posts', function ($post_type) {
	if ($post_type !== 'quote') {
		return;
	}
	
	global $wpdb;

	$selected = isset($_GET['quote_date']) ? sanitize_text_field($_GET['quote_date']) : '';
	
	// --- Calculate current week (Sunday → Saturday) ---
	$today_iso   = current_time('Y-m-d\TH:i:sP');
	$today_date  = date('Y-m-d', strtotime($today_iso));
	$current_day = date('w', strtotime($today_iso)); // 0=Sunday
	$sunday_date = date('Y-m-d', strtotime("$today_date -$current_day days"));

	// --- Count quotes per day based on ACF field quote_date (stored as Ymd) ---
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
				WHERE p.post_type = 'quote'
				  AND p.post_status = 'publish'
				  AND pm.meta_key = 'quote_date'
				  AND pm.meta_value = %s
			", $formatted_date));

			$week_counts[$i] = $count;
		} else {
			$week_counts[$i] = 0;
		}
	}
	?>
	<div style="margin-bottom:5px;">
		<button type="button" class="button show-all-accordians">Collapse All</button>
		<button type="button" class="button hide-all-accordians">Minimize All</button>
	</div>
	<div id="quote-date-filter" style="display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap;">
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
		<button type="button" id="quote-date-prev" class="button" aria-label="Previous day">◀</button>
		<input
			type="date"
			name="quote_date"
			id="quote_date"
			value="<?php echo esc_attr($selected); ?>"
			lang="en-US"
			aria-label="Filter by Quote Date"
		/>
		<button type="button" id="quote-date-next" class="button" aria-label="Next day">▶</button>
	</div>
	<?php
});

add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'edit.php') return;

	$post_type = $_GET['post_type'] ?? '';
	if ($post_type !== 'quote') return;
	
	// Show Row Actions if user is viewing Trashed Quotes
	if(isset($_GET['post_status']) && $_GET['post_status'] === "trash"){
		echo '<style>body.wp-admin.post-type-quote.edit-php .wp-list-table .row-actions{display: block!important;}</style>';
	}

	// --- Get server-based dates (with timezone) ---
	$today_iso   = current_time('Y-m-d\TH:i:sP'); // site time with offset (e.g. 2025-10-29T00:00:00+05:00)
	$today_date  = date('Y-m-d', strtotime($today_iso));
	$current_day = date('w', strtotime($today_iso)); // 0=Sunday
	$sunday_date = date('Y-m-d', strtotime("$today_date -$current_day days"));

	$script = <<<JS
	jQuery(document).ready(function($) {
		try {
			const input      = $('#quote_date');
			const form       = input.closest('form');
			const prevBtn    = $('#quote-date-prev');
			const nextBtn    = $('#quote-date-next');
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
			console.error('Quote date script error:', err);
		}
	});
	JS;

	wp_add_inline_script('jquery', $script);
});






/****************************************************************
 * Filter Quotes List via Calendar on quote_date field -> ends
****************************************************************/












/****************************************************************
 * Delete Quote Posts with Prompt Message -> starts
****************************************************************/

add_action( 'admin_head', function() {
    $screen = get_current_screen();
    if ( $screen->post_type === 'quote' ) : ?>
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
                const quoteTitle = $("#title").val();
                $('#trash-message').text(`Are you sure you want to move "${quoteTitle}" to Trash?`);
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
 * Delete Quote Posts with Prompt Message -> ends
****************************************************************/












/****************************************************************
 * Duplicate Quotes Posts -> starts
****************************************************************/

/**
 * Enqueue admin scripts/styles for Quote edit screen
 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    // Only on post edit screen
    if ( $hook !== 'post.php' && $hook !== 'post-new.php' ) {
        return;
    }

    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'quote' ) {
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
    wp_localize_script( 'jquery-ui-multidatespicker', 'quoteDuplicateData', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'duplicate_quote_nonce' ),
        'post_id'  => get_the_ID(),
    ) );
} );

/**
 * Output the button + modal HTML. Keep JS minimal here — we will attach initialization
 * only after the MultiDatesPicker script is loaded (see wp_add_inline_script below).
 */
add_action( 'post_submitbox_misc_actions', function () {
    global $post;

    if ( ! $post || $post->post_type !== 'quote' ) {
        return;
    }

    $user  = wp_get_current_user();
    $roles = (array) $user->roles;

    // Allow only owner or admin to see the button
    if ( in_array( 'owner', $roles, true )  || in_array('sales_agent', $roles, true) || in_array('admin', $roles, true) || current_user_can( 'administrator' ) ) :
        ?>
        <div class="misc-pub-section">
            <button type="button" class="button button-secondary" id="duplicate-quote-button">Duplicate Quote</button>
        </div>

        <div id="duplicate-quote-modal" style="display:none;">
            <h2 style="margin-bottom:10px;">Select Dates to Duplicate</h2>
            <div id="quote-date-picker" style="margin-bottom:10px;"></div>
            <p>
                <button class="button button-primary" id="confirm-duplicate-quote">Duplicate</button>
                <button class="button" id="cancel-duplicate-quote">Cancel</button>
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
    if ( ! $screen || $screen->post_type !== 'quote' ) {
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

					var $picker = $('#quote-date-picker');

					// Initialize MultiDatesPicker with options
					$picker.multiDatesPicker({
						dateFormat: 'yy-mm-dd',
						firstDay: 0 // 👈 Start week on Sunday
					});

					$('#duplicate-quote-button').on('click', function(){
						// Open Thickbox inline modal
						tb_show('Duplicate Quote by Dates', '#TB_inline?width=500&height=420&inlineId=duplicate-quote-modal');
					});

					$('#confirm-duplicate-quote').on('click', function(){
						$('#confirm-duplicate-quote').text('Duplicating...');
						var dates = $picker.multiDatesPicker('getDates'); // returns array of date strings
						if (!dates || dates.length === 0) {
							alert('Please select at least one date.');
							return;
						}

						var post_id = quoteDuplicateData.post_id || $('#post_ID').val();

						$.post(quoteDuplicateData.ajax_url, {
							action: 'duplicate_quote_by_dates',
							security: quoteDuplicateData.nonce,
							post_id: post_id,
							dates: dates.join(',')
						}, function(response){
							if (response && response.success) {
								$('#confirm-duplicate-quote').text('Duplicate');
								// optionally reload to show new posts
								window.location.href = response.data.quotes_list_link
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

					$('#cancel-duplicate-quote').on('click', function(){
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
add_action( 'wp_ajax_duplicate_quote_by_dates', function () {
    check_ajax_referer( 'duplicate_quote_nonce', 'security' );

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
					if ( $key === '_quote_date' ) {
						continue;
					}
					update_post_meta( $new_post_id, $key, maybe_unserialize( $value ) );
				}
			}

			// ✅ Set or override quote_date meta (ensure both value + ACF field reference)
			if ( ! empty( $date ) ) {
				// Format date as ACF stores it (Ymd)
				$formatted_date = date( 'Ymd', strtotime( sanitize_text_field( $date ) ) );

				update_post_meta( $new_post_id, 'quote_date', $formatted_date ); // the actual value
				update_post_meta( $new_post_id, '_quote_date', 'field_6911709a3d3c8' ); // ACF reference key
			}
			
			// Set Quote Status to Open
			update_post_meta( $new_post_id, 'quote_status', 'Open' ); // the actual value
			update_post_meta( $new_post_id, '_quote_status', 'field_68d62c5d39798' );

			$created[] = $new_post_id;
		}

    }
	
	$last_date = end( $dates_array ); // gets the last selected date safely
	$quotes_list_link = admin_url( "edit.php?s=&post_status=all&post_type=quote&action=-1&m=0&quote_date={$last_date}&filter_action=Filter&paged=1&action2=-1" );
	
    wp_send_json_success( array( 'message' => 'Quotes duplicated: ' . count( $created ), 'posts' => $created, 'quotes_list_link' => $quotes_list_link ) );
} );


/****************************************************************
 * Duplicate Quotes Posts -> ends
****************************************************************/












/****************************************************************
 * Send Email to estimator -> starts
****************************************************************/
function send_emails_to_users_on_quote_post_publish_update($post_id) {

	
    // Only run for post post type
    if (get_post_type($post_id) !== 'quote') {
        return;
    }

    // Prevent autosave / revision issues
    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
        return;
    }

	//Run only when updated via popup (Assign Worker)
    if (get_field('is_popup_editing', $post_id) !== "1") {
        return;
    }
	// again set to 0
	update_field('is_popup_editing', "0", $post_id);

    $quote_title = get_the_title($post_id);
    $quote_status = get_field('quote_status', $post_id);
	
    // Fetch required fields
    $customer_id = get_field('customer', $post_id);
	$customer_name = get_field('full_name', 'user_'.$customer_id);
	$customer = get_userdata($customer_id);
	$customer_email = (is_object($customer) && isset($customer->user_email)) ? $customer->user_email : "";
	$company_id = get_field('company', $post_id);
	if ($company_id) {
		$thumb_url = wp_get_attachment_image_url(get_post_thumbnail_id($company_id), 'full');
	}

	
	/**
	 * Send Email
	**/
	
	// if ($quote_status === "Quote Ticket Received") {
		
		$customer_email = get_field('job_site_information_email', $post_id);
        if ( $customer_email ) {
 			$quote_link = get_signle_sign_on_link_for_post($customer->ID, $post_id);
				
			$pdf_data = generate_quote_pdf($post_id);
			if ( $pdf_data && isset($pdf_data['url'], $pdf_data['path']) ) {
				$quote_order_url  = $pdf_data['url'];  // For clickable link in email
				$quote_order_path = $pdf_data['path']; // For attachment
				$subject = "Quote Details";
				$message = "
					<p>Dear {$customer_name},</p>
					<p>Here is your quote details: {$quote_title}.</p> 
					<p>We appreciate your trust in {$company_name} and look forward to serving you again.</p>
					<p>Best regards,<br><strong>{$company_name}</strong></p>
					<img src='{$thumb_url}' alt='Company' width='140px'>
				";
				
				$from_name_callback = function($name) {
					return 'Titan Quote';
				};

				// Add FROM NAME filter
				add_filter('wp_mail_from_name', $from_name_callback);

				wp_mail(
					$customer_email,
					$subject,
					$message,
					array('Content-Type: text/html; charset=UTF-8'),
					array($quote_order_path)
				);
				
				remove_filter('wp_mail_from_name', $from_name_callback);
			}
		}

    // }
	

	update_field('quote_status', "Sent", $post_id);
	
}
add_action('acf/save_post', 'send_emails_to_users_on_quote_post_publish_update', 20);




/****************************************************************
 * Send Email to estimator -> ends
****************************************************************/