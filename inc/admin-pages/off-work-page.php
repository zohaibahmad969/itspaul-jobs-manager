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

        update_user_meta($user_id, 'offWork_start_date', $start);
        update_user_meta($user_id, 'offWork_end_date', $end);

        echo '<div class="notice notice-success"><p>✅ User time-off period updated successfully.</p></div>';
    }

    // Handle reset (clear dates)
    if (isset($_GET['reset'])) {
        $uid = intval($_GET['reset']);
        delete_user_meta($uid, 'offWork_start_date');
        delete_user_meta($uid, 'offWork_end_date');

        echo '<div class="notice notice-success"><p>🗑️ User time-off cleared successfully.</p></div>';
    }

    // Get all users
    $users = get_users(['role__in' => ['owner', 'operator', 'sales_agent', 'admin', 'helper', 'viewer']]);
    $today = date('Y-m-d');
	// Remove "Available" off-work entries automatically
	foreach ($users as $user) {
		$start = get_user_meta($user->ID, 'offWork_start_date', true);
		$end   = get_user_meta($user->ID, 'offWork_end_date', true);

		if ($start && $end) {
			$today = date('Y-m-d');
			if ($today < $start || $today > $end) {
				// Delete off-work meta for users who are not currently off
				delete_user_meta($user->ID, 'offWork_start_date');
				delete_user_meta($user->ID, 'offWork_end_date');
			}
		}
	}
    ?>
    <div class="wrap">
        <h1 style="display: inline-block;margin-right:5px;">Off Work Management</h1> <a href="" class="page-title-action">Refresh Status</a>

        <h2>Add / Update Employee Off Work</h2>
        <form method="post">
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
                    <td><input type="date" name="start_date" required></td>
                </tr>
                <tr>
                    <th><label for="end_date">End Date</label></th>
                    <td><input type="date" name="end_date" required></td>
                </tr>
            </table>
            <p><button type="submit" name="off_work_submit" class="button button-primary">Save</button></p>
        </form>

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
                    $start = get_user_meta($user->ID, 'offWork_start_date', true);
                    $end   = get_user_meta($user->ID, 'offWork_end_date', true);

                    if ($start && $end) {
                        $found = true;
                        $status = ($today >= $start && $today <= $end) ? 'Off Work' : 'Available';
                        $color = ($status === 'Off Work') ? 'red' : 'green';
                        $full_name = function_exists('get_field') ? get_field('full_name', 'user_' . $user->ID) : '';
                                $name = !empty($full_name) ? $full_name : $user->display_name;
                        ?>
                        <tr>
                            <td><?php echo esc_html($name); ?></td>
                            <td><?php echo esc_html($start); ?></td>
                            <td><?php echo esc_html($end); ?></td>
                            <td><strong style="color:<?php echo esc_attr($color); ?>;"><?php echo esc_html($status); ?></strong></td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=off-work&reset=' . $user->ID); ?>" class="button button-small" onclick="return confirm('Clear this user\'s off-work period?');">Clear</a>
                            </td>
                        </tr>
                        <?php
                    }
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