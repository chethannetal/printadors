<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Customer portal UI helpers.
 *
 * Shared by the customer panel layout (header / sidebar) and the dashboard.
 * Only reads data through existing CustomerModel / CommonModel methods.
 */

if (!function_exists('pt_icon')) {
	/**
	 * Inline SVG icon (24px grid, stroke based). Returns '' for unknown names.
	 */
	function pt_icon($name, $size = 18)
	{
		static $paths = array(
			'home'      => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/>',
			'plus'      => '<path d="M12 5v14M5 12h14"/>',
			'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'eye'       => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
			'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
			'x-circle'  => '<circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/>',
			'draft'     => '<path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
			'quote'     => '<path d="M4 5h16v11H8l-4 4Z"/><path d="M8 9h8M8 12h5"/>',
			'card'      => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h3"/>',
			'invoice'   => '<path d="M6 2.5h12v19l-3-2-3 2-3-2-3 2Z"/><path d="M9 7h6M9 11h6M9 15h3"/>',
			'notes'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-5.1A8 8 0 1 1 21 12Z"/>',
			'file'      => '<path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8Z"/><path d="M14 3v5h5M12 11v6M9 14l3 3 3-3"/>',
			'settings'  => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>',
			'logout'    => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5M5 12h11"/>',
			'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
			'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
			'bell'      => '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10.3 21a2 2 0 0 0 3.4 0"/>',
			'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
			'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
			'chevron'   => '<path d="m6 9 6 6 6-6"/>',
			'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'sparkle'   => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
			'inbox'     => '<path d="M3 13h5l1.5 3h5L16 13h5"/><path d="M5.5 5h13L21 13v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-6Z"/>',
		);
		if (!isset($paths[$name])) {
			return '';
		}
		$size = (int) $size;
		return '<svg class="pt-ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
	}
}

if (!function_exists('pt_active_page')) {
	/**
	 * Resolves the sidebar item that should be highlighted from the current
	 * Customer controller method, so pages don't have to pass a $page variable.
	 */
	function pt_active_page()
	{
		$CI =& get_instance();
		$method = strtolower((string) $CI->router->fetch_method());
		$map = array(
			'dashboard'                   => 'dashboard',
			'pending_orders'              => 'pending_orders',
			'pending_for_approval'        => 'pending_for_approval',
			'completed_orders'            => 'completed_orders',
			'cancelled_orders'            => 'cancelled_orders',
			'unpaid_orders'               => 'unpaid_orders',
			'quotation'                   => 'quotation',
			'payment_confirmation_order'  => 'payment_confirmation_order',
			'invoices'                    => 'invoices',
			'invoice_details'             => 'invoices',
			'messages'                    => 'message',
			'requested_additional_file'   => 'requested_final_file',
			'profile_settings'            => 'profile_settings',
			'password_settings'           => 'profile_settings',
			'upgrade_package'             => 'profile_settings',
			'register_type'               => 'profile_settings',
			'manage_order'                => 'new_order',
			'choose_category'             => 'new_order',
			'add_order_details'           => 'new_order',
			'preview_order'               => 'new_order',
			'save_order'                  => 'new_order',
			'pay_as_you_go_preview_order' => 'new_order',
			'order_details'               => 'pending_orders',
			'edit_order'                  => 'pending_orders',
			'make_rush_order'             => 'pending_orders',
			'approvedesign'               => 'pending_for_approval',
		);
		return isset($map[$method]) ? $map[$method] : '';
	}
}

