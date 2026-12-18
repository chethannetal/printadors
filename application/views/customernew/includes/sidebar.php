<?php
/**
 * Legacy include kept for backward compatibility.
 *
 * Pages still call $this->load->view('customernew/includes/sidebar', ['page' => ...]).
 * Navigation is now rendered once in includes/header.php (fixed app sidebar),
 * and the active item is resolved from the current controller method
 * (see pt_active_page() in application/helpers/portal_helper.php).
 * Intentionally renders nothing.
 */
