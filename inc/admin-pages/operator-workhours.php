<?php

//   // Trigger Save button for all job posts to sync hours
// add_action('admin_init', function() {
//     // Only run for admin users to prevent front-end execution
//     if (!current_user_can('manage_options')) return;

//     global $wpdb;

//     // Get all published job posts
//     $job_ids = $wpdb->get_col("
//         SELECT ID FROM {$wpdb->posts} 
//         WHERE post_type = 'job' AND post_status = 'publish'
//     ");

//     if (!empty($job_ids)) {
//         foreach ($job_ids as $job_id) {
//             // Trigger your ACF save function manually
//             do_action('acf/save_post', $job_id);
//         }
//     }

// });

/**********************************************************************
 * Create user_workhours table -> starts
**********************************************************************/
global $wpdb;
$table_name = $wpdb->prefix . 'user_workhours';
$charset_collate = $wpdb->get_charset_collate();

// Check if the table already exists
if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") != $table_name) {

    $sql = "CREATE TABLE {$table_name} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT(20) UNSIGNED NOT NULL,
            work_date DATE NOT NULL,
            work_hours DECIMAL(5,2) NOT NULL DEFAULT 0.00,
			lunch_deducted TINYINT(1) NOT NULL DEFAULT 0,
			meal_allowance TINYINT(1) NOT NULL DEFAULT 0,
			overtime_hours DECIMAL(5,2) NOT NULL DEFAULT 0.00,
			shift_premium_hours DECIMAL(5,2) NOT NULL DEFAULT 0.00,
			double_time_hours DECIMAL(5,2) NOT NULL DEFAULT 0.00,
			regular_work_hours_adjustment DECIMAL(5,2) NOT NULL DEFAULT 0.00,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY work_date (work_date)
       ) {$charset_collate};";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

/**********************************************************************
 * Add Work Hours to Admin Menu
**********************************************************************/
add_action('admin_menu', function() {
    add_menu_page(
        'Work Hours',
        'Work Hours',
        'manage_options',
        'work-hours',
        'render_work_hours_page',
        'dashicons-clock',
        25
    );
});



/**********************************************************************
 * Create user_workhours table -> ends
**********************************************************************/







