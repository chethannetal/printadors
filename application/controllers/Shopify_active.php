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
        $user_id = $this->aauth->get_user_id();

        if (empty($user_id)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Please login first.'
            ], 401);
        }

        $design_id = $this->input->post('design_id');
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
            $price
        );

        if (!$result['success']) {
            return $this->json_response([
                'status'  => false,
                'message' => $result['message']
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
        redirect("$redirect_url");
    }

    /*
    |--------------------------------------------------------------------------
    | 6. Shopify productCreate mutation
    |--------------------------------------------------------------------------
    */

    private function create_shopify_product(
    $connection,
    $product_input,
    // $image_url = null,
    $image_urls = [],
    $design_name = '',
    $price = null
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