<?php
/****************************************************************
 * Off Work Management Page -> starts
****************************************************************/

add_action('admin_menu', function () {
    add_menu_page(
        'Off Work',
        'Off Work',
        'manage_options',
        'off-work',
        'render_off_work_page',
        'dashicons-calendar-alt',
        30
    );
});

function render_off_work_page() {
    // Handle form submission
    if (isset($_POST['off_work_submit'])) {
		$user_id = intval($_POST['user_id']);
		$start   = sanitize_text_field($_POST['start_date']);
		$end     = sanitize_text_field($_POST['end_date']);

		$entries = get_user_meta($user_id, 'offWork_entries', true);

		if (!is_array($entries)) {
			$entries = [];
		}

		// Add new entry
		$entries[] = [
			'start' => $start,
			'end'   => $end
		];

		update_user_meta($user_id, 'offWork_entries', $entries);

		echo '<div class="notice notice-success"><p>✅ Off-work entry added successfully.</p></div>';
	}


    // Handle reset (clear dates)
    if (isset($_GET['delete_entry']) && isset($_GET['user'])) {

		$uid    = intval($_GET['user']);
		$index  = intval($_GET['delete_entry']);
		$entries = get_user_meta($uid, 'offWork_entries', true);

		if (is_array($entries) && array_key_exists($index, $entries)) {

			// Remove and reindex
			unset($entries[$index]);
			$entries = array_values($entries);

			update_user_meta($uid, 'offWork_entries', $entries);

			// Show success message
			echo '<div class="notice notice-success"><p>🗑️ Entry deleted successfully.</p></div>';

			// ---- Remove query parameters (redirect clean URL) ----
			?>
			<script>
				const cleanUrl = "<?php echo esc_url( remove_query_arg(['delete_entry', 'user']) ); ?>";
				window.history.replaceState({}, document.title, cleanUrl);
			</script>
			<?php
		}
	}



    // Get all users
    $users = get_users(['role__in' => ['owner', 'operator', 'sales_agent', 'admin', 'helper', 'viewer']]);
    $today = current_time('Y-m-d'); 
    ?>
    <div class="wrap">
        <h1 style="display: inline-block;margin-right:5px;">Off Work Management</h1> <a href="" class="page-title-action">Refresh Status</a>

        <h2>Add / Update Employee Off Work</h2>
        <form method="post" id="offWorkForm">
            <table class="form-table">
                <tr>
                    <th><label for="user_id">Select Employee</label></th>
                    <td>
                        <select name="user_id" required>
                            <option value="">-- Select Employee --</option>
                            <?php foreach ($users as $user):
                                $full_name = function_exists('get_field') ? get_field('full_name', 'user_' . $user->ID) : '';
                                $name = !empty($full_name) ? $full_name : $user->display_name;
                            ?>
                                <option value="<?php echo esc_attr($user->ID); ?>"><?php echo esc_html($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="start_date">Start Date</label></th>
                    <td><input type="date" name="start_date" id="start_date" required></td>
                </tr>
                <tr>
                    <th><label for="end_date">End Date</label></th>
                    <td><input type="date" name="end_date" id="end_date" required></td>
                </tr>
            </table>
            <p><button type="submit" name="off_work_submit" class="button button-primary">Save</button></p>
        </form>
		<script>
		document.getElementById('offWorkForm').addEventListener('submit', function(e) {
			const start = document.getElementById('start_date').value;
			const end   = document.getElementById('end_date').value;

			if (end < start) {
				alert("End date cannot be earlier than Start date!");
				e.preventDefault();
				return false;
			}

		});
		</script>
        <hr>

        <h2>Employee Work Status</h2>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $found = false;
                foreach ($users as $user):

					$entries = get_user_meta($user->ID, 'offWork_entries', true);

					if (empty($entries) || !is_array($entries)) {
						continue;
					}

					$full_name = function_exists('get_field') ? get_field('full_name', 'user_' . $user->ID) : '';
					$name = $full_name ?: $user->display_name;

					foreach ($entries as $index => $entry):
						$start = $entry['start'];
						$end   = $entry['end'];
	
						$found = true;

						$status = ($today >= $start && $today <= $end) ? 'Off Work' : 'Available';
						$color = ($status === 'Off Work') ? 'red' : 'green';
						?>
						<tr>
							<td><?php echo esc_html($name); ?></td>
							<td><?php echo esc_html($start); ?></td>
							<td><?php echo esc_html($end); ?></td>
							<td><strong style="color:<?php echo esc_attr($color); ?>;"><?php echo esc_html($status); ?></strong></td>
							<td>
								<a href="<?php echo admin_url('admin.php?page=off-work&user=' . $user->ID . '&delete_entry=' . $index); ?>"
								   class="button button-small"
								   onclick="return confirm('Delete this off-work entry?');">
									Delete
								</a>
							</td>
						</tr>
						<?php
					endforeach;

				endforeach;


                if (!$found) {
                    echo '<tr><td colspan="5">No off-work data found for any users.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}

/****************************************************************
 * Off Work Management Page -> ends
****************************************************************/