/**********************************************************************
 * Render Work Hours Admin Page -> starts
**********************************************************************/
function render_work_hours_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'user_workhours';
	
	// --- Handle Delete Hours ---
    if (isset($_POST['delete_hours_id'])) {
		$id = intval($_POST['delete_hours_id']);
		$wpdb->delete($table_name, ['id' => $id], ['%d']);
		echo '<div class="notice notice-success is-dismissible"><p>Work hours record deleted successfully.</p></div>';
	}

    // --- Handle Deduct Lunch ---
    if (isset($_POST['deduct_lunch_id'])) {
        $id = intval($_POST['deduct_lunch_id']);
        $operator_id = intval($_POST['operator_id']);

        $row_data = $wpdb->get_row($wpdb->prepare(
            "SELECT work_hours, lunch_deducted FROM {$table_name} WHERE id = %d",
            $id
        ));

        if ($row_data) {
            $lunch_deducted = intval($row_data->lunch_deducted);

            if ($lunch_deducted) {
                echo '<div class="notice notice-warning is-dismissible"><p>Lunch already deducted for this operator.</p></div>';
            } else {
                $wpdb->update(
                    $table_name,
                    ['lunch_deducted' => 1],
                    ['id' => $id],
                    ['%d'],
                    ['%d']
                );

                $full_name = get_field('full_name', 'user_' . $operator_id);
                echo '<div class="notice notice-success is-dismissible"><p>Deducted 30 minutes for operator: ' . esc_html($full_name) . '</p></div>';
            }
        }
    }
	if (isset($_POST['remove_lunch_id'])) {
		$id = intval($_POST['remove_lunch_id']);
		$operator_id = intval($_POST['operator_id']);

		$row_data = $wpdb->get_row($wpdb->prepare(
			"SELECT work_hours, lunch_deducted FROM {$table_name} WHERE id = %d",
			$id
		));

		if ($row_data && $row_data->lunch_deducted) {
			$wpdb->update(
				$table_name,
				[
					'lunch_deducted' => 0
				],
				['id' => $id],
				['%d'],
				['%d']
			);

			$full_name = get_field('full_name', 'user_' . $operator_id);
			echo '<div class="notice notice-success is-dismissible"><p>Removed lunch deduction for operator: ' . esc_html($full_name) . '</p></div>';
		}
	}
	
	// --- Handle Meal Allowance ---
    if (isset($_POST['add_meal_allowance'])) {
        $id = intval($_POST['add_meal_allowance']);
        $operator_id = intval($_POST['operator_id']);

        $row_data = $wpdb->get_row($wpdb->prepare(
            "SELECT meal_allowance FROM {$table_name} WHERE id = %d",
            $id
        ));

        if ($row_data) {
            $meal_allowance = intval($row_data->meal_allowance);

            if ($meal_allowance) {
                echo '<div class="notice notice-warning is-dismissible"><p>Meal Allowance is already given to this operator.</p></div>';
            } else {
                $wpdb->update(
                    $table_name,
                    ['meal_allowance' => 1],
                    ['id' => $id],
                    ['%d'],
                    ['%d']
                );

                $full_name = get_field('full_name', 'user_' . $operator_id);
                echo '<div class="notice notice-success is-dismissible"><p>Meal Allowance added to operator: ' . esc_html($full_name) . '</p></div>';
            }
        }
    }
	if (isset($_POST['remove_meal_allowance'])) {
		$id = intval($_POST['remove_meal_allowance']);
		$operator_id = intval($_POST['operator_id']);

		$row_data = $wpdb->get_row($wpdb->prepare(
			"SELECT meal_allowance FROM {$table_name} WHERE id = %d",
			$id
		));

		if ($row_data && $row_data->meal_allowance) {
			$wpdb->update(
				$table_name,
				[
					'meal_allowance' => 0
				],
				['id' => $id],
				['%d'],
				['%d']
			);

			$full_name = get_field('full_name', 'user_' . $operator_id);
			echo '<div class="notice notice-success is-dismissible"><p>Removed meal allowance for operator: ' . esc_html($full_name) . '</p></div>';
		}
	}


    // --- Handle Add Overtime ---
    if (isset($_POST['add_overtime_id'])) {
        $id = intval($_POST['add_overtime_id']);
        $operator_id = intval($_POST['operator_id']);
        $overtime_hours = floatval($_POST['overtime_hours']);

        $wpdb->query($wpdb->prepare(
           "UPDATE {$table_name} 
            SET overtime_hours = overtime_hours + %f
            WHERE id = %d",
            $overtime_hours, $id
        ));

       $full_name = get_field('full_name', 'user_' . $operator_id);
       echo '<div class="notice notice-success is-dismissible"><p>Added ' . esc_html($overtime_hours) . ' hours overtime for operator: ' . esc_html($full_name) . '</p></div>';
    }
	
	// --- Handle Add Shift Premium Hours ---
    if (isset($_POST['add_shift_premium_hours_id'])) {
        $id = intval($_POST['add_shift_premium_hours_id']);
        $operator_id = intval($_POST['operator_id']);
        $shift_premium_hours = floatval($_POST['shift_premium_hours']);

        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_name} 
             SET shift_premium_hours = shift_premium_hours + %f
             WHERE id = %d",
             $shift_premium_hours, $id
        ));

        $full_name = get_field('full_name', 'user_' . $operator_id);
        echo '<div class="notice notice-success is-dismissible"><p>Added ' . esc_html($shift_premium_hours) . ' shift premium hours for operator: ' . esc_html($full_name) . '</p></div>';
    }
	
	// --- Handle Add Double Time Hours ---
    if (isset($_POST['add_double_time_hours_id'])) {
        $id = intval($_POST['add_double_time_hours_id']);
        $operator_id = intval($_POST['operator_id']);
        $double_time_hours = floatval($_POST['double_time_hours']);

        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_name} 
             SET double_time_hours = double_time_hours + %f
             WHERE id = %d",
             $double_time_hours, $id
        ));

        $full_name = get_field('full_name', 'user_' . $operator_id);
        echo '<div class="notice notice-success is-dismissible"><p>Added ' . esc_html($double_time_hours) . ' double time hours for operator: ' . esc_html($full_name) . '</p></div>';
    }
	
	// --- Handle Add Regular Work Hours ---
    if (isset($_POST['add_regular_work_hours_adjustment_id'])) {
        $id = intval($_POST['add_regular_work_hours_adjustment_id']);
        $operator_id = intval($_POST['operator_id']);
        $regular_work_hours_adjustment = floatval($_POST['regular_work_hours_adjustment']);

        $wpdb->query($wpdb->prepare(
            "UPDATE {$table_name} 
             SET regular_work_hours_adjustment = regular_work_hours_adjustment + %f
             WHERE id = %d",
             $regular_work_hours_adjustment, $id
        ));

        $full_name = get_field('full_name', 'user_' . $operator_id);
        echo '<div class="notice notice-success is-dismissible"><p>Added ' . esc_html($regular_work_hours_adjustment) . ' regular work hours for operator: ' . esc_html($full_name) . '</p></div>';
    }
	
	
	

    // --- View Mode & Date/Week Defaults ---
    $view_mode = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : 'day';
    $today = current_time('Y-m-d');

    if ($view_mode === 'day') {
        $selected_date = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : $today;
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table_name} WHERE work_date = %s ORDER BY work_date DESC",
                $selected_date
            )
        );
    } elseif ($view_mode === 'week') {
        $selected_week = isset($_GET['week_date']) && preg_match('/\d{4}-W\d{2}/', $_GET['week_date'])
            ? sanitize_text_field($_GET['week_date'])
            : date('o-\WW', strtotime($today));

        list($year, $week_number) = explode('-W', $selected_week);
        $dto = new DateTime();
        $dto->setISODate(intval($year), intval($week_number));
        $week_start = date('Y-m-d', strtotime('last Sunday', strtotime($dto->format('Y-m-d'))));
        $dto->modify('+6 days');
        $week_end = $dto->format('Y-m-d');

        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table_name} WHERE work_date BETWEEN %s AND %s ORDER BY work_date ASC",
                $week_start,
                $week_end
            )
        );
    }

	$current_date = date('Y-m-d');
	?>
    <div class="wrap">
		<h1 style="display: inline-block;">Work Hours</h1>
		<a href="edit.php?s=&post_status=all&post_type=job&action=-1&m=0&job_date=<?php echo $current_date; ?>&filter_action=Filter&paged=1&action2=-1" class="page-title-action orange-button">Schedule</a>
	</div>
	
	<?php
    // --- Day View Week Counts ---
    $current_day_num = date('w', strtotime($today));
    $sunday_date = date('Y-m-d', strtotime("$today -$current_day_num days"));
	
	$week_start_date = ($view_mode === 'week') ? $week_start : date('Y-m-d', strtotime("$today -".date('w', strtotime($today))." days"));
    $days = [];
	for ($i = 0; $i < 7; $i++) {
		$date = date('Y-m-d', strtotime("$week_start_date +$i days"));
		$days[] = ['label' => date('D', strtotime($date)), 'date' => $date];
	}
    $week_counts = [];

    for ($i = 0; $i < 7; $i++) {
        $date = date('Y-m-d', strtotime("$week_start_date +$i days"));
        $formatted_date = date('Ymd', strtotime($date));
        $count = (int) $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(p.ID)
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type = 'job'
              AND p.post_status = 'publish'
              AND pm.meta_key = 'job_date'
              AND pm.meta_value = %s
        ", $formatted_date));
        $week_counts[$i] = $count;
    }

    $day_active_style = 'background:#2271b1;color:#fff!important;';
    $week_active_style = 'background:#2271b1;color:#fff!important;';

    // --- Filters Form ---
    ?>
    <form method="get" style="margin-bottom:20px;">
        <input type="hidden" name="page" value="work-hours" />
        <div style="margin-bottom:15px;">
            <a href="<?php echo esc_url(admin_url('admin.php?page=work-hours&view=day&date=' . $today)); ?>" 
               class="button" style="<?php echo ($view_mode === 'day') ? $day_active_style : ''; ?>">Day View</a>

            <a href="<?php echo esc_url(admin_url('admin.php?page=work-hours&view=week&week_date=' . ($selected_week ?? date('o-\WW', strtotime($today))))); ?>" 
               class="button" style="<?php echo ($view_mode === 'week') ? $week_active_style : ''; ?>">Week View</a>
        </div>

        <?php if ($view_mode === 'day') : ?>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <div style="display:flex; gap:4px; margin-right:15px; flex-wrap:wrap;">
                    <?php
                    foreach ($days as $i => $day) {
                        $count = $week_counts[$i] ?? 0;
//                         $label = $count > 0 ? sprintf("%s (%d)", $day['label'], $count) : $day['label'];
						$label = $day['label'];
                        $date_val = date('Y-m-d', strtotime("$sunday_date +$i days"));
                        $style = ($date_val === $selected_date) ? 'background:#1e8cbe;color:#fff;' : '';
                        echo '<button type="button" class="button week-day-btn" data-date="' . esc_attr($date_val) . '" style="'.$style.'">' . esc_html($label) . '</button>';
                    }
                    ?>
                </div>
                <button type="button" id="job-date-prev" class="button">◀</button>
                <input type="date" id="job_date" name="date" value="<?php echo esc_attr($selected_date); ?>" />
                <button type="button" id="job-date-next" class="button">▶</button>
                <input type="hidden" name="view" value="day" />
                <input type="submit" class="button button-primary" value="Filter" />
            </div>
        <?php elseif ($view_mode === 'week') : ?>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <button type="button" id="week-prev" class="button">◀</button>
                <input type="week" id="week_date" name="week_date" value="<?php echo esc_attr($selected_week); ?>" />
                <button type="button" id="week-next" class="button">▶</button>
                <input type="hidden" name="view" value="week" />
                <input type="submit" class="button button-primary" value="Filter" />
            </div>
        <?php endif; ?>
    </form>
    <?php

	if(! empty($results)){
		// --- Table ---
		echo '<div class="za-table-wrapper" style="max-height: 75vh;overflow-x:auto; -webkit-overflow-scrolling:touch;">';
		echo '<table class="widefat fixed striped za-responsive-table" style="min-width:900px;">';
		echo '<thead><tr><th style="width: 150px;">Operator/Helper</th>';

		if ($view_mode === 'day') {
			echo '
				<th style="width: 100px;">Regular</th>
				<th style="width: 100px;">Overtime</th>
				<th style="width: 100px;">Shift Premium</th>
				<th style="width: 100px;">Double Time</th>
				<th style="width: 100px;">Total Hours</th>
				<th style="width: 250px;">Actions</th>';
		} else {
			foreach ($days as $day) {
				echo '<th>' . esc_html($day['label']) . ' (<small>' . esc_html($day['date']) . '</small>)</th>';
			}
			echo '<th>Total Hours</th>';
		}

		echo '</tr></thead><tbody>';

		if ($view_mode === 'day') {
			$count = 1;
			// Sort $results alphabetically by operator name
			usort($results, function($a, $b) {
				// Get full names or fallback to user display name or ID
				$a_user = get_user_by('id', $a->user_id);
				$a_full_name = get_field('full_name', 'user_' . $a->user_id);
				$a_name = !empty($a_full_name) ? $a_full_name : ($a_user ? $a_user->display_name : $a->user_id);

				$b_user = get_user_by('id', $b->user_id);
				$b_full_name = get_field('full_name', 'user_' . $b->user_id);
				$b_name = !empty($b_full_name) ? $b_full_name : ($b_user ? $b_user->display_name : $b->user_id);

				return strcasecmp($a_name, $b_name); // case-insensitive alphabetical sort
			});
			
			foreach ($results as $row) {
				$user = get_user_by('id', $row->user_id);
				$full_name = get_field('full_name', 'user_' . $row->user_id);
				$operator_name = !empty($full_name) ? $full_name : ($user ? $user->display_name : $row->user_id);

				echo '<tr>';
				echo '<td style="width: 150px;">' . esc_html($operator_name) . '</td>';
				echo '<td style="width: 100px;">' . esc_html(number_format($row->work_hours + $row->regular_work_hours_adjustment, 2) ?? 0) . ' hrs</td>';
				echo '<td style="width: 100px;">' . esc_html($row->overtime_hours ?? 0) . ' hrs</td>';
				echo '<td style="width: 100px;">' . esc_html($row->shift_premium_hours) . ' hrs</td>';
				echo '<td style="width: 100px;">' . esc_html($row->double_time_hours) . ' hrs</td>';
				$total_hours = $row->work_hours 
				+ ($row->regular_work_hours_adjustment ?? 0) 
				 + ($row->overtime_hours ?? 0) 
				 + ($row->shift_premium_hours ?? 0) 
				 + ($row->double_time_hours ?? 0);
				if($row->lunch_deducted){
					$total_hours -= 0.5; //deduct 30 minutes for lunch
				}

				echo '<td style="width: 100px;">' . esc_html(number_format($total_hours, 2)) . ' hrs</td>';
				echo '<td style="min-width: 250px;">
						<form method="post" style="display:inline-flex;margin:3px 0;" onsubmit="return confirm(\'Are you sure you want to delete this entry?\');">
							<input type="hidden" name="delete_hours_id" value="' . $row->id . '">
							<button type="submit" class="button" style="background: #d63638;color: white;border: 1px solid #d63638;">Delete</button>
						</form>
					  <form method="post" style="display:inline-flex;margin:3px 0;">
						<input type="hidden" name="' . ($row->lunch_deducted ? 'remove_lunch_id' : 'deduct_lunch_id') . '" value="' . esc_attr($row->id) . '">
						<input type="hidden" name="operator_id" value="' . esc_attr($row->user_id) . '">
						<button type="submit" class="button ' . ($row->lunch_deducted ? 'button-secondary' : 'button-primary') . '">'
							. ($row->lunch_deducted ? 'Remove Lunch' : 'Deduct Lunch') .
						'</button>
					</form>
					<form method="post" style="display:inline-flex;margin:3px 0;">
						<input type="hidden" name="' . ($row->meal_allowance ? 'remove_meal_allowance' : 'add_meal_allowance') . '" value="' . esc_attr($row->id) . '">
						<input type="hidden" name="operator_id" value="' . esc_attr($row->user_id) . '">
						<button type="submit" class="button ' . ($row->meal_allowance ? 'button-secondary' : 'button-primary') . '">'
							. ($row->meal_allowance ? 'Remove Meal' : 'Add Meal') .
						'</button>
					</form>
					<button type="button" class="button button-secondary show-add-hours-forms" style="display:inline-flex;margin:3px 0;">Set Hours</button>
					<div style="display: none;" class="add-hours-forms">
						<form method="post" style="display:flex;margin:3px 0;">
							<input type="hidden" name="add_overtime_id" value="' . $row->id . '">
							<input type="hidden" name="operator_id" value="' . $row->user_id . '">
							<input type="number" name="overtime_hours" step="0.25" placeholder="Hours" style="width:90px;">
							<button type="submit" class="button">Set Overtime</button>
						</form>
						<form method="post" style="display:flex;margin:3px 0;">
							<input type="hidden" name="add_shift_premium_hours_id" value="' . $row->id . '">
							<input type="hidden" name="operator_id" value="' . $row->user_id . '">
							<input type="number" name="shift_premium_hours" step="0.25" placeholder="Hours" style="width:90px;">
							<button type="submit" class="button">Set Shift Premium Hrs</button>
						</form>
						<form method="post" style="display:flex;margin:3px 0;">
							<input type="hidden" name="add_double_time_hours_id" value="' . $row->id . '">
							<input type="hidden" name="operator_id" value="' . $row->user_id . '">
							<input type="number" name="double_time_hours" step="0.25" placeholder="Hours" style="width:90px;">
							<button type="submit" class="button">Set Double Time Hrs</button>
						</form>
						<form method="post" style="display:flex;margin:3px 0;">
							<input type="hidden" name="add_regular_work_hours_adjustment_id" value="' . $row->id . '">
							<input type="hidden" name="operator_id" value="' . $row->user_id . '">
							<input type="number" name="regular_work_hours_adjustment" step="0.25" placeholder="Hours" style="width:90px;">
							<button type="submit" class="button">Set Regular Work Hrs</button>
						</form>
					</div>
				</td>';
				echo '</tr>';
			}
		} else { 
			// Week view: group by user
			// Group results by user
			$users = [];
			foreach ($results as $row) {
				$users[$row->user_id][$row->work_date] = $row;
			}

			// Build sorting array with full data
			$users_with_names = [];
			foreach ($users as $user_id => $days_data) {

				$user = get_user_by('id', $user_id);
				$full_name = get_field('full_name', 'user_' . $user_id);

				$operator_name = !empty($full_name)
					? $full_name
					: ($user ? $user->display_name : $user_id);

				// Store BOTH the name AND all user day data
				$users_with_names[$user_id] = [
					'name' => $operator_name,
					'days' => $days_data
				];
			}

			// Sort alphabetically by name
			uasort($users_with_names, function($a, $b) {
				return strcmp($a['name'], $b['name']);
			});
			

			// Loop through sorted users
			foreach ($users_with_names as $user_id => $user_info) {
				$operator_name = $user_info['name'];
    			$days_data     = $user_info['days'];

				echo '<tr>';
				echo '<td>'.esc_html($operator_name).'</td>';

				$weekly_total_regular_hours = 0;
				$weekly_total_overtime_hours = 0;
				$weekly_total_shift_premium_hours = 0;
				$weekly_total_double_time_hours = 0;
				$weekly_total_hours = 0;

				for ($i = 0; $i < 7; $i++) {

					$date = date('Y-m-d', strtotime("$week_start_date +$i days"));
					// safe row reference
					$row = $days_data[$date] ?? null;

					// Safe fields
					$regular_hours  = $row ? ($row->work_hours + ($row->regular_work_hours_adjustment ?? 0)) : 0;
					$overtime_hours = $row->overtime_hours ?? 0;
					$shift_premium_hours = $row->shift_premium_hours ?? 0;
					$double_time_hours = $row->double_time_hours ?? 0;
					$lunch_deducted = $row && !empty($row->lunch_deducted) ? "Yes" : "No";
					$meal_allowance = $row && !empty($row->meal_allowance) ? "Yes" : "No";
					

					
					$total_day_hours = $row
						? (
							$row->work_hours
							+ ($row->regular_work_hours_adjustment ?? 0)
							+ ($row->overtime_hours ?? 0)
							+ ($row->shift_premium_hours ?? 0)
							+ ($row->double_time_hours ?? 0)
						  )
						: 0;

					// lunch deduction
					if ($row && !empty($row->lunch_deducted)) {
						$total_day_hours -= 0.5;
					}

					$weekly_total_regular_hours += $regular_hours;
					$weekly_total_overtime_hours += $overtime_hours;
					$weekly_total_shift_premium_hours += $shift_premium_hours;
					$weekly_total_double_time_hours += $double_time_hours;
					$weekly_meal_allowance += $row->meal_allowance ?? 0;
					$weekly_total_hours += $total_day_hours;

					echo '<td>
						<span style="color: #5f5f5f;">Regular: '.esc_html(number_format($regular_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Overtime: '.esc_html(number_format($overtime_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Shift Premium: '.esc_html(number_format($shift_premium_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Double Time: '.esc_html(number_format($double_time_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Lunch Deducted: '.esc_html($lunch_deducted).'</span><br>
						<span style="color: #5f5f5f;">Meal Allowance: '.esc_html($meal_allowance).'</span><br>
						Total: '.esc_html(number_format($total_day_hours, 2)).' hrs
					</td>';
				}
					echo '<td>
						<span style="color: #5f5f5f;">Regular: '.esc_html(number_format($weekly_total_regular_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Overtime: '.esc_html(number_format($weekly_total_overtime_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Shift Premium: '.esc_html(number_format($weekly_total_shift_premium_hours, 2)).'</span><br>
						<span style="color: #5f5f5f;">Double Time: '.esc_html(number_format($weekly_total_double_time_hours, 2)).'</span><br>
						<br>
						<span style="color: #5f5f5f;">Meal Allowance: '.esc_html($weekly_meal_allowance).'</span><br>
						Total: '.esc_html(number_format($weekly_total_hours, 2)).' hrs
					</td>';
				echo '</tr>';
			}

		}

		echo '</tbody></table></div>';
	}else{
		echo '<p>No Work Hours found.</p>';
	}
    echo '</div>';

    // --- JS for navigation ---
    ?>
    <script>
	jQuery(document).ready(function($){
		// --- Server today ---
		const serverToday = new Date("<?php echo date('Y-m-d'); ?>T00:00:00"); // use server date

		// --- Day View ---
		const dayInput = $('#job_date');
		if(dayInput.length){
			const dayForm = dayInput.closest('form');
			const prev = $('#job-date-prev');
			const next = $('#job-date-next');
			const buttons = $('.week-day-btn');

			// Calculate current week Sunday based on serverToday
			const currentDayNum = serverToday.getDay(); // 0 = Sunday
			const sunday = new Date(serverToday);
			sunday.setDate(serverToday.getDate() - currentDayNum);

			function submitDay(d){
				dayInput.val(d.toISOString().split('T')[0]);
				dayForm.submit();
			}

			function changeDay(delta){
				let d = dayInput.val() ? new Date(dayInput.val()+'T00:00:00') : new Date(serverToday);
				d.setDate(d.getDate() + delta);
				submitDay(d);
			}

			prev.on('click', e => { e.preventDefault(); changeDay(-1); });
			next.on('click', e => { e.preventDefault(); changeDay(1); });

			buttons.each(function(i){
				const btn = $(this);
				const date = new Date(sunday);
				date.setDate(sunday.getDate() + i);

				const formatted = date.toISOString().split('T')[0];
				const selectedDay = dayInput.val() ? new Date(dayInput.val()+'T00:00:00') : null;

				const isToday = date.toDateString() === serverToday.toDateString();
				const isSelected = selectedDay && date.toDateString() === selectedDay.toDateString();

				btn.css({
					background: isSelected ? '#1e8cbe' : '',
					color: isSelected ? '#fff' : '',
					border: isToday && !isSelected ? '2px solid #1e8cbe' : ''
				});

				btn.on('click', e => { e.preventDefault(); submitDay(date); });
			});
		}

		// --- Week View ---
		const weekInput = $('#week_date');
		if(weekInput.length){
			const weekForm = weekInput.closest('form');

			// --- Helpers ---
			function getISOWeek(date){
				const dt = new Date(date.getTime());
				dt.setHours(0,0,0,0);
				dt.setDate(dt.getDate() + 4 - (dt.getDay()||7));
				const yearStart = new Date(dt.getFullYear(),0,1);
				return Math.ceil((((dt - yearStart)/86400000)+1)/7);
			}

			function getWeeksInYear(year){
				const dec28 = new Date(year,11,28);
				return getISOWeek(dec28);
			}

			function submitWeek(val){
				weekInput.val(val);
				weekForm.submit();
			}

			function changeWeek(delta){
				let val = weekInput.val();
				let year, week;

				if(val){
					const parts = val.split('-W');
					year = parseInt(parts[0]);
					week = parseInt(parts[1]) + delta;
				} else {
					year = serverToday.getFullYear();
					week = getISOWeek(serverToday) + delta;
				}

				let maxWeek = getWeeksInYear(year);

				if(week < 1){
					year--;
					week = getWeeksInYear(year);
				}
				if(week > maxWeek){
					week = 1;
					year++;
				}

				submitWeek(year + '-W' + String(week).padStart(2,'0'));
			}

			$('#week-prev').click(()=>changeWeek(-1));
			$('#week-next').click(()=>changeWeek(1));
		}
	});
	</script>

    <?php
}

/**********************************************************************
 * Render Work Hours Admin Page -> ends
**********************************************************************/











/***************************************************************************************
 * Clean user_workhors table if workdata doesn't exist in job posts -> starts
***************************************************************************************/

function clean_user_workhours_table() {
    if (isset($_GET['page']) && $_GET['page'] === 'work-hours') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'user_workhours';

        // Get all valid job dates from 'job' posts
        $job_dates = $wpdb->get_col("
            SELECT DISTINCT pm.meta_value 
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type = 'job' 
            AND p.post_status = 'publish'
            AND pm.meta_key = 'job_date'
        ");

        if (!empty($job_dates)) {
            // Prepare placeholders for SQL IN
            $placeholders = implode(',', array_fill(0, count($job_dates), '%s'));

            $sql = $wpdb->prepare(
                "DELETE FROM {$table_name} WHERE work_date NOT IN ($placeholders)",
                ...$job_dates
            );

            $deleted = $wpdb->query($sql);

            // echo '<div class="notice notice-success is-dismissible"><p>Deleted ' . intval($deleted) . ' obsolete work hour records.</p></div>';
        } else {
            // echo '<div class="notice notice-info is-dismissible"><p>No job dates found. No records deleted.</p></div>';
        }
    }
}

// Usage example (e.g., in admin page or a temporary hook)
add_action('admin_init', 'clean_user_workhours_table');

/***************************************************************************************
 * Clean user_workhors table if workdata doesn't exist in job posts -> ends
***************************************************************************************/
















/**********************************************************************
 * Calculate Work Hours and Save to user_workhours Table -> starts
**********************************************************************/


function calculate_operator_work_hours($post_id) {
    if (get_post_type($post_id) !== 'job') return;
    if (get_post_status($post_id) !== 'publish') return;

    $job_date_raw = get_field('job_date', $post_id); // d/m/Y
    $operators = get_field('operator', $post_id); // array

    if (empty($job_date_raw) || empty($operators)) return;

    $parts = explode('/', $job_date_raw);
    if (count($parts) !== 3) return;
    $job_date_db = $parts[2] . $parts[1] . $parts[0]; // Ymd format

    global $wpdb;
    $table_name = $wpdb->prefix . 'user_workhours';

	$operator_hours_added = 0;
	$hours = 0;
	if (!empty($operators) && is_array($operators)) {
		foreach ($operators as $user_id) {
			// Get posts for this operator and date
			$posts = $wpdb->get_results($wpdb->prepare("
				SELECT p.ID
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm_date 
					ON p.ID = pm_date.post_id AND pm_date.meta_key = 'job_date' AND pm_date.meta_value = %s
				INNER JOIN {$wpdb->postmeta} pm_operator 
					ON p.ID = pm_operator.post_id AND pm_operator.meta_key = 'operator' AND pm_operator.meta_value LIKE %s
				WHERE p.post_type = 'job' AND p.post_status = 'publish'
			", $job_date_db, '%"' . $user_id . '"%'));

			if (empty($posts)) continue;

			// Collect shop_time, finish_time, order_sequence
			$post_data = [];
			foreach ($posts as $p) {
				$shop_time = get_field('shop_time', $p->ID);
				$finish_time = get_field('finish_time', $p->ID);
				$order_seq = get_field('order_sequence', $p->ID);

				$post_data[] = [
					'shop_time' => $shop_time,
					'finish_time' => $finish_time,
					'order_seq' => (int)$order_seq
				];
			}

			if (empty($post_data)) continue;

			// Sort by order_sequence
			usort($post_data, fn($a, $b) => $a['order_seq'] <=> $b['order_seq']);

			$first_shop_time = $post_data[0]['shop_time'];
			$last_finish_time = $post_data[count($post_data)-1]['finish_time'];
			
			// If First Shop Time or Last Finish Time is empty, stop the iteration for this user
			if (empty($first_shop_time) && empty($last_finish_time)) {
				continue;
			}

			$start = strtotime($first_shop_time);
			$end = strtotime($last_finish_time);
			if ($end < $start) $end += 24*3600;

			$hours = round(($end - $start)/3600, 2);

			// Operator
			$existing = $wpdb->get_row($wpdb->prepare(
				"SELECT * FROM {$table_name} WHERE user_id = %d AND work_date = %s",
				$user_id, $job_date_db
			));

			if ($existing) {
				$wpdb->update(
					$table_name,
					[
						'work_hours' => $hours,
					],
					['id' => $existing->id],
					['%f'],
					['%d']
				);
			} else {
				$wpdb->insert(
					$table_name,
					[
						'user_id' => $user_id,
						'work_date' => $job_date_db,
						'work_hours' => $hours,
					],
					['%d', '%s', '%f']
				);
			}
			$operator_hours_added = 1;
		}
	}
	
	
	$helpers = get_field('helper', $post_id); // array
	$hours = 0;
	$helper_hours_added = 0;
	if (!empty($helpers) && is_array($helpers)) {
		foreach ($helpers as $user_id) {
			// Get posts for this helper and date
			$posts = $wpdb->get_results($wpdb->prepare("
				SELECT p.ID
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm_date 
					ON p.ID = pm_date.post_id AND pm_date.meta_key = 'job_date' AND pm_date.meta_value = %s
				INNER JOIN {$wpdb->postmeta} pm_helper 
					ON p.ID = pm_helper.post_id AND pm_helper.meta_key = 'helper' AND pm_helper.meta_value LIKE %s
				WHERE p.post_type = 'job' AND p.post_status = 'publish'
			", $job_date_db, '%"' . $user_id . '"%'));

			if (empty($posts)) continue;

			// Collect shop_time, finish_time, order_sequence
			$post_data = [];
			foreach ($posts as $p) {
				$shop_time = get_field('shop_time', $p->ID);
				$finish_time = get_field('finish_time', $p->ID);
				$order_seq = get_field('order_sequence', $p->ID);

				$post_data[] = [
					'shop_time' => $shop_time,
					'finish_time' => $finish_time,
					'order_seq' => (int)$order_seq
				];
			}

			if (empty($post_data)) continue;

			// Sort by order_sequence
			usort($post_data, fn($a, $b) => $a['order_seq'] <=> $b['order_seq']);

			$first_shop_time = $post_data[0]['shop_time'];
			$last_finish_time = $post_data[count($post_data)-1]['finish_time'];
			
			// If First Shop Time and Last Finish Time is empty, stop the iteration for this user
			if (empty($first_shop_time) && empty($last_finish_time)) {
				continue;
			}

			$start = strtotime($first_shop_time);
			$end = strtotime($last_finish_time);
			if ($end < $start) $end += 24*3600;

			$hours = round(($end - $start)/3600, 2);

			// helper
			$existing = $wpdb->get_row($wpdb->prepare(
				"SELECT * FROM {$table_name} WHERE user_id = %d AND work_date = %s",
				$user_id, $job_date_db
			));

			if ($existing) {
				$wpdb->update(
					$table_name,
					[
						'work_hours' => $hours,
					],
					['id' => $existing->id],
					['%f'],
					['%d']
				);
			} else {
				$wpdb->insert(
					$table_name,
					[
						'user_id' => $user_id,
						'work_date' => $job_date_db,
						'work_hours' => $hours,
					],
					['%d', '%s', '%f']
				);
			}
			$helper_hours_added = 1;
		}
	}
}
add_action('acf/save_post', 'calculate_operator_work_hours', 20);