if (!function_exists('pt_nav_data')) {
	/**
	 * Everything the layout needs (user + sidebar badges), computed once per request.
	 * Uses the same model calls and conditions the legacy header/sidebar used.
	 */
	function pt_nav_data()
	{
		static $data = null;
		if ($data !== null) {
			return $data;
		}

		$CI =& get_instance();
		if (!isset($CI->CustomerModel)) {
			$CI->load->model('CustomerModel');
		}
		if (!isset($CI->CommonModel)) {
			$CI->load->model('CommonModel');
		}

		$user_id  = $CI->aauth->get_user_id();
		$customer = $user_id ? $CI->CustomerModel->get_customer_details() : null;

		$first = (isset($customer->first_name) && $customer->first_name !== '') ? $customer->first_name : '';
		$last  = (isset($customer->last_name) && $customer->last_name !== '') ? $customer->last_name : '';
		$name  = trim($first . ' ' . $last);
		$initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));

		$is_subscribed = !empty($customer->subscribed);
		$is_payg       = !empty($customer->is_pay_as_you_go_selected);

		$approval = $user_id ? $CI->CustomerModel->get_pending_for_approval_order_dashboard() : false;
		$quotes   = ($user_id && $is_payg) ? $CI->CustomerModel->get_updated_quotes() : array();
		$notes    = $user_id ? $CI->CommonModel->get_user_order_notes('order', $user_id) : array();
		$files    = $user_id ? $CI->CustomerModel->get_requested_additional_pending_final_file_list() : false;
		$show_cancelled = $is_subscribed || ($user_id && $CI->CustomerModel->get_cancelled_orders());
		// Shopify-package customers can connect their Shopify store (Shopify controller: shopify/connect).
		$shopify_limit = $user_id ? $CI->CustomerModel->check_shopify_order_limit($user_id) : array();
		$is_shopify    = !empty($shopify_limit['is_shopify_package']);
		$shopify_conn  = $is_shopify ? $CI->CustomerModel->get_connection_by_user($user_id) : null;

		$data = array(
			'customer'        => $customer,
			'name'            => ($name !== '') ? $name : 'My account',
			'first_name'      => $first,
			'initials'        => ($initials !== '') ? $initials : 'P',
			'email'           => !empty($customer->email) ? $customer->email : pt_account_email(),
			'is_subscribed'   => $is_subscribed,
			'is_payg'         => $is_payg,
			'show_cancelled'  => (bool) $show_cancelled,
			'approval_count'  => $approval ? count($approval) : 0,
			'quote_count'     => $quotes ? count($quotes) : 0,
			'unread_notes'    => $notes ? count($notes) : 0,
			'file_requests'   => $files ? count($files) : 0,
			'active'          => pt_active_page(),
			'is_shopify'      => $is_shopify,
			'shopify_shop'    => ($shopify_conn && !empty($shopify_conn->shop_domain)) ? (string) $shopify_conn->shop_domain : '',
		);
		$data['alert_total'] = $data['approval_count'] + $data['quote_count'] + $data['unread_notes'] + $data['file_requests'];
		return $data;
	}
}

if (!function_exists('pt_account_email')) {
	/** Login email from the auth account (fallback when the customers row has none). */
	function pt_account_email()
	{
		$CI =& get_instance();
		$user = $CI->aauth->get_user();
		return (isset($user->email) && $user->email !== '') ? $user->email : '';
	}
}

if (!function_exists('pt_stage_label')) {
	/**
	 * Human label + tone for an order stage_status (same labels as the order lists).
	 */
	function pt_stage_label($stage)
	{
		$map = array(
			'pending_for_assign'         => array('Pending (to be assigned)', 'neutral'),
			'pending_for_design'         => array('Pending for design', 'info'),
			'work_in_progress'           => array('Work in progress', 'info'),
			'pending_for_approval'       => array('Pending for approval', 'warn'),
			'pending_for_printable_file' => array('Pending for final file', 'warn'),
			'completed'                  => array('Completed', 'ok'),
			'cancelled'                  => array('Cancelled', 'bad'),
		);
		if (isset($map[$stage])) {
			return $map[$stage];
		}
		return array(ucwords(str_replace('_', ' ', (string) $stage)), 'neutral');
	}
}

