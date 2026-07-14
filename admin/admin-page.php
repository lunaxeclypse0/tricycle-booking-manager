<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tbm_register_admin_menu() {
    add_menu_page(
        'Tricycle Bookings',
        'Tricycle Bookings',
        'manage_options',
        'tricycle-booking-manager',
        'tbm_render_admin_page',
        'dashicons-car',
        6
    );
}
add_action( 'admin_menu', 'tbm_register_admin_menu' );

function tbm_handle_form_submission() {
    if ( ! isset( $_POST['tbm_submit'] ) ) {
        return;
    }

    if ( ! isset( $_POST['tbm_nonce'] ) || ! wp_verify_nonce( $_POST['tbm_nonce'], 'tbm_add_booking' ) ) {
        wp_die( 'Security check failed.' );
    }

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'You do not have permission to do this.' );
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'tricycle_bookings';

    $wpdb->insert(
        $table_name,
        array(
            'rider_name'       => sanitize_text_field( $_POST['rider_name'] ),
            'pickup_location'  => sanitize_text_field( $_POST['pickup_location'] ),
            'dropoff_location' => sanitize_text_field( $_POST['dropoff_location'] ),
            'fare'             => floatval( $_POST['fare'] ),
            'status'           => sanitize_text_field( $_POST['status'] ),
        ),
        array( '%s', '%s', '%s', '%f', '%s' )
    );

    wp_redirect( admin_url( 'admin.php?page=tricycle-booking-manager&added=1' ) );
    exit;
}
add_action( 'admin_init', 'tbm_handle_form_submission' );

function tbm_render_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'tricycle_bookings';
    $bookings = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY created_at DESC" );
    ?>
    <div class="wrap">
        <h1>Tricycle Bookings</h1>

        <?php if ( isset( $_GET['added'] ) ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>Booking added successfully.</p>
            </div>
        <?php endif; ?>

        <h2>Add New Booking</h2>
        <form method="post" action="">
            <?php wp_nonce_field( 'tbm_add_booking', 'tbm_nonce' ); ?>
            <table class="form-table">
                <tr>
                    <th><label for="rider_name">Rider Name</label></th>
                    <td><input type="text" name="rider_name" id="rider_name" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="pickup_location">Pickup Location</label></th>
                    <td><input type="text" name="pickup_location" id="pickup_location" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="dropoff_location">Drop-off Location</label></th>
                    <td><input type="text" name="dropoff_location" id="dropoff_location" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="fare">Fare</label></th>
                    <td><input type="number" step="0.01" name="fare" id="fare" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="status">Status</label></th>
                    <td>
                        <select name="status" id="status">
                            <option value="pending">Pending</option>
                            <option value="accepted">Accepted</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <input type="submit" name="tbm_submit" class="button button-primary" value="Add Booking">
            </p>
        </form>

        <hr>

        <h2>All Bookings</h2>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Rider</th>
                    <th>Pickup</th>
                    <th>Drop-off</th>
                    <th>Fare</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( $bookings ) : ?>
                    <?php foreach ( $bookings as $booking ) : ?>
                        <tr>
                            <td><?php echo esc_html( $booking->id ); ?></td>
                            <td><?php echo esc_html( $booking->rider_name ); ?></td>
                            <td><?php echo esc_html( $booking->pickup_location ); ?></td>
                            <td><?php echo esc_html( $booking->dropoff_location ); ?></td>
                            <td><?php echo esc_html( $booking->fare ); ?></td>
                            <td><?php echo esc_html( $booking->status ); ?></td>
                            <td><?php echo esc_html( $booking->created_at ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="7">No bookings yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}