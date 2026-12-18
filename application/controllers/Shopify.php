<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Shopify extends CI_Controller
{
    private $shopify_api_version;

    public function __construct()
    {
        parent::__construct();

        $this->load->config('shopify');

        $this->load->model('Shopify_model');
        $this->load->model('Shopify_product_model');
        $this->load->model('Ready_design_model');

        $this->shopify_api_version =
            $this->config->item('shopify_api_version');
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Start Shopify connection
    |--------------------------------------------------------------------------
    */

    public function connect_old()
    {
        $user_id = $this->aauth->get_user_id();

        if (empty($user_id)) {
            show_error('Please login first.', 401);
        }

        $shop = trim($this->input->get('shop'));

        if (empty($shop)) {
            $shop = trim($this->input->post('shop'));
        }

        if (empty($shop)) {
            // echo '
            //     <h3>Connect Shopify</h3>
            //     <form method="get">
            //         <input
            //             type="text"
            //             name="shop"
            //             placeholder="your-store.myshopify.com"
            //             required
            //         >
            //         <button type="submit">
            //             Connect Shopify
            //         </button>
            //     </form>
            // ';

            $this->load->view('customernew/shopify/connect');

            return;
        }

        $shop = $this->normalize_shop_domain($shop);

        if (!$this->is_valid_shop_domain($shop)) {
            show_error('Invalid Shopify store domain.', 400);
        }

        /*
         * State prevents CSRF and identifies the logged-in user
         * during the OAuth callback.
         */

        $state = bin2hex(random_bytes(32));

        $this->session->set_userdata(
            'shopify_oauth_state',
            $state
        );

        $this->session->set_userdata(
            'shopify_oauth_user_id',
            $user_id
        );

        $this->session->set_userdata(
            'shopify_oauth_shop',
            $shop
        );

        $params = [
            'client_id'    => $this->config->item('shopify_client_id'),
            'scope'        => $this->config->item('shopify_scopes'),
            'redirect_uri' => $this->config->item('shopify_redirect_uri'),
            'state'        => $state
        ];

        $authorization_url =
            'https://' . $shop . '/admin/oauth/authorize?' .
            http_build_query($params);

        redirect($authorization_url);
    }

    public function test_shopify_locations()
    {
        $user_id = $this->aauth->get_user_id();

        $connection =
            $this->Shopify_model->get_connection_by_user($user_id);

        if (empty($connection)) {
            return $this->json_response([
                'status' => false,
                'message' => 'Shopify connection not found.'
            ], 400);
        }

        $query = <<<'GRAPHQL'
    query {
        locations(first: 20) {
            nodes {
                id
                name
                isActive
                hasActiveInventory
            }
        }
    }
    GRAPHQL;

        $result = $this->shopify_graphql_requestt(
            $connection,
            $query
        );

        return $this->json_response([
            'status' => true,
            'response' => $result
        ]);
    }


    private function shopify_graphql_requestt_old($connection, $query, $variables = null)
{
    $url =
        'https://' .
        rtrim($connection->shop_domain, '/') .
        '/admin/api/' .
        $this->shopify_api_version .
        '/graphql.json';

    $payload = [
        'query' => $query,
        'variables' => empty($variables)
            ? new stdClass()
            : $variables
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'X-Shopify-Access-Token: ' . $connection->access_token
        ],
        CURLOPT_TIMEOUT        => 60
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);

    curl_close($ch);

    if ($response === false) {
        return [
            'success' => false,
            'message' => $curl_error
        ];
    }

    $decoded = json_decode($response, true);

    if ($http_code >= 400) {
        return [
            'success'   => false,
            'message'   => 'Shopify API returned HTTP ' . $http_code,
            'http_code' => $http_code,
            'response'  => $decoded
        ];
    }

    return [
        'success'   => true,
        'http_code' => $http_code,
        'response'  => $decoded
    ];
}
    public function connect()
    {
        try {

            $user_id = $this->aauth->get_user_id();

            if (empty($user_id)) {
                show_error('Please login first.', 401);
                return;
            }

            $shop = trim($this->input->get('shop'));

            if (empty($shop)) {
                $shop = trim($this->input->post('shop'));
            }

            // No shop entered - show connection page
            if (empty($shop)) {

                $this->load->view(
                    'customernew/shopify/connect'
                );

                return;
            }

            // Normalize domain
            $shop = $this->normalize_shop_domain($shop);

            // Validate Shopify domain
            if (!$this->is_valid_shop_domain($shop)) {

                $this->load->view(
                    'customernew/shopify/connect',
                    [
                        'error' => 'Please enter a valid Shopify store URL. Example: your-store.myshopify.com'
                    ]
                );

                return;
            }

            /*
             * State prevents CSRF and identifies the logged-in
             * user during the OAuth callback.
             */

            $state = bin2hex(random_bytes(32));

            $this->session->set_userdata(
                'shopify_oauth_state',
                $state
            );

            $this->session->set_userdata(
                'shopify_oauth_user_id',
                $user_id
            );

            $this->session->set_userdata(
                'shopify_oauth_shop',
                $shop
            );

            $params = [
                'client_id'    => $this->config->item('shopify_client_id'),
                'scope'        => $this->config->item('shopify_scopes'),
                'redirect_uri' => $this->config->item('shopify_redirect_uri'),
                'state'        => $state
            ];

            $authorization_url =
                'https://' . $shop . '/admin/oauth/authorize?' .
                http_build_query($params);

            redirect($authorization_url);

        } catch (Exception $e) {

            log_message(
                'error',
                'SHOPIFY CONNECT ERROR: ' .
                $e->getMessage()
            );

            $this->load->view(
                'customernew/shopify/connect',
                [
                    'error' => 'Unable to connect to Shopify. Please check your store URL and try again.'
                ]
            );
        }
    }

    // private function is_valid_shop_domain($shop)
    // {
    //     return (bool) preg_match(
    //         '/^[a-z0-9][a-z0-9-]*\.myshopify\.com$/i',
    //         $shop
    //     );
    // }

    /*
    |--------------------------------------------------------------------------
    | 2. Shopify OAuth callback
    |--------------------------------------------------------------------------
    */

    public function callback()
    {
        $code  = $this->input->get('code');
        $shop  = $this->input->get('shop');
        $state = $this->input->get('state');
        $hmac  = $this->input->get('hmac');

        $saved_state =
            $this->session->userdata('shopify_oauth_state');

        $user_id =
            $this->session->userdata('shopify_oauth_user_id');

        $saved_shop =
            $this->session->userdata('shopify_oauth_shop');

        if (empty($code) || empty($shop) || empty($state)) {
            show_error('Invalid Shopify callback.', 400);
        }

        if (empty($saved_state) || !hash_equals($saved_state, $state)) {
            show_error('Invalid OAuth state.', 400);
        }

        $shop = $this->normalize_shop_domain($shop);

        if ($shop !== $saved_shop) {
            show_error('Shop domain mismatch.', 400);
        }

        if (!$this->is_valid_shop_domain($shop)) {
            show_error('Invalid Shopify store domain.', 400);
        }

        /*
         * Validate Shopify HMAC.
         */

        if (!$this->verify_shopify_hmac($_GET)) {
            show_error('Invalid Shopify HMAC.', 400);
        }

        /*
         * Exchange authorization code for access token.
         */

        $token_url = "https://{$shop}/admin/oauth/access_token";

        $post_data = http_build_query([
            'client_id'     => $this->config->item('shopify_client_id'),
            'client_secret' => $this->config->item('shopify_client_secret'),
            'code'          => $code
        ]);

        $response = $this->curl_request(
            $token_url,
            'POST',
            $post_data,
            [
                'Content-Type: application/x-www-form-urlencoded'
            ]
        );

        if (!$response['success']) {
            show_error('Unable to connect to Shopify.', 500);
        }

        $result = json_decode($response['body'], true);

        if (
            empty($result['access_token']) ||
            empty($result['scope'])
        ) {
            log_message(
                'error',
                'Shopify token response: ' . $response['body']
            );

            show_error('Shopify access token was not received.', 500);
        }

        /*
         * Save the token against this Printafill user.
         */

        $connection_id = $this->Shopify_model->save_connection([
            'user_id'      => $user_id,
            'shop_domain'  => $shop,
            'access_token' => $result['access_token'],
            'scope'        => $result['scope']
        ]);

        /*
         * Remove temporary OAuth session values.
         */

        $this->session->unset_userdata([
            'shopify_oauth_state',
            'shopify_oauth_user_id',
            'shopify_oauth_shop'
        ]);

        redirect('shopify/test-connection');
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Test connected store
    |--------------------------------------------------------------------------
    */

    public function test_connection()
{
    $user_id = $this->aauth->get_user_id();

    $connection = $this->Shopify_model->get_connection_by_user($user_id);

    if (!$connection) {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', "Shopify store is not connected.");
        redirect("customer/dashboard");
        // echo json_encode([
        //     'status'  => false,
        //     'message' => 'Shopify store is not connected.'
        // ]);
        return;
    }

    $query = '
        query {
            shop {
                id
                name
                email
                myshopifyDomain
            }
        }
    ';

    try {

        $result = $this->shopify_graphql(
            $connection->shop_domain,
            $connection->access_token,
            $query
        );

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message', "Shopify connection successful.");
        redirect("customer/dashboard");
        // echo json_encode([
        //     'status' => true,
        //     'message' => 'Shopify connection successful.',
        //     'data' => $result
        // ]);

    } catch (Exception $e) {

        log_message(
            'error',
            'SHOPIFY CONNECTION FAILED: ' . $e->getMessage()
        );

        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', "SHOPIFY CONNECTION FAILED: $e->getMessage()");
        redirect("customer/dashboard");
        // echo json_encode([
        //     'status'  => false,
        //     'message' => $e->getMessage()
        // ]);
    }
}

    public function test_connection_old()
    {
        $user_id = $this->aauth->get_user_id();

        if (empty($user_id)) {
            show_error('Please login first.', 401);
        }

        $connection =
            $this->Shopify_model->get_connection_by_user($user_id);

            echo "<pre>";
            print_r($connection);
            echo "</pre>";

        if (empty($connection)) {
            show_error('Shopify is not connected.', 400);
        }

        $query = '
            query {
                shop {
                    id
                    name
                    email
                    myshopifyDomain
                }
            }
        ';

        $result = $this->shopify_graphql(
            $connection,
            $query
        );

        if (!$result['success']) {
            show_error(
                'Shopify connection failed: ' . $result['message'],
                500
            );
        }

        $shop = $result['data']['shop'];

        echo '<h3>Shopify Connected Successfully</h3>';
        echo '<p>Store: ' . html_escape($shop['name']) . '</p>';
        echo '<p>Domain: ' . html_escape($shop['myshopifyDomain']) . '</p>';
        echo '<p>Email: ' . html_escape($shop['email']) . '</p>';
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Disconnect Shopify
    |--------------------------------------------------------------------------
    */

    public function disconnect()
    {
        $user_id = $this->aauth->get_user_id();

        if (empty($user_id)) {
            show_error('Please login first.', 401);
        }

        $connection_id = $this->input->post('connection_id');

        if (empty($connection_id)) {
            show_error('Connection ID is required.', 400);
        }

        $this->Shopify_model->disconnect(
            $user_id,
            $connection_id
        );

        echo json_encode([
            'status'  => true,
            'message' => 'Shopify disconnected successfully.'
        ]);
    }


    private function is_shopify_connection_valid($connection)
    {
        if (empty($connection)) {
            return [
                'valid' => false,
                'message' => 'Shopify store is not connected.'
            ];
        }

        $query = <<<'GRAPHQL'
        query {
            shop {
                id
                name
            }
        }
        GRAPHQL;

        try {

            $result = $this->shopify_graphql(
                $connection->shop_domain,
                $connection->access_token,
                $query
            );

            if (
                isset($result['data']['shop']['id'])
            ) {
                return [
                    'valid' => true,
                    'message' => 'Shopify connection is valid.',
                    'shop' => $result['data']['shop']
                ];
            }

            return [
                'valid' => false,
                'message' => 'Unable to verify Shopify connection.'
            ];

        } catch (Exception $e) {

            log_message(
                'error',
                'SHOPIFY CONNECTION CHECK FAILED: ' .
                $e->getMessage()
            );

            return [
                'valid' => false,
                'message' => 'Shopify connection is no longer valid. Please reconnect your Shopify store.'
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 5. Create product from ready design
    |--------------------------------------------------------------------------
    */

    public function create_product_from_design()
    {

        // $input = $this->input->post();
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        // echo "string";die();
        $user_id = $this->aauth->get_user_id();

        if (empty($user_id)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Please login first.'
            ], 401);
        }

        $design_id = $this->input->post('design_id');
        $order_id = $this->input->post('order_id');
        $design_name = $this->input->post('design_name');
        // $product_url = $this->input->post('product_url');
        $description = $this->input->post('description');
        // $price = $this->input->post('price');
        $price = $this->input->post('price', true);
        $product_type = $this->input->post('product_type');
        $vendor = $this->input->post('vendor');
        $product_status = $this->input->post('status');
        $publish = $this->input->post('publish');
        $redirect_url = $this->input->post('redirect_url');
        $entity_type = $this->input->post('entity_type');

        $compare_at_price = $this->input->post('compare_at_price', true);

        $variants_json = $this->input->post('variants', true);

        $quantity = (int) $this->input->post('quantity');

        if ($quantity < 1) {
            $quantity = 1;
        }

        $variants = [];

        if (!empty($variants_json)) {

            $variants = json_decode($variants_json, true);

            if (json_last_error() !== JSON_ERROR_NONE) {

                $this->session->set_flashdata(
                    'error',
                    'Invalid variant data.'
                );

                redirect($this->input->post('redirect_url'));
                return;
            }

            if (!is_array($variants)) {
                $variants = [];
            }
        }

        foreach ($variants as &$variant) {
            $variant['quantity'] = $quantity;
        }
        unset($variant);

        // if (empty($variants)) {

        //     $this->session->set_flashdata(
        //         'error',
        //         'Please generate at least one product variant.'
        //     );

        //     redirect($this->input->post('redirect_url'));
        //     return;
        // }

        if (empty($design_id)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Design ID is required.'
            ], 400);
        }

        // Temporary: use your Dropbox image URL
        // $image_url = $product_url ? $product_url : 'https://www.dropbox.com/scl/fi/e6pn4fz534xen5oqq7plg/xEJYcmockup3.jpeg?rlkey=sxlfnvn9i2u4jn1221pzwasn1&raw=1';
        // $image_url = $design->image_url;

        /*
         * Get the Shopify connection belonging to the
         * currently logged-in Printafill user.
         */

        // if ($price === '' || !is_numeric($price) || $price <= 0) {
        //     return $this->json_response([
        //         'status'  => false,
        //         'message' => 'Please enter a valid product price.'
        //     ], 400);
        // }

        $product_url = $this->input->post('product_url', true);
        $image_urls_json = $this->input->post('image_urls', true);

        $image_urls = [];

        /*
         * Multiple images sent
         */
        if (!empty($image_urls_json)) {

            $decoded_images = json_decode($image_urls_json, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->json_response([
                    'status'  => false,
                    'message' => 'Invalid image_urls format.'
                ], 400);
            }

            if (is_array($decoded_images)) {
                foreach ($decoded_images as $image_url) {

                    if (!empty($image_url)) {
                        $image_urls[] = $image_url;
                    }
                }
            }
        }

        /*
         * Single image sent
         */
        if (empty($image_urls) && !empty($product_url)) {
            $image_urls[] = $product_url;
        }

        $connection =
            $this->Shopify_model->get_connection_by_user($user_id);

        if (empty($connection)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Please connect your Shopify store first.'
            ], 400);
        }

        // Verify Shopify connection
        $connection_check = $this->is_shopify_connection_valid($connection);

        if (!$connection_check['valid']) {

            return $this->json_response([
                'status'  => false,
                'message' => $connection_check['message'],
                'code'    => 'SHOPIFY_CONNECTION_INVALID'
            ], 401);
        }

        /*
         * Get the selected ready design.
         */

        if($entity_type){
            if($entity_type == 'design'){
                $design = $this->Ready_design_model->get($design_id);
            }
            if($entity_type == 'order'){
                $design = $this->Ready_design_model->get_approved_designer_design_file($design_id);
            }
        }else{
            $design = $this->Ready_design_model->get($design_id);
        }


        if (empty($design)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Ready design not found.'
            ], 404);
        }

        /*
         * Prevent duplicate creation in the same store.
         */

        $existing =
            $this->Shopify_product_model
                ->get_by_design_and_connection(
                    $user_id,
                    $design_id,
                    $connection->id
                );

        if ($existing && $existing->status === 'created') {
            return $this->json_response([
                'status'      => true,
                'message'     => 'Product already exists in Shopify.',
                'product_id'  => $existing->shopify_product_id,
                'product_url' => $existing->shopify_product_url
            ]);
        }

        /*
         * Create Shopify product.
         */

        $product_input = [
            'title'           => $design_name, //$design->name,
            'descriptionHtml' => '<p>' .
                html_escape($description ? $description : $design->description) .
                '</p>',
            'vendor'          => $vendor ? $vendor : 'Printadors',
            'productType'     => $product_type ? $product_type : 'Custom Design',
            'status'          => $product_status ? $product_status : 'DRAFT'
        ];

        // $result = $this->create_shopify_product(
        //     $connection,
        //     $product_input
        // );

        $result = $this->create_shopify_product(
            $connection,
            $product_input,
            $image_urls,
            $design_name,
            $price,
            $compare_at_price,
            $variants
        );

        // if (!$result['success']) {
        //     return $this->json_response([
        //         'status'  => false,
        //         'message' => $result['message']
        //     ], 500);
        // }

        if (
        !is_array($result) ||
        !isset($result['success']) ||
        !$result['success']
        ) {
            return $this->json_response([
                'status'  => false,
                'message' => isset($result['message'])
                    ? $result['message']
                    : 'Shopify API request failed.',
                'response' => $result
            ], 500);
        }

        $product = $result['product'];

        $product_id = $product['id'];

        /*
         * Convert Shopify GID into numeric product ID
         * for the admin URL.
         */

        $numeric_product_id =
            basename($product_id);

        $product_url =
            'https://' .
            $connection->shop_domain .
            '/admin/products/' .
            $numeric_product_id;

        /*
         * Save Shopify product mapping.
         */

        $mapping_data = [
            'user_id'              => $user_id,
            'design_id'            => $design_id,
            'entity_type'          => $entity_type,
            'shopify_connection_id'=> $connection->id,
            'shopify_product_id'   => $product_id,
            'shopify_product_url'  => $product_url,
            'shopify_handle'       => $product['handle'],
            'status'               => 'created',
            'created_at'           => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s')
        ];

        if ($existing) {
            $this->Shopify_product_model->update_product(
                $existing->id,
                $mapping_data
            );
        } else {
            $this->Shopify_product_model->insert_product(
                $mapping_data
            );
        }

        // return $this->json_response([
        //     'status'      => true,
        //     'message'     => 'Product created successfully in Shopify.',
        //     'product_id'  => $product_id,
        //     'product_url' => $product_url
        // ]);
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message', "Product created successfully in Shopify.");
        redirect("customer/order_details?id=$order_id");
    }

    /*
    |--------------------------------------------------------------------------
    | 6. Shopify productCreate mutation
    |--------------------------------------------------------------------------
    */

    private function shopify_graphql_request(
    $connection,
    $query,
    $variables = null
) {
    $url =
        'https://' .
        rtrim($connection->shop_domain, '/') .
        '/admin/api/' .
        $this->shopify_api_version .
        '/graphql.json';

    /*
     * Build request body.
     *
     * IMPORTANT:
     * Do not send "variables": [] when there are no variables.
     */
    $payload = [
        'query' => $query
    ];

    if ($variables !== null) {
        $payload['variables'] = $variables;
    }

    $json_payload = json_encode($payload);

    if ($json_payload === false) {
        return [
            'success' => false,
            'message' => 'Unable to encode Shopify GraphQL request.'
        ];
    }

    log_message(
        'error',
        'SHOPIFY GRAPHQL REQUEST: ' . $json_payload
    );

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $json_payload,

        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-Shopify-Access-Token: ' .
                $connection->access_token
        ],

        CURLOPT_TIMEOUT        => 60,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);

    $http_code =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

    $curl_error =
        curl_error($ch);

    $curl_errno =
        curl_errno($ch);

    curl_close($ch);

    /*
     * CURL error
     */
    if ($response === false) {

        return [
            'success' => false,
            'message' =>
                'Shopify API CURL error (' .
                $curl_errno .
                '): ' .
                $curl_error,

            'http_code' => $http_code
        ];
    }

    log_message(
        'error',
        'SHOPIFY GRAPHQL RESPONSE | HTTP=' .
        $http_code .
        ' | RESPONSE=' .
        $response
    );

    /*
     * Decode JSON
     */
    $decoded = json_decode(
        $response,
        true
    );

    if (
        json_last_error() !== JSON_ERROR_NONE
    ) {

        return [
            'success' => false,
            'message' => 'Invalid Shopify API response.',
            'http_code' => $http_code,
            'raw_response' => $response
        ];
    }

    /*
     * HTTP error
     */
    if (
        $http_code < 200 ||
        $http_code >= 300
    ) {

        return [
            'success' => false,
            'message' =>
                'Shopify API returned HTTP ' .
                $http_code,

            'http_code' => $http_code,

            'response' => $decoded
        ];
    }

    /*
     * GraphQL errors
     */
    if (!empty($decoded['errors'])) {

        return [
            'success' => false,
            'message' => 'Shopify GraphQL error.',
            'errors' => $decoded['errors'],
            'response' => $decoded
        ];
    }

    /*
     * IMPORTANT:
     * Existing code expects $result['data'],
     * so return Shopify's decoded response directly.
     */
    return $decoded;
}

    private function create_shopify_product(
    $connection,
    $product_input,
    $image_urls,
    $design_name,
    $price,
    $compare_at_price = null,
    $variants = []
) {

    /*
     * ---------------------------------------------------------
     * 1. Build Shopify product options
     * ---------------------------------------------------------
     */

    $product_options = [];

    $has_size  = false;
    $has_color = false;

    $size_values  = [];
    $color_values = [];

    foreach ($variants as $variant) {

        $size  = isset($variant['size'])
            ? trim($variant['size'])
            : '';

        $color = isset($variant['color'])
            ? trim($variant['color'])
            : '';

        if ($size !== '') {

            $has_size = true;

            if (!in_array($size, $size_values, true)) {
                $size_values[] = $size;
            }
        }

        if ($color !== '') {

            $has_color = true;

            if (!in_array($color, $color_values, true)) {
                $color_values[] = $color;
            }
        }
    }


    /*
     * Shopify expects productOptions like:
     *
     * [
     *     [
     *         'name' => 'Size',
     *         'values' => [
     *             ['name' => 'S'],
     *             ['name' => 'M']
     *         ]
     *     ],
     *     [
     *         'name' => 'Color',
     *         'values' => [
     *             ['name' => 'Red'],
     *             ['name' => 'Blue']
     *         ]
     *     ]
     * ]
     */

    if ($has_size && !empty($size_values)) {

        $product_options[] = [
            'name'   => 'Size',
            'values' => array_map(function ($value) {

                return [
                    'name' => $value
                ];

            }, $size_values)
        ];
    }


    if ($has_color && !empty($color_values)) {

        $product_options[] = [
            'name'   => 'Color',
            'values' => array_map(function ($value) {

                return [
                    'name' => $value
                ];

            }, $color_values)
        ];
    }


    /*
     * ---------------------------------------------------------
     * 2. Add product options to product input
     * ---------------------------------------------------------
     */

    if (!empty($product_options)) {

        $product_input['productOptions'] = $product_options;
    }


    /*
     * ---------------------------------------------------------
     * 3. Product Create Mutation
     * ---------------------------------------------------------
     */

    $mutation = <<<'GRAPHQL'
mutation ProductCreate(
    $product: ProductCreateInput!,
    $media: [CreateMediaInput!]
) {
    productCreate(
        product: $product,
        media: $media
    ) {

        product {
            id
            title
            handle
            status

            options {
                id
                name
                position

                optionValues {
                    id
                    name
                    hasVariants
                }
            }

            variants(first: 10) {
                nodes {
                    id
                    title
                    price
                    compareAtPrice

                    inventoryItem {
                        id
                    }

                    selectedOptions {
                        name
                        value
                    }
                }
            }
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;


    /*
     * ---------------------------------------------------------
     * 4. Prepare media
     * ---------------------------------------------------------
     */

    $media = [];

    if (!empty($image_urls) && is_array($image_urls)) {

        foreach ($image_urls as $image_url) {

            if (empty($image_url)) {
                continue;
            }

            $media[] = [
                'originalSource' => $image_url,
                'mediaContentType' => 'IMAGE'
            ];
        }
    }


    /*
     * ---------------------------------------------------------
     * 5. Prepare variables
     * ---------------------------------------------------------
     */

    $variables = [
        'product' => $product_input,
        'media'   => !empty($media) ? $media : null
    ];


    /*
     * ---------------------------------------------------------
     * 6. Call Shopify
     * ---------------------------------------------------------
     */

    $result = $this->shopify_graphql_request(
        $connection,
        $mutation,
        $variables
    );


    if (
        empty($result['data']['productCreate'])
    ) {

        return [
            'success' => false,
            'message' => 'Shopify productCreate returned no response.',
            'response' => $result
        ];
    }


    $product_create = $result['data']['productCreate'];


    /*
     * ---------------------------------------------------------
     * 7. Shopify user errors
     * ---------------------------------------------------------
     */

    if (!empty($product_create['userErrors'])) {

        $errors = [];

        foreach ($product_create['userErrors'] as $error) {

            $field = !empty($error['field'])
                ? implode('.', $error['field'])
                : '';

            $message = $error['message'];

            $errors[] = $field
                ? $field . ': ' . $message
                : $message;
        }

        return [
            'success' => false,
            'message' => implode("\n", $errors),
            'response' => $result
        ];
    }


    $product = $product_create['product'];


    if (empty($product['id'])) {

        return [
            'success' => false,
            'message' => 'Shopify did not return a product ID.',
            'response' => $result
        ];
    }


    $product_id = $product['id'];


    /*
     * ---------------------------------------------------------
     * 8. Get Shopify option IDs
     * ---------------------------------------------------------
     */

    $size_option_id  = null;
    $color_option_id = null;

    if (!empty($product['options'])) {

        foreach ($product['options'] as $option) {

            if (
                strtolower($option['name']) === 'size'
            ) {

                $size_option_id = $option['id'];
            }

            if (
                strtolower($option['name']) === 'color'
            ) {

                $color_option_id = $option['id'];
            }
        }
    }


    /*
     * ---------------------------------------------------------
     * 9. Get default variant
     * ---------------------------------------------------------
     */

    $default_variant_id = null;

    if (
        !empty($product['variants']['nodes'])
    ) {

        $default_variant_id =
            $product['variants']['nodes'][0]['id'];
    }


    if (empty($default_variant_id)) {

        return [
            'success' => false,
            'message' => 'Shopify did not return the default variant ID.',
            'response' => $result
        ];
    }


    /*
     * ---------------------------------------------------------
     * 10. Update first/default variant
     * ---------------------------------------------------------
     */

    if (!empty($variants)) {

        $first_variant = $variants[0];

        $variant_input = [
            'id' => $default_variant_id
        ];

        /*
        * QTY
        */

        // $variant_quantity = isset($first_variant['quantity']) ? (int) $first_variant['quantity'] : 1;

        $first_quantity = isset($first_variant['quantity'])
            ? (int) $first_variant['quantity']
            : 1;

        if ($first_quantity < 0) {
            $first_quantity = 0;
        }


        /*
         * Price
         */

        $first_price = 0;

        if (
            isset($first_variant['final_price']) &&
            $first_variant['final_price'] !== ''
        ) {

            $first_price =
                (float)$first_variant['final_price'];

        } elseif (
            isset($first_variant['price']) &&
            $first_variant['price'] !== ''
        ) {

            $first_price =
                (float)$first_variant['price'];

        } else {

            $first_price =
                (float)$price;
        }


        $variant_input['price'] =
            number_format(
                $first_price,
                2,
                '.',
                ''
            );


        /*
         * Compare-at Price
         */

        $first_compare_at = null;

        if (
            isset($first_variant['compare_at_price']) &&
            $first_variant['compare_at_price'] !== ''
        ) {

            $first_compare_at =
                (float)$first_variant['compare_at_price'];

        } elseif (
            $compare_at_price !== null &&
            $compare_at_price !== ''
        ) {

            $first_compare_at =
                (float)$compare_at_price;
        }


        if (
            $first_compare_at !== null &&
            $first_compare_at > 0
        ) {

            $variant_input['compareAtPrice'] =
                number_format(
                    $first_compare_at,
                    2,
                    '.',
                    ''
                );
        }


        /*
         * Option values
         */

        $option_values = [];


        if (
            $has_size &&
            $size_option_id &&
            !empty($first_variant['size'])
        ) {

            $option_values[] = [
                'name'       => trim($first_variant['size']),
                'optionId'   => $size_option_id
            ];
        }


        if (
            $has_color &&
            $color_option_id &&
            !empty($first_variant['color'])
        ) {

            $option_values[] = [
                'name'       => trim($first_variant['color']),
                'optionId'   => $color_option_id
            ];
        }


        if (!empty($option_values)) {

            $variant_input['optionValues'] =
                $option_values;
        }


        $update_result =
            $this->update_shopify_variant(
                $connection,
                $product_id,
                $variant_input
            );


        if (!$update_result['success']) {

            return $update_result;
        }

        /*
         * Set inventory quantity for the first variant.
         */
        if (!empty($product['variants']['nodes'][0]['inventoryItem']['id'])) {

            $inventory_item_id =
                $product['variants']['nodes'][0]['inventoryItem']['id'];

            $inventory_result =
                $this->set_shopify_inventory_quantity(
                    $connection,
                    $inventory_item_id,
                    $first_quantity
                );

            // if (!$inventory_result['success']) {
            //     return $inventory_result;
            // }

            if (
                !is_array($inventory_result) ||
                !isset($inventory_result['success']) ||
                !$inventory_result['success']
            ) {
                return [
                    'status'  => false,
                    'message' => 'Shopify inventory request failed.',
                    'response' => $inventory_result
                ];
            }
        }
    }


    /*
     * ---------------------------------------------------------
     * 11. Create remaining variants
     * ---------------------------------------------------------
     */

    if (count($variants) > 1) {

        $remaining_variants =
            array_slice($variants, 1);


        $create_variant_inputs = [];


        foreach (
            $remaining_variants as $variant
        ) {

            // QTY

            $variant_quantity = isset($variant['quantity'])
                ? (int) $variant['quantity']
                : 1;

            // END QTY

            $variant_price = 0;


            /*
             * Final price is the actual selling price.
             */

            if (
                isset($variant['final_price']) &&
                $variant['final_price'] !== ''
            ) {

                $variant_price =
                    (float)$variant['final_price'];

            } elseif (
                isset($variant['price']) &&
                $variant['price'] !== ''
            ) {

                $variant_price =
                    (float)$variant['price'];
            }


            $variant_input = [

                'price' => number_format(
                    $variant_price,
                    2,
                    '.',
                    ''
                )
            ];


            /*
             * Compare-at Price
             */

            if (
                isset($variant['compare_at_price']) &&
                $variant['compare_at_price'] !== '' &&
                (float)$variant['compare_at_price'] > 0
            ) {

                $variant_input['compareAtPrice'] =
                    number_format(
                        (float)$variant['compare_at_price'],
                        2,
                        '.',
                        ''
                    );
            }


            /*
             * Size option value
             */

            if (
                $has_size &&
                $size_option_id &&
                !empty($variant['size'])
            ) {

                $variant_input['optionValues'][] = [

                    'name' =>
                        trim($variant['size']),

                    'optionId' =>
                        $size_option_id
                ];
            }


            /*
             * Color option value
             */

            if (
                $has_color &&
                $color_option_id &&
                !empty($variant['color'])
            ) {

                $variant_input['optionValues'][] = [

                    'name' =>
                        trim($variant['color']),

                    'optionId' =>
                        $color_option_id
                ];
            }


            $create_variant_inputs[] =
                $variant_input;
        }


        /*
         * Shopify allows bulk variant creation.
         */

        if (!empty($create_variant_inputs)) {

            // $create_result =
            //     $this->create_shopify_variants(
            //         $connection,
            //         $product_id,
            //         $create_variant_inputs
            //     );

            $variant_quantities = [];

foreach ($remaining_variants as $variant) {

    $variant_quantity = isset($variant['quantity'])
        ? (int) $variant['quantity']
        : 1;

    if ($variant_quantity < 0) {
        $variant_quantity = 0;
    }

    $variant_quantities[] = $variant_quantity;
}

$create_result =
    $this->create_shopify_variants(
        $connection,
        $product_id,
        $create_variant_inputs,
        $variant_quantities
    );


            if (!$create_result['success']) {

                return $create_result;
            }
        }
    }


    /*
     * ---------------------------------------------------------
     * 12. Return final product information
     * ---------------------------------------------------------
     */

    return [

        'success' => true,

        'product_id' =>
            $product_id,

        'product' =>
            $product,

        'message' =>
            'Shopify product created successfully.'
    ];
}

private function shopify_graphql_request_oldd(
    $connection,
    $query,
    $variables = []
) {

    $url = 'https://' .
        rtrim($connection->shop_domain, '/') .
        '/admin/api/' .
        $this->shopify_api_version .
        '/graphql.json';


    $headers = [

        'Content-Type: application/json',

        'X-Shopify-Access-Token' =>
            $connection->access_token
    ];


    $payload = [

        'query' => $query,

        'variables' => $variables
    ];


    $ch = curl_init($url);


    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS =>
            json_encode($payload),

        CURLOPT_HTTPHEADER => [

            'Content-Type: application/json',

            'X-Shopify-Access-Token: ' .
                $connection->access_token
        ],

        CURLOPT_TIMEOUT => 60,

        CURLOPT_CONNECTTIMEOUT => 15

    ]);


    $response = curl_exec($ch);

    $http_code =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

    $curl_error =
        curl_error($ch);


    curl_close($ch);


    if ($response === false) {

        return [

            'success' => false,

            'message' =>
                'Shopify API CURL error: ' .
                $curl_error,

            'http_code' =>
                $http_code
        ];
    }


    $decoded =
        json_decode(
            $response,
            true
        );


    if (
        json_last_error() !== JSON_ERROR_NONE
    ) {

        return [

            'success' => false,

            'message' =>
                'Invalid Shopify API response.',

            'http_code' =>
                $http_code,

            'raw_response' =>
                $response
        ];
    }


    if ($http_code >= 400) {

        return [

            'success' => false,

            'message' =>
                'Shopify API returned HTTP ' .
                $http_code,

            'http_code' =>
                $http_code,

            'response' =>
                $decoded
        ];
    }


    if (!empty($decoded['errors'])) {

        return [

            'success' => false,

            'message' =>
                'Shopify GraphQL error.',

            'errors' =>
                $decoded['errors'],

            'response' =>
                $decoded
        ];
    }


    return $decoded;
}

private function update_shopify_variant(
    $connection,
    $product_id,
    $variant_input
) {

    $mutation = <<<'GRAPHQL'
mutation ProductVariantsBulkUpdate(
    $productId: ID!,
    $variants: [ProductVariantsBulkInput!]!
) {

    productVariantsBulkUpdate(
        productId: $productId,
        variants: $variants
    ) {

        product {
            id
            title
        }

        productVariants {
            id
            title
            price
            compareAtPrice

            selectedOptions {
                name
                value
            }
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;


    $variables = [

        'productId' =>
            $product_id,

        'variants' => [

            $variant_input

        ]
    ];


    $result =
        $this->shopify_graphql_request(
            $connection,
            $mutation,
            $variables
        );


    if (
        empty(
            $result['data']
                ['productVariantsBulkUpdate']
        )
    ) {

        return [

            'success' => false,

            'message' =>
                'Shopify variant update failed.',

            'response' =>
                $result
        ];
    }


    $data =
        $result['data']
            ['productVariantsBulkUpdate'];


    if (!empty($data['userErrors'])) {

        $errors = [];


        foreach (
            $data['userErrors'] as $error
        ) {

            $field =
                !empty($error['field'])
                    ? implode(
                        '.',
                        $error['field']
                    )
                    : '';


            $message =
                $error['message'];


            $errors[] =
                $field
                    ? $field . ': ' . $message
                    : $message;
        }


        return [

            'success' => false,

            'message' =>
                implode(
                    "\n",
                    $errors
                ),

            'response' =>
                $result
        ];
    }


    return [

        'success' => true,

        'data' =>
            $data
    ];
}

private function create_shopify_variants(
    $connection,
    $product_id,
    $variant_inputs,
    $variant_quantities = []
) {
    $mutation = <<<'GRAPHQL'
mutation ProductVariantsBulkCreate(
    $productId: ID!,
    $variants: [ProductVariantsBulkInput!]!
) {
    productVariantsBulkCreate(
        productId: $productId,
        variants: $variants
    ) {
        productVariants {
            id
            title
            price
            compareAtPrice

            inventoryItem {
                id
            }

            selectedOptions {
                name
                value
            }
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;

    $variables = [
        'productId' => $product_id,
        'variants' => $variant_inputs
    ];

    $result = $this->shopify_graphql_request(
        $connection,
        $mutation,
        $variables
    );

    if (empty($result['data']['productVariantsBulkCreate'])) {

        return [
            'success' => false,
            'message' => 'Shopify variant creation returned no response.',
            'response' => $result
        ];
    }

    $bulk_create =
        $result['data']['productVariantsBulkCreate'];

    /*
     * Shopify user errors
     */
    if (!empty($bulk_create['userErrors'])) {

        $errors = [];

        foreach ($bulk_create['userErrors'] as $error) {

            $field = !empty($error['field'])
                ? implode('.', $error['field'])
                : '';

            $message = $error['message'];

            $errors[] = $field
                ? $field . ': ' . $message
                : $message;
        }

        return [
            'success' => false,
            'message' => implode("\n", $errors),
            'response' => $result
        ];
    }

    $created_variants =
        !empty($bulk_create['productVariants'])
            ? $bulk_create['productVariants']
            : [];

    /*
     * Set inventory for each created variant.
     *
     * Shopify returns the variants in the same order
     * as the bulk creation request.
     */
    foreach ($created_variants as $index => $created_variant) {

        if (
            empty(
                $created_variant['inventoryItem']['id']
            )
        ) {
            continue;
        }

        $inventory_item_id =
            $created_variant['inventoryItem']['id'];

        $quantity = isset($variant_quantities[$index])
            ? (int) $variant_quantities[$index]
            : 1;

        if ($quantity < 0) {
            $quantity = 0;
        }

        $inventory_result =
            $this->set_shopify_inventory_quantity(
                $connection,
                $inventory_item_id,
                $quantity
            );

        if (!$inventory_result['success']) {

            return [
                'success' => false,
                'message' =>
                    'Variant created, but inventory could not be set: ' .
                    $inventory_result['message'],
                'response' => $inventory_result
            ];
        }
    }

    return [
        'success' => true,
        'productVariants' => $created_variants,
        'response' => $result
    ];
}


private function set_shopify_inventory_quantity(
    $connection,
    $inventory_item_id,
    $quantity
) {
    $quantity = (int) $quantity;

    if ($quantity < 0) {
        $quantity = 0;
    }


    $tracking_result =
        $this->enable_shopify_inventory_tracking(
            $connection,
            $inventory_item_id
        );

    if (
        !isset($tracking_result['success']) ||
        !$tracking_result['success']
    ) {
        return [
            'success' => false,
            'message' =>
                'Unable to enable Shopify inventory tracking: ' .
                $tracking_result['message'],
            'response' => $tracking_result
        ];
    }
    /*
     * ---------------------------------------------------------
     * 1. Get Shopify locations
     * ---------------------------------------------------------
     */

    $location_query = <<<'GRAPHQL'
query {
    locations(first: 50) {
        nodes {
            id
            name
            isActive
            hasActiveInventory
        }
    }
}
GRAPHQL;

    $location_result =
        $this->shopify_graphql_request(
            $connection,
            $location_query
        );

    log_message(
        'error',
        'SHOPIFY LOCATIONS RESPONSE: ' .
        json_encode($location_result)
    );

    /*
     * ---------------------------------------------------------
     * 2. Check locations API response
     * ---------------------------------------------------------
     */

    if (
        isset($location_result['success']) &&
        $location_result['success'] === false
    ) {

        return [
            'success' => false,
            'message' =>
                isset($location_result['message'])
                    ? $location_result['message']
                    : 'Unable to retrieve Shopify locations.',
            'response' => $location_result
        ];
    }

    /*
     * ---------------------------------------------------------
     * 3. Extract locations
     * ---------------------------------------------------------
     */

    $locations = [];

    if (
        isset($location_result['data']['locations']['nodes']) &&
        is_array(
            $location_result['data']['locations']['nodes']
        )
    ) {

        $locations =
            $location_result['data']['locations']['nodes'];
    }

    if (empty($locations)) {

        return [
            'success' => false,
            'message' =>
                'Shopify returned no locations.',
            'response' => $location_result
        ];
    }

    /*
     * ---------------------------------------------------------
     * 4. Find "Shop location" first
     * ---------------------------------------------------------
     */

    $location_id   = null;
    $location_name = null;

    foreach ($locations as $location) {

        if (
            !empty($location['isActive']) &&
            isset($location['name']) &&
            $location['name'] === 'Shop location'
        ) {

            $location_id =
                $location['id'];

            $location_name =
                $location['name'];

            break;
        }
    }

    /*
     * ---------------------------------------------------------
     * 5. Fallback to first active location
     * ---------------------------------------------------------
     */

    if (empty($location_id)) {

        foreach ($locations as $location) {

            if (
                !empty($location['isActive'])
            ) {

                $location_id =
                    $location['id'];

                $location_name =
                    $location['name'];

                break;
            }
        }
    }

    /*
     * ---------------------------------------------------------
     * 6. No active location
     * ---------------------------------------------------------
     */

    if (empty($location_id)) {

        return [
            'success' => false,
            'message' =>
                'No active Shopify location found.',
            'locations' => $locations
        ];
    }

    /*
     * ---------------------------------------------------------
     * 7. Create idempotency key
     * ---------------------------------------------------------
     *
     * Shopify 2026-07 requires an idempotency key for
     * inventorySetQuantities.
     */

    $idempotency_key = sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );

    /*
     * ---------------------------------------------------------
     * 8. Inventory mutation
     * ---------------------------------------------------------
     */

    $mutation = <<<'GRAPHQL'
mutation InventorySet(
    $input: InventorySetQuantitiesInput!,
    $idempotencyKey: String!
) {
    inventorySetQuantities(
        input: $input
    ) @idempotent(key: $idempotencyKey) {

        inventoryAdjustmentGroup {
            createdAt
            reason

            changes {
                name
                delta
                quantityAfterChange
            }
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;

    /*
     * ---------------------------------------------------------
     * 9. Prepare variables
     * ---------------------------------------------------------
     */

    $variables = [
        'input' => [
            'name'   => 'available',
            'reason' => 'correction',

            /*
             * Optional reference for tracking.
             */
            'referenceDocumentUri' =>
                'gid://printadors/ShopifyInventorySync/' .
                uniqid(),

            'quantities' => [
                [
                    'inventoryItemId' =>
                        $inventory_item_id,

                    'locationId' =>
                        $location_id,

                    'quantity' =>
                        $quantity,

                    /*
                     * NULL means:
                     *
                     * "Do not compare against the
                     * current Shopify quantity."
                     *
                     * Shopify requires this field to
                     * be explicitly supplied.
                     */
                    'changeFromQuantity' => null
                ]
            ]
        ],

        'idempotencyKey' =>
            $idempotency_key
    ];

    log_message(
        'error',
        'SHOPIFY INVENTORY REQUEST: ' .
        json_encode($variables)
    );

    /*
     * ---------------------------------------------------------
     * 10. Send mutation
     * ---------------------------------------------------------
     */

    $result =
        $this->shopify_graphql_request(
            $connection,
            $mutation,
            $variables
        );

    log_message(
        'error',
        'SHOPIFY INVENTORY RESPONSE: ' .
        json_encode($result)
    );

    /*
     * ---------------------------------------------------------
     * 11. Check API-level failure
     * ---------------------------------------------------------
     */

    if (
        isset($result['success']) &&
        $result['success'] === false
    ) {

        return [
            'success' => false,
            'message' =>
                isset($result['message'])
                    ? $result['message']
                    : 'Shopify inventory request failed.',
            'response' => $result
        ];
    }

    /*
     * ---------------------------------------------------------
     * 12. Check mutation response
     * ---------------------------------------------------------
     */

    if (
        empty(
            $result['data']['inventorySetQuantities']
        )
    ) {

        return [
            'success' => false,
            'message' =>
                'Shopify inventorySetQuantities returned no response.',
            'response' => $result
        ];
    }

    $inventory_result =
        $result['data']['inventorySetQuantities'];

    /*
     * ---------------------------------------------------------
     * 13. Shopify user errors
     * ---------------------------------------------------------
     */

    if (!empty($inventory_result['userErrors'])) {

        $errors = [];

        foreach (
            $inventory_result['userErrors']
            as $error
        ) {

            $field =
                !empty($error['field'])
                    ? implode(
                        '.',
                        $error['field']
                    )
                    : '';

            $message =
                isset($error['message'])
                    ? $error['message']
                    : 'Unknown Shopify inventory error.';

            $errors[] =
                $field
                    ? $field . ': ' . $message
                    : $message;
        }

        return [
            'success' => false,
            'message' =>
                implode(
                    "\n",
                    $errors
                ),
            'response' => $result
        ];
    }

    /*
     * ---------------------------------------------------------
     * 14. Success
     * ---------------------------------------------------------
     */

    return [
        'success' => true,

        'message' =>
            'Shopify inventory quantity updated successfully.',

        'quantity' =>
            $quantity,

        'inventory_item_id' =>
            $inventory_item_id,

        'location_id' =>
            $location_id,

        'location_name' =>
            $location_name,

        'response' =>
            $result
    ];
}

private function create_shopify_variants_latest(
    $connection,
    $product_id,
    $variant_inputs
) {

    $mutation = <<<'GRAPHQL'
mutation ProductVariantsBulkCreate(
    $productId: ID!,
    $variants: [ProductVariantsBulkInput!]!
) {

    productVariantsBulkCreate(
        productId: $productId,
        variants: $variants
    ) {

        productVariants {
            id
            title
            price
            compareAtPrice

            selectedOptions {
                name
                value
            }
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;


    $variables = [

        'productId' =>
            $product_id,

        'variants' =>
            $variant_inputs
    ];


    $result =
        $this->shopify_graphql_request(
            $connection,
            $mutation,
            $variables
        );


    if (
        empty(
            $result['data']
                ['productVariantsBulkCreate']
        )
    ) {

        return [

            'success' => false,

            'message' =>
                'Shopify variant creation failed.',

            'response' =>
                $result
        ];
    }


    $data =
        $result['data']
            ['productVariantsBulkCreate'];


    if (!empty($data['userErrors'])) {

        $errors = [];


        foreach (
            $data['userErrors'] as $error
        ) {

            $field =
                !empty($error['field'])
                    ? implode(
                        '.',
                        $error['field']
                    )
                    : '';


            $message =
                $error['message'];


            $errors[] =
                $field
                    ? $field . ': ' . $message
                    : $message;
        }


        return [

            'success' => false,

            'message' =>
                implode(
                    "\n",
                    $errors
                ),

            'response' =>
                $result
        ];
    }


    return [

        'success' => true,

        'data' =>
            $data
    ];
}

    private function create_shopify_product_latest(
    $connection,
    $product_input,
    // $image_url = null,
    $image_urls = [],
    $design_name = '',
    $price = null,
    $compare_at_price = null,
    $variants = []
) {
    $query = <<<'GRAPHQL'
    mutation CreateProduct(
        $product: ProductCreateInput!,
        $media: [CreateMediaInput!]
    ) {
        productCreate(
            product: $product,
            media: $media
        ) {
            product {
                id
                title
                handle
                status

                variants(first: 1) {
                    nodes {
                        id
                        title
                        price
                    }
                }

                media(first: 50) {
                    nodes {
                        id
                        alt
                        mediaContentType
                        status
                    }
                }
            }

            userErrors {
                field
                message
            }  
        }
    }
    GRAPHQL;

    $variables = [
        'product' => $product_input
    ];

    // Add image if available
    // if (!empty($image_url)) {

    //     $variables['media'] = [
    //         [
    //             'originalSource'    => $image_url,
    //             'alt'               => $design_name,
    //             'mediaContentType'  => 'IMAGE'
    //         ]
    //     ];

    // }

    if (!empty($image_urls)) {

        $variables['media'] = [];

        foreach ($image_urls as $image_url) {

            if (empty($image_url)) {
                continue;
            }

            $variables['media'][] = [
                'originalSource'   => $image_url,
                'alt'              => $design_name,
                'mediaContentType' => 'IMAGE'
            ];
        }
    }


    $result = $this->shopify_graphql(
        $connection->shop_domain,
        $connection->access_token,
        $query,
        $variables
    );

    if (
        !isset($result['data']) ||
        !isset($result['data']['productCreate'])
    ) {
        return [
            'success' => false,
            'message' => 'Invalid response received from Shopify.'
        ];
    }

    $payload = $result['data']['productCreate'];

    /*
     * Shopify mutation-level errors
     */
    if (!empty($payload['userErrors'])) {

        $errors = [];

        foreach ($payload['userErrors'] as $error) {

            $field = '';

            if (
                isset($error['field']) &&
                is_array($error['field'])
            ) {
                $field = implode('.', $error['field']);
            }

            $message = isset($error['message'])
                ? $error['message']
                : '';

            $errors[] = implode(
                ': ',
                array_filter([
                    $field,
                    $message
                ])
            );
        }

        return [
            'success' => false,
            'message' => implode('; ', $errors)
        ];
    }

    if (empty($payload['product'])) {

        return [
            'success' => false,
            'message' => 'Shopify did not return a product.'
        ];
    }

    // start of newly added for price setup

    $product = $payload['product'];

/*
 * STEP 2:
 * Set price on Shopify's existing default variant
 */

if ($price !== null && $price !== '') {

    if (!is_numeric($price) || $price <= 0) {

        return [
            'success' => false,
            'message' => 'Invalid product price.',
            'product' => $product
        ];
    }

    /*
     * Get the variant that Shopify automatically
     * created with productCreate().
     */
    $variant_id = null;

    if (
        isset($product['variants']['nodes'][0]['id'])
    ) {
        $variant_id =
            $product['variants']['nodes'][0]['id'];
    }

    if (empty($variant_id)) {

        return [
            'success' => false,
            'message' => 'Shopify product was created, but the default variant was not found.',
            'product' => $product
        ];
    }

    $variant_result = $this->set_shopify_product_price(
        $connection,
        $product['id'],
        $variant_id,
        $price
    );

    if (!$variant_result['success']) {

        return [
            'success' => false,
            'message' => $variant_result['message'],
            'product' => $product
        ];
    }


    /*
             * Update the returned product's
             * variant price in our local response.
             */
            if (
                !empty(
                    $variant_result['variants']
                )
            ) {

                $product['variants']['nodes'] =
                    $variant_result['variants'];
            }

}

    // end of newly added for price setup

    return [
        'success' => true,
        'message' => 'Product, price and image created successfully.',
        'product' => $payload['product']
    ];
}

private function enable_shopify_inventory_tracking(
    $connection,
    $inventory_item_id
) {
    $mutation = <<<'GRAPHQL'
mutation InventoryItemUpdate(
    $id: ID!,
    $input: InventoryItemInput!
) {
    inventoryItemUpdate(
        id: $id,
        input: $input
    ) {
        inventoryItem {
            id
            tracked
        }

        userErrors {
            field
            message
        }
    }
}
GRAPHQL;

    $variables = [
        'id' => $inventory_item_id,
        'input' => [
            'tracked' => true
        ]
    ];

    $result = $this->shopify_graphql_request(
        $connection,
        $mutation,
        $variables
    );

    log_message(
        'error',
        'SHOPIFY INVENTORY TRACKING RESPONSE: ' .
        json_encode($result)
    );

    if (
        isset($result['success']) &&
        $result['success'] === false
    ) {
        return [
            'success' => false,
            'message' =>
                isset($result['message'])
                    ? $result['message']
                    : 'Unable to enable inventory tracking.',
            'response' => $result
        ];
    }

    if (
        empty($result['data']['inventoryItemUpdate'])
    ) {
        return [
            'success' => false,
            'message' =>
                'Shopify returned no inventory tracking response.',
            'response' => $result
        ];
    }

    $update =
        $result['data']['inventoryItemUpdate'];

    if (!empty($update['userErrors'])) {

        $errors = [];

        foreach ($update['userErrors'] as $error) {

            $field =
                !empty($error['field'])
                    ? implode('.', $error['field'])
                    : '';

            $message =
                isset($error['message'])
                    ? $error['message']
                    : 'Unknown Shopify inventory error.';

            $errors[] =
                $field
                    ? $field . ': ' . $message
                    : $message;
        }

        return [
            'success' => false,
            'message' => implode("\n", $errors),
            'response' => $result
        ];
    }

    return [
        'success' => true,
        'tracked' =>
            isset($update['inventoryItem']['tracked'])
                ? $update['inventoryItem']['tracked']
                : true,
        'response' => $result
    ];
}

private function set_shopify_product_price(
        $connection,
        $product_id,
        $variant_id,
        $price
    ) {

        /*
         * IMPORTANT:
         *
         * We are updating the variant created by
         * productCreate().
         *
         * Therefore we MUST use:
         *
         * productVariantsBulkUpdate
         *
         * NOT:
         *
         * productVariantsBulkCreate
         */
        $query = <<<'GRAPHQL'
        mutation ProductVariantsBulkUpdate(
            $productId: ID!,
            $variants: [ProductVariantsBulkInput!]!
        ) {
            productVariantsBulkUpdate(
                productId: $productId,
                variants: $variants
            ) {
                product {
                    id
                    title
                }

                productVariants {
                    id
                    title
                    price
                }

                userErrors {
                    field
                    message
                }
            }
        }
        GRAPHQL;

        /*
         * Existing variant ID is required
         * because we are updating it.
         */
        $variables = [

            'productId' =>
                $product_id,

            'variants' => [
                [
                    'id' =>
                        $variant_id,

                    'price' =>
                        number_format(
                            (float)$price,
                            2,
                            '.',
                            ''
                        )
                ]
            ]
        ];

        /*
         * Send GraphQL request
         */
        $result =
            $this->shopify_graphql(
                $connection->shop_domain,
                $connection->access_token,
                $query,
                $variables
            );

        /*
         * Validate response
         */
        if (
            !isset($result['data']) ||
            !isset(
                $result['data']
                    ['productVariantsBulkUpdate']
            )
        ) {

            return [
                'success' =>
                    false,

                'message' =>
                    'Invalid response received while updating product price.'
            ];
        }

        $payload =
            $result['data']
                ['productVariantsBulkUpdate'];

        /*
         * Shopify user errors
         */
        if (!empty($payload['userErrors'])) {

            $errors = [];

            foreach (
                $payload['userErrors']
                as $error
            ) {

                $field = '';

                if (
                    isset($error['field']) &&
                    is_array($error['field'])
                ) {

                    $field =
                        implode(
                            '.',
                            $error['field']
                        );
                }

                $message =
                    isset($error['message'])
                        ? $error['message']
                        : '';

                $errors[] =
                    implode(
                        ': ',
                        array_filter([
                            $field,
                            $message
                        ])
                    );
            }

            return [
                'success' =>
                    false,

                'message' =>
                    implode(
                        '; ',
                        $errors
                    )
            ];
        }

        /*
         * Success
         */
        return [
            'success' =>
                true,

            'message' =>
                'Product price updated successfully.',

            'variants' =>
                isset(
                    $payload['productVariants']
                )
                    ? $payload['productVariants']
                    : []
        ];
    }

private function set_shopify_product_price_old(
    $connection,
    $product_id,
    $variant_id,
    $price
) {
    $query = <<<'GRAPHQL'
    mutation ProductVariantsBulkCreate(
        $productId: ID!,
        $variants: [ProductVariantsBulkInput!]!
    ) {
        productVariantsBulkCreate(
            productId: $productId,
            variants: $variants
        ) {
            product {
                id
                title
            }

            productVariants {
                id
                title
                price
            }

            userErrors {
                field
                message
            }
        }
    }
    GRAPHQL;

    $variables = [
        'productId' => $product_id,
        'variants' => [
            [
                'id'    => $variant_id,
                'price' => (string) $price
            ]
        ]
    ];

    $result = $this->shopify_graphql(
        $connection->shop_domain,
        $connection->access_token,
        $query,
        $variables
    );

    if (
        !isset($result['data']) ||
        !isset($result['data']['productVariantsBulkCreate'])
    ) {
        return [
            'success' => false,
            'message' => 'Invalid response received while setting product price.'
        ];
    }

    $payload = $result['data']['productVariantsBulkCreate'];

    if (!empty($payload['userErrors'])) {

        $errors = [];

        foreach ($payload['userErrors'] as $error) {

            $field = '';

            if (
                isset($error['field']) &&
                is_array($error['field'])
            ) {
                $field = implode('.', $error['field']);
            }

            $message = isset($error['message'])
                ? $error['message']
                : '';

            $errors[] = implode(
                ': ',
                array_filter([
                    $field,
                    $message
                ])
            );
        }

        return [
            'success' => false,
            'message' => implode('; ', $errors)
        ];
    }

    return [
        'success' => true,
        'message' => 'Product price created successfully.',
        'variants' => isset($payload['productVariants'])
            ? $payload['productVariants']
            : []
    ];
}

    private function create_shopify_product_worked(
        $connection,
        $product_input
    ) {
        $query = <<<'GRAPHQL'
        mutation CreateProduct($product: ProductCreateInput!) {
            productCreate(product: $product) {
                product {
                    id
                    title
                    handle
                    status
                }
                userErrors {
                    field
                    message
                }
            }
        }
    GRAPHQL;

        $result = $this->shopify_graphql(
            $connection->shop_domain,
            $connection->access_token,
            $query,
            [
                'product' => $product_input
            ]
        );

        // Debug only
        echo "<pre>";
        print_r($result);
        echo "</pre>";

        /*
         * 1. Check GraphQL/API errors
         */
        if (!empty($result['errors'])) {

            $messages = [];

            foreach ($result['errors'] as $error) {
                if (isset($error['message'])) {
                    $messages[] = $error['message'];
                }
            }

            return [
                'success' => false,
                'message' => !empty($messages)
                    ? implode('; ', $messages)
                    : 'Shopify GraphQL request failed.'
            ];
        }

        /*
         * 2. Make sure productCreate exists
         */
        if (
            !isset($result['data']) ||
            !isset($result['data']['productCreate'])
        ) {
            return [
                'success' => false,
                'message' => 'Invalid response received from Shopify.'
            ];
        }

        $payload = $result['data']['productCreate'];

        /*
         * 3. Check Shopify userErrors
         */
        if (!empty($payload['userErrors'])) {

            $errors = [];

            foreach ($payload['userErrors'] as $error) {

                $field = '';

                if (
                    isset($error['field']) &&
                    is_array($error['field'])
                ) {
                    $field = implode('.', $error['field']);
                }

                $message = isset($error['message'])
                    ? $error['message']
                    : '';

                $errors[] = implode(
                    ': ',
                    array_filter([
                        $field,
                        $message
                    ])
                );
            }

            return [
                'success' => false,
                'message' => implode('; ', $errors)
            ];
        }

        /*
         * 4. Check whether Shopify returned the product
         */
        if (empty($payload['product'])) {

            return [
                'success' => false,
                'message' => 'Shopify did not return a product.'
            ];
        }

        /*
         * 5. Success
         */
        return [
            'success' => true,
            'message' => 'Product created successfully.',
            'product' => $payload['product']
        ];
    }

        private function create_shopify_product_old(
            $connection,
            $product_input
        ) {
            $query = <<<'GRAPHQL'
    mutation CreateProduct($product: ProductCreateInput!) {
        productCreate(product: $product) {
            product {
                id
                title
                handle
                status
            }
            userErrors {
                field
                message
            }
        }
    }
    GRAPHQL;

            // $result = $this->shopify_graphql(
            //     $connection,
            //     $query,
            //     [
            //         'product' => $product_input
            //     ]
            // );

            $result = $this->shopify_graphql(
                $connection->shop_domain,
                $connection->access_token,
                $query,
                [
                    'product' => $product_input
                ]
            );

            echo "<pre>";
            print_r($result);
            echo "</pre>";

            if (!$result['success']) {
                return $result;
            }

            $payload =
                $result['data']['productCreate'];

            if (!empty($payload['userErrors'])) {
                $errors = [];

                foreach ($payload['userErrors'] as $error) {
                    $errors[] = implode(
                        ': ',
                        array_filter([
                            isset($error['field'])
                                ? implode('.', $error['field'])
                                : '',
                            $error['message']
                        ])
                    );
                }

                return [
                    'success' => false,
                    'message' => implode('; ', $errors)
                ];
            }

            if (empty($payload['product'])) {
                return [
                    'success' => false,
                    'message' => 'Shopify did not return a product.'
                ];
            }

            return [
                'success' => true,
                'product' => $payload['product']
            ];
        }

    /*
    |--------------------------------------------------------------------------
    | 7. Shopify GraphQL request
    |--------------------------------------------------------------------------
    */

   private function shopify_graphql($shop, $access_token, $query, $variables = null)
{
    $api_version = $this->config->item('shopify_api_version');

    $url = "https://" . $shop .
           "/admin/api/" . $api_version .
           "/graphql.json";

    $body = [
        'query' => $query
    ];

    // Only add variables when actually provided
    if ($variables !== null) {
        $body['variables'] = $variables;
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-Shopify-Access-Token: ' . $access_token
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);

    $curl_error = curl_error($ch);
    $curl_errno = curl_errno($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        throw new Exception(
            'Shopify CURL error (' .
            $curl_errno . '): ' .
            $curl_error
        );
    }

    log_message(
        'error',
        'SHOPIFY API RESPONSE | HTTP=' .
        $http_code .
        ' | RESPONSE=' .
        $response
    );

    if ($http_code < 200 || $http_code >= 300) {
        throw new Exception(
            'Shopify API HTTP ' .
            $http_code .
            ': ' .
            $response
        );
    }

    $decoded = json_decode($response, true);

    if ($decoded === null) {
        throw new Exception(
            'Invalid Shopify JSON response: ' .
            $response
        );
    }

    if (isset($decoded['errors'])) {
        throw new Exception(
            'Shopify GraphQL errors: ' .
            json_encode($decoded['errors'])
        );
    }

    return $decoded;
}



    private function shopify_graphql_old(
        $connection,
        $query,
        $variables = []
    ) {
        $url =
            'https://' .
            $connection->shop_domain .
            '/admin/api/' .
            $this->shopify_api_version .
            '/graphql.json';

        $body = json_encode([
            'query'     => $query,
            'variables' => $variables
        ]);

        $response = $this->curl_request(
            $url,
            'POST',
            $body,
            [
                'Content-Type: application/json',
                'X-Shopify-Access-Token: ' .
                    $connection->access_token
            ]
        );

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => 'Shopify API request failed.'
            ];
        }

        $result = json_decode($response['body'], true);

        if (!empty($result['errors'])) {
            return [
                'success' => false,
                'message' => json_encode($result['errors'])
            ];
        }

        if (!isset($result['data'])) {
            return [
                'success' => false,
                'message' => 'Invalid Shopify API response.'
            ];
        }

        return [
            'success' => true,
            'data'    => $result['data']
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 8. cURL helper
    |--------------------------------------------------------------------------
    */

    private function curl_request(
        $url,
        $method = 'GET',
        $body = null,
        $headers = []
    ) {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $response_body = curl_exec($ch);

        $curl_error = curl_error($ch);

        $http_code = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        curl_close($ch);

        if ($curl_error) {
            log_message(
                'error',
                'Shopify cURL error: ' . $curl_error
            );

            return [
                'success' => false,
                'body'    => '',
                'http_code' => $http_code
            ];
        }

        return [
            'success'   => ($http_code >= 200 && $http_code < 300),
            'body'      => $response_body,
            'http_code' => $http_code
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 9. Validate Shopify HMAC
    |--------------------------------------------------------------------------
    */

    private function verify_shopify_hmac($params)
    {
        if (empty($params['hmac'])) {
            return false;
        }

        $hmac = $params['hmac'];

        unset($params['hmac']);
        unset($params['signature']);

        ksort($params);

        $message = http_build_query(
            $params,
            '',
            '&',
            PHP_QUERY_RFC3986
        );

        $calculated = hash_hmac(
            'sha256',
            $message,
            $this->config->item('shopify_client_secret')
        );

        return hash_equals($calculated, $hmac);
    }

    /*
    |--------------------------------------------------------------------------
    | 10. Normalize Shopify domain
    |--------------------------------------------------------------------------
    */

    private function normalize_shop_domain($shop)
    {
        $shop = strtolower(trim($shop));

        $shop = preg_replace(
            '#^https?://#',
            '',
            $shop
        );

        $shop = rtrim($shop, '/');

        if (substr($shop, -14) !== '.myshopify.com') {
            $shop .= '.myshopify.com';
        }

        return $shop;
    }

    /*
    |--------------------------------------------------------------------------
    | 11. Validate domain
    |--------------------------------------------------------------------------
    */

    private function is_valid_shop_domain($shop)
    {
        return preg_match(
            '/^[a-z0-9][a-z0-9\-]*\.myshopify\.com$/',
            $shop
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 12. JSON response
    |--------------------------------------------------------------------------
    */

    private function json_response($data, $status = 200)
    {
        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}