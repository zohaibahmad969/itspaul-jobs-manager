<?php

add_action('admin_menu', function() {
	add_menu_page(
		'Time Tracking',
		'Time Tracking',
		'manage_options',
		'time-tracking', // keep slug simple
		'render_time_tracking_page',
		'dashicons-clock',
		25
	);
});

add_action('current_screen', function($screen) {
	// Check if we are on the Time Tracking page
	if ($screen && $screen->id === 'toplevel_page_time-tracking') {
		$view = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : '';
		$job_date = isset($_GET['job_date']) ? sanitize_text_field($_GET['job_date']) : '';
		if (!$view) {
			$today = date('Y-m-d');
			wp_redirect(admin_url("admin.php?page=time-tracking&view=day&job_date={$today}"));
			exit;
		}
	}
});



function render_time_tracking_page() {
	if (!current_user_can('manage_options')) return;

	global $wpdb;

	echo '<div class="wrap"><h1>Time Tracking</h1>';

	// --- Filters ---
	$selected_date = isset($_GET['job_date']) ? sanitize_text_field($_GET['job_date']) : '';
	$deduct_lunch  = isset($_GET['deduct_lunch']) ? true : false;
	$view_mode     = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : 'day';

	// --- Get server-based dates (with timezone) ---
	$today_iso   = current_time('Y-m-d\TH:i:sP');
	$today_date  = date('Y-m-d', strtotime($today_iso));
	$current_day = date('w', strtotime($today_iso)); // 0 = Sunday
	$sunday_date = date('Y-m-d', strtotime("$today_date -$current_day days"));

	// --- Weekday counts ---
	$week_counts = [];
	for ($i = 0; $i < 7; $i++) {
		$date = date('Y-m-d', strtotime("$sunday_date +$i days"));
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

	
	$today = date('Y-m-d');
	$week_active_style = 'background:#2271b1;color:#fff!important;';
	$day_active_style  = 'background:#2271b1;color:#fff!important;';
	// Determine selected week
	if (isset($_GET['week_date']) && preg_match('/\d{4}-W\d{2}/', $_GET['week_date'])) {
		$selected_week = sanitize_text_field($_GET['week_date']); // e.g., "2025-W45"
	} else {
		// Default to current week in "YYYY-Www" format
		$selected_week = date('o-\WW'); // 'o' = ISO-8601 year, 'W' = week number
	}
	?>

	<form method="get" style="margin-bottom:20px;">
		<input type="hidden" name="page" value="time-tracking" />

		<!-- Deduct Lunch -->
		<div style="margin-bottom:10px; display:flex; align-items:center; flex-wrap:wrap; gap:10px;">
			<label>
				<input type="checkbox" name="deduct_lunch" value="1" <?php echo checked($deduct_lunch, true, false); ?>>
				Deduct Lunch (30 min)
			</label>
		</div>

		<!-- View Toggle -->
		<div style="margin-bottom:15px;">
			<strong>View:</strong>
			<a href="<?php echo esc_url(admin_url('admin.php?page=time-tracking&view=day&job_date='.date('Y-m-d'))); ?>" 
			   class="button" style="<?php echo ($view_mode === 'day') ? $day_active_style : ''; ?>">
			   Day View
			</a>

			<a href="<?php echo esc_url(admin_url("admin.php?page=time-tracking&view=week&week_date={$selected_week}")); ?>" 
			   class="button" style="<?php echo ($view_mode === 'week') ? $week_active_style : ''; ?>">
			   Week View
			</a>
		</div>


		<?php if ($view_mode === 'day') : ?>
			<!-- Day Filters -->
			<div id="job-date-filter" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
				<div id="week-day-buttons" style="display:flex; gap:4px; margin-right:15px;">
					<?php
					$days = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
					foreach ($days as $i => $day) {
						$count = $week_counts[$i] ?? 0;
						$label = $count > 0 ? sprintf("%s (%d)", $day, $count) : $day;
						echo '<button type="button" class="button week-day-btn" data-day="' . esc_attr($day) . '">' . esc_html($label) . '</button>';
					}
					?>
				</div>

				<!-- Day Navigation -->
				<button type="button" id="job-date-prev" class="button">◀</button>
				<input type="date" id="job_date" name="job_date" value="<?php echo esc_attr($selected_date); ?>" />
				<button type="button" id="job-date-next" class="button">▶</button>
				<input type="hidden" name="view" value="day" />
				<input type="submit" class="button button-primary" value="Filter" />
			</div>

		<?php elseif ($view_mode === 'week') : ?>
			<!-- Week Filters -->
			<div id="week-filter" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
				<!-- Week Navigation -->
				<button type="button" id="week-prev" class="button">◀</button>
				<input type="week" id="week_date" name="week_date" value="<?php echo esc_attr($selected_week); ?>" />
				<button type="button" id="week-next" class="button">▶</button>
				<input type="hidden" name="view" value="week" />
				<input type="submit" class="button button-primary" value="Filter" />
			</div>
		<?php endif; ?>
	</form>
	<?php



	// --- Build Meta Query ---
	$meta_query = [
		'relation' => 'AND',
		['key' => 'operator'],
		['key' => 'order_sequence'],
	];

	if ($view_mode === 'week') {
		// $selected_week is in "YYYY-Www" format, e.g., "2025-W45"
		// Convert it to start and end dates of the week
		$week_year  = substr($selected_week, 0, 4); // e.g., 2025
		$week_num   = substr($selected_week, 6, 2); // e.g., 45

		$monday = new DateTime();
		$monday->setISODate($week_year, $week_num); // Monday of selected week
		$sunday = clone $monday;
		$sunday->modify('+6 days');

		$sunday_ts   = $monday->getTimestamp(); // start of week
		$saturday_ts = $sunday->getTimestamp(); // end of week
		
		$start_of_week = $monday->format('Ymd'); // e.g., 20251103
		$end_of_week   = $sunday->format('Ymd'); // e.g., 20251109

		$meta_query[] = [
			'key'     => 'job_date',
			'value'   => [$start_of_week, $end_of_week],
			'compare' => 'BETWEEN',
			'type'    => 'NUMERIC',
		];
	} elseif (!empty($selected_date)) {
		$meta_query[] = [
			'key'     => 'job_date',
			'value'   => date('Ymd', strtotime($selected_date)),
			'compare' => '=',
		];
	}


	$args = [
		'post_type'      => 'job',
		'posts_per_page' => -1,
		'meta_query'     => $meta_query,
		'orderby'        => ['operator_clause' => 'ASC', 'sequence_clause' => 'ASC'],
		'order'          => 'ASC',
	];

	$jobs_query = new WP_Query($args);
	$operators = [];

	if ($jobs_query->have_posts()) {
		while ($jobs_query->have_posts()) {
			
			$jobs_query->the_post();
			$job_id = get_the_ID();
			$operator_ids   = get_field('operator', $job_id);
			$shop_time      = get_field('shop_time', $job_id);
			$finish_time    = get_field('finish_time', $job_id);
			$order_sequence = get_field('order_sequence', $job_id);
			$job_date       = get_field('job_date', $job_id);

			$operator_names = [];
			if (is_array($operator_ids)) {
				foreach ($operator_ids as $operator_id) {
					$operator = get_user_by('id', $operator_id);
					if ($operator) {
						$full_name = get_field('full_name', 'user_' . $operator_id);
						$name_to_show = !empty($full_name) ? $full_name : $operator->display_name;
						$operator_names[] = esc_html(trim($name_to_show));
					}
				}
			}

			$operator_name_str = !empty($operator_names) ? implode(', ', $operator_names) : '-';
			$operator_key = sanitize_title($operator_name_str);

			if (!isset($operators[$operator_key])) {
				$operators[$operator_key] = [
					'name' => $operator_name_str,
					'jobs' => [],
				];
			}

			$operators[$operator_key]['jobs'][] = [
				'job_id'         => $job_id,
				'title'          => get_the_title(),
				'job_date'       => $job_date,
				'shop_time'      => $shop_time,
				'finish_time'    => $finish_time,
				'order_sequence' => $order_sequence,
			];
		}
		wp_reset_postdata();
	}
	// --- Output ---
	if (!empty($operators)) {
		$lunch_deduction = $deduct_lunch ? 30 : 0;
		usort($operators, fn($a, $b) => strcasecmp($a['name'], $b['name']));

		if ($view_mode === 'week') {

			// --- Get current week range ---
			$today        = current_time('Y-m-d'); // server timezone
			$current_day  = date('w', strtotime($today)); // 0 = Sunday
			$days         = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
			$lunch_deduction = $deduct_lunch ? 30 : 0; // minutes to deduct if enabled

			// --- Filter and process operators' jobs ---
			$filtered_operators = [];

			foreach ($operators as $op) {
				$grouped_jobs = [];
				$week_total_minutes = 0;

				foreach ($op['jobs'] as $job) {
					// Convert job_date from dd/mm/yyyy to timestamp
					$parts = explode('/', $job['job_date']);
					if (count($parts) !== 3) continue;
					$job_ts = strtotime($parts[2] . '-' . $parts[1] . '-' . $parts[0]);

					// Include only jobs in current week
					if ($job_ts >= $sunday_ts && $job_ts <= $saturday_ts) {
						$date_key = $job['job_date'];
						if (!isset($grouped_jobs[$date_key])) {
							$grouped_jobs[$date_key] = [
								'jobs'  => [],
								'hours' => '0 hrs',
							];
						}
						$grouped_jobs[$date_key]['jobs'][] = $job;
					}
				}

				// Calculate daily hours
				foreach ($grouped_jobs as $date => &$data) {
					$jobs_for_day = $data['jobs'];
					if (!empty($jobs_for_day)) {
						// Sort jobs by order_sequence
						usort($jobs_for_day, fn($a, $b) => intval($a['order_sequence']) <=> intval($b['order_sequence']));
						$first = $jobs_for_day[0]['shop_time'] ?? '';
						$last  = end($jobs_for_day)['finish_time'] ?? '';

						$total_minutes_day = 0;
						if ($first && $last) {
							$start = strtotime($first);
							$end   = strtotime($last);
							if ($start && $end && $end > $start) {
								$total_minutes_day = ($end - $start) / 60 - $lunch_deduction;
								if ($total_minutes_day < 0) $total_minutes_day = 0;
								$data['hours'] = round($total_minutes_day / 60, 2) . ' hrs';
							}
						}

						$week_total_minutes += $total_minutes_day;
					}
				}
				unset($data); // break reference

				if (!empty($grouped_jobs)) {
					$op['jobs'] = $grouped_jobs;
					$op['week_hours'] = round($week_total_minutes / 60, 2) . ' hrs';
					$filtered_operators[] = $op;
				}
			}

			// --- Build Table ---
			echo '<table class="widefat fixed striped">';
			echo '<thead><tr>';
			echo '<th>Operator</th>';
			for ($i = 0; $i < 7; $i++) {
				$date_label = date('d/m/Y', strtotime("+$i days", $sunday_ts));
				echo '<th style="text-align:center;">' . esc_html($days[$i]) . ' (' . esc_html($date_label) . ')</th>';
			}
			echo '<th style="text-align:right;">Week Hours</th>';
			echo '</tr></thead><tbody>';

			foreach ($filtered_operators as $op) {
				echo '<tr>';
				echo '<td>' . esc_html($op['name']) . '</td>';

				for ($i = 0; $i < 7; $i++) {
					$date_key = date('d/m/Y', strtotime("+$i days", $sunday_ts));
					$hours = $op['jobs'][$date_key]['hours'] ?? '-';
					echo '<td style="text-align:center;">' . esc_html($hours) . '</td>';
				}

				echo '<td style="text-align:right;"><strong>' . esc_html($op['week_hours']) . '</strong></td>';
				echo '</tr>';
			}

			echo '</tbody></table>';
		} else {
			// Day View (unchanged)
			echo '<table class="widefat fixed striped">';
			echo '<thead><tr><th>Operator</th><th>Hours</th></tr></thead><tbody>';
			foreach ($operators as $op) {
				$jobs = $op['jobs'];
				usort($jobs, fn($a,$b)=>intval($a['order_sequence'])<=>intval($b['order_sequence']));
				$first = $jobs[0]['shop_time'] ?? '';
				$last  = end($jobs)['finish_time'] ?? '';
				reset($jobs);

				$total_hours = '0 hrs';
				if ($first && $last) {
					$start = strtotime($first);
					$end   = strtotime($last);
					if ($start && $end && $end > $start) {
						$diff = ($end - $start) / 60 - $lunch_deduction;
						if ($diff < 0) $diff = 0;
						$total_hours = round($diff / 60, 2) . ' hrs';
					}
				}
				echo '<tr><td>' . esc_html($op['name']) . '</td><td>' . esc_html($total_hours) . '</td></tr>';
			}
			echo '</tbody></table>';
		}
	} else {
		echo '<p>No job posts found.</p>';
	}

	// --- JS ---
	$script = <<<JS
	jQuery(document).ready(function($){
		try{
			// --- Day Navigation ---
			const dayInput = $('#job_date');
			const dayForm = dayInput.closest('form');
			const prev = $('#job-date-prev'), next = $('#job-date-next');
			const buttons = $('.week-day-btn');

			if(dayInput.length){
				const today = new Date('{$today_iso}');
				const sunday = new Date('{$sunday_date}T00:00:00');
				const selectedDay = dayInput.val() ? new Date(dayInput.val()+'T00:00:00') : null;

				function submitDay(d){ dayInput.val(d); dayForm.trigger('submit'); }
				function changeDay(days){
					let c = dayInput.val() ? new Date(dayInput.val()+'T00:00:00') : new Date(today);
					c.setDate(c.getDate() + days);
					submitDay(c.toISOString().split('T')[0]);
				}

				prev.on('click', e => { e.preventDefault(); changeDay(-1); });
				next.on('click', e => { e.preventDefault(); changeDay(1); });

				buttons.each(function(i){
					const btn = $(this), date = new Date(sunday);
					date.setDate(sunday.getDate() + i);
					const formatted = date.toISOString().split('T')[0];
					const isToday = date.toDateString() === today.toDateString();
					const isSelected = selectedDay && date.toDateString() === selectedDay.toDateString();
					btn.css({
						background: isSelected ? '#1e8cbe' : '',
						color: isSelected ? '#fff' : '',
						border: isToday && !isSelected ? '2px solid #1e8cbe' : ''
					});
					btn.on('click', e => { e.preventDefault(); submitDay(formatted); });
				});
			}

			// --- Week Navigation ---
			const weekInput = $('#week_date');
			const weekForm = weekInput.closest('form');
			const weekPrev = $('#week-prev'), weekNext = $('#week-next');

			if(weekInput.length){
				function submitWeek(w){
					weekInput.val(w);
					weekForm.trigger('submit');
				}

				function changeWeek(delta){
					let val = weekInput.val(); // format: YYYY-Www
					if(!val){
						const today = new Date();
						let week = today.getWeek(); // helper below
						val = today.getFullYear() + '-W' + String(week).padStart(2,'0');
					}

					let parts = val.split('-W');
					let year = parseInt(parts[0]);
					let week = parseInt(parts[1]);

					week += delta;
					// handle year change
					if(week < 1){
						year -= 1;
						week = new Date(year,11,31).getWeek();
					} else if(week > 52){
						week = 1;
						year += 1;
					}

					const newVal = year + '-W' + String(week).padStart(2,'0');
					submitWeek(newVal);
				}

				weekPrev.on('click', e => { e.preventDefault(); changeWeek(-1); });
				weekNext.on('click', e => { e.preventDefault(); changeWeek(1); });

				// --- Helper: get ISO week number ---
				Date.prototype.getWeek = function(){
					const dt = new Date(this.getFullYear(), this.getMonth(), this.getDate());
					const dayNum = dt.getUTCDay() || 7;
					dt.setUTCDate(dt.getUTCDate() + 4 - dayNum);
					const yearStart = new Date(Date.UTC(dt.getUTCFullYear(),0,1));
					return Math.ceil((((dt - yearStart) / 86400000) + 1)/7);
				};
			}

		} catch(err){ console.error('Job date/week script error:', err); }
	});
	JS;

	echo '<script>'.$script.'</script>';

	echo '</div>';
}