if (!function_exists('pt_date')) {
	function pt_date($value, $format = 'M j, Y')
	{
		if (empty($value) || $value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
			return '—';
		}
		$ts = strtotime($value);
		return $ts ? date($format, $ts) : htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('pt_file_links')) {
	/**
	 * Links for a stored file, using the same rules as the previous order pages:
	 * a Dropbox shared link when one exists (view_url / download_url), otherwise the
	 * local file and welcome/download_imported_data for downloading.
	 *
	 * @param string $path     stored path (Dropbox path or local uploads/... path)
	 * @param bool   $dropbox  false for files that are never on Dropbox (e.g. note attachments)
	 * @return array|null      name, ext, is_image, view (image src or ''), download
	 */
	function pt_file_links($path, $dropbox = true)
	{
		if (empty($path)) {
			return null;
		}
		$CI =& get_instance();
		$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
		$is_image = in_array($ext, array('png', 'jpg', 'jpeg', 'jfif'), true);
		$local_download = base_url() . 'welcome/download_imported_data?name=' . rawurlencode(basename($path)) . '&file=' . base64_encode($path);

		$dbx = $dropbox ? pt_dropbox_link($path) : null;
		if (!empty($dbx['view_url'])) {
			return array(
				'name'     => basename($path),
				'ext'      => $ext,
				'is_image' => $is_image,
				'view'     => $is_image ? $dbx['view_url'] : '',
				'download' => !empty($dbx['download_url']) ? $dbx['download_url'] : '',
			);
		}
		return array(
			'name'     => basename($path),
			'ext'      => $ext,
			'is_image' => $is_image,
			'view'     => $is_image ? base_url() . $path : '',
			'download' => $local_download,
		);
	}
}

if (!function_exists('pt_dropbox_link')) {
	/** Cache lifetimes for Dropbox shared links (seconds). */
	define('PT_DBX_CACHE_HIT', 7 * 24 * 3600);  // link found: shared links stay valid until revoked
	define('PT_DBX_CACHE_MISS', 30 * 60);       // not on Dropbox (or a temporary API error): retry soon

	/**
	 * CommonModel::create_shared_link() with caching, so an order page doesn't make one
	 * Dropbox API request per file on every load.
	 * Uses CodeIgniter's file cache (application/cache); if that isn't writable it falls
	 * back to no cache, i.e. the previous behaviour. Results are also memoised per request.
	 *
	 * @return array same shape as create_shared_link(): status, view_url, download_url
	 */
	function pt_dropbox_link($path)
	{
		static $memo = array();
		static $cache = null;
		$path = (string) $path;
		if ($path === '') {
			return array('status' => 0);
		}
		if (isset($memo[$path])) {
			return $memo[$path];
		}

		$CI =& get_instance();
		if ($cache === null) {
			$CI->load->driver('cache', array('adapter' => 'file', 'backup' => 'dummy'));
			$cache = $CI->cache;
		}

		$key = 'pt_dbx_' . md5($path);
		$hit = $cache->get($key);
		if (is_array($hit)) {
			return $memo[$path] = $hit;
		}

		$result = $CI->CommonModel->create_shared_link($path);
		if (!is_array($result)) {
			$result = array('status' => 0);
		}
		$ok = !empty($result['view_url']);
		$cache->save($key, $ok
			? array('status' => 1, 'view_url' => $result['view_url'], 'download_url' => isset($result['download_url']) ? $result['download_url'] : '')
			: array('status' => 0), $ok ? PT_DBX_CACHE_HIT : PT_DBX_CACHE_MISS);
		return $memo[$path] = $result;
	}
}

if (!function_exists('pt_dropbox_link_forget')) {
	/** Drops a cached link, e.g. after a file is replaced or its Dropbox link is revoked. */
	function pt_dropbox_link_forget($path)
	{
		$CI =& get_instance();
		$CI->load->driver('cache', array('adapter' => 'file', 'backup' => 'dummy'));
		return $CI->cache->delete('pt_dbx_' . md5((string) $path));
	}
}

if (!function_exists('pt_safe_html')) {
	/**
	 * Keeps simple formatting from rich-text descriptions and drops anything executable
	 * (scripts, event handlers, javascript: links, styles).
	 */
	function pt_safe_html($html)
	{
		$html = (string) $html;
		if ($html === '') {
			return '';
		}
		$html = preg_replace('#<(script|style|iframe|object|embed)[^>]*>.*?</\1>#is', '', $html);
		$html = strip_tags($html, '<p><br><b><strong><i><em><u><ul><ol><li><h2><h3><h4><blockquote><a><table><thead><tbody><tr><td><th>');
		// remove all attributes except a safe href on links
		$html = preg_replace_callback('#<(/?)([a-z0-9]+)([^>]*)>#i', function ($m) {
			$tag = strtolower($m[2]);
			if ($m[1] === '/' || $tag !== 'a') {
				return '<' . $m[1] . $tag . '>';
			}
			if (preg_match('#href\s*=\s*(["\'])(.*?)\1#i', $m[3], $h) && preg_match('#^(https?://|mailto:)#i', trim($h[2]))) {
				return '<a href="' . htmlspecialchars(trim($h[2]), ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">';
			}
			return '<a>';
		}, $html);
		return trim($html);
	}
}
