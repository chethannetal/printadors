<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shopify extends CI_Controller
{
    private $api_token;

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->model('CommonModel');

        $this->api_token = getenv('SHOPIFY_API_TOKEN');
    }

    /**
     * Authenticate REST API request.
     */
    private function authenticate()
    {
        $headers = $this->input->request_headers();

        $authorization = '';

        if (isset($headers['Authorization'])) {
            $authorization = $headers['Authorization'];
        } elseif (isset($headers['authorization'])) {
            $authorization = $headers['authorization'];
        }

        if (empty($authorization)) {
            $this->json_response([
                'success' => false,
                'message' => 'Authorization header is required'
            ], 401);
        }

        if (!preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)) {
            $this->json_response([
                'success' => false,
                'message' => 'Invalid authorization format'
            ], 401);
        }

        $token = trim($matches[1]);

        $client = $this->db
            ->where('status', 1)
            ->get('api_clients')
            ->row();

        if (!$client || !password_verify($token, $client->api_token_hash)) {
            $this->json_response([
                'success' => false,
                'message' => 'Invalid API token'
            ], 401);
        }

        return true;
    }

    /**
     * Get print file information.
     *
     * GET:
     * /api/shopify/file-info/123
     */
    public function file_info($file_id)
    {
        $this->authenticate();

        $file = $this->db
            ->where('id', $file_id)
            ->get('print_design_file')
            ->row();

        if (!$file) {
            $this->json_response([
                'success' => false,
                'message' => 'File not found'
            ], 404);
        }

        $this->json_response([
            'success' => true,
            'data' => [
                'id' => $file->id,
                'order_id' => $file->order_id,
                'description' => $file->description,
                'file_url' => $this->generate_shopify_file_url($file->id),
                'expires_at' => $file->shopify_token_expires_at
            ]
        ]);
    }

    public function order_files($order_id)
    {
        $this->authenticate();

        $files = $this->db
            // ->where('order_id', $order_id)
            ->order_by('id', 'ASC')
            ->get('print_design_file')
            ->result();

        $result = [];

        foreach ($files as $file) {

            // Generate secure token
            $token = bin2hex(random_bytes(32));

            // Token valid for 24 hours
            $expires = date(
                'Y-m-d H:i:s',
                time() + (24 * 60 * 60)
            );

            // Save token hash
            $this->db
                ->where('id', $file->id)
                ->update('print_design_file', [
                    'shopify_file_token' =>
                        hash('sha256', $token),

                    'shopify_token_expires_at' =>
                        $expires
                ]);

            // Generate secure download URL
            $file_url = base_url(
                'api/shopify/download/' .
                $file->id .
                '?token=' .
                urlencode($token)
            );

            $result[] = [
                'id' => (int) $file->id,
                'order_id' => (int) $file->order_id,
                'path' => $file->path,
                'description' => $file->description,
                'file_url' => $file_url,
                'expires_at' => $expires
            ];
        }

        // IMPORTANT:
        // Use echo instead of $this->output while testing.
        header('Content-Type: application/json');

        echo json_encode([
            'success' => true,
            'order_id' => (int) $order_id,
            'total_files' => count($result),
            'files' => $result
        ]);

        exit;
    }

    /**
     * Generate secure Shopify file URL.
     */
    private function generate_shopify_file_url($file_id)
    {
        $token = bin2hex(random_bytes(32));

        // URL valid for 24 hours
        $expires = date(
            'Y-m-d H:i:s',
            time() + (24 * 60 * 60)
        );

        $this->db
            ->where('id', $file_id)
            ->update('print_design_file', [
                'shopify_file_token' => hash('sha256', $token),
                'shopify_token_expires_at' => $expires
            ]);

        return base_url(
            'api/shopify/download/' .
            $file_id .
            '?token=' . urlencode($token)
        );
    }

    /**
     * Download file.
     *
     * This endpoint does NOT require Bearer authentication.
     *
     * Shopify uses the signed token in the URL.
     */
    public function download($file_id)
    {
        $token = $this->input->get('token');

        if (empty($token)) {
            $this->json_response([
                'success' => false,
                'message' => 'Token is required'
            ], 401);
        }

        $file = $this->db
            ->where('id', $file_id)
            ->get('print_design_file')
            ->row();

        if (!$file) {
            $this->json_response([
                'success' => false,
                'message' => 'File not found'
            ], 404);
        }

        if (empty($file->shopify_file_token)) {
            $this->json_response([
                'success' => false,
                'message' => 'Shopify file token not found'
            ], 403);
        }

        if (
            empty($file->shopify_token_expires_at) ||
            strtotime($file->shopify_token_expires_at) < time()
        ) {
            $this->json_response([
                'success' => false,
                'message' => 'File URL has expired'
            ], 403);
        }

        $token_hash = hash('sha256', $token);

        if (!hash_equals(
            $file->shopify_file_token,
            $token_hash
        )) {
            $this->json_response([
                'success' => false,
                'message' => 'Invalid file token'
            ], 403);
        }

        $file_path = FCPATH . ltrim($file->path, '/');

        if (!file_exists($file_path)) {
            $this->json_response([
                'success' => false,
                'message' => 'Physical file not found',
                'file_path' => $file_path
            ], 404);
        }

        $mime = mime_content_type($file_path);

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file_path));

        header(
            'Content-Disposition: inline; filename="' .
            basename($file_path) .
            '"'
        );

        header('Cache-Control: private, max-age=3600');

        readfile($file_path);
        exit;
    }

    /**
     * JSON response helper.
     */
    private function json_response($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));

        exit;
    }

    public function create_shopify_api_client()
    {
        $token = 'printdor_shopify_02_09';

        $hash = password_hash($token, PASSWORD_DEFAULT);

        $data = [
            'client_name'     => 'Shopify Integration',
            'api_token_hash'  => $hash,
            'status'          => 1,
            'created_at'      => date('Y-m-d H:i:s')
        ];

        $this->db->insert('api_clients', $data);

        echo '<pre>';
        echo "API Token:\n";
        echo $token . "\n\n";

        echo "Hash:\n";
        echo $hash . "\n\n";

        echo "Inserted ID: ";
        echo $this->db->insert_id();
    }

//     public function add_order_to_shopify($order_id)
// {
//     $files = $this->db
//         ->where('order_id', $order_id)
//         ->get('print_design_file')
//         ->result();

//     print_r($files);
//     $this->output
//         ->set_content_type('application/json')
//         ->set_output(json_encode([
//             'success' => true,
//             'order_id' => $order_id,
//             'file_count' => count($files),
//             'files' => $files
//         ]));

//     exit;
// }

    public function add_order_to_shopify($order_id)
    {
        $this->load->library('Shopify_api');

        /*
         * Get all files for this order
         */
        $files = $this->db
            ->where('order_id', $order_id)
            // ->where('attachment_link', '')
            ->order_by('id', 'ASC')
            ->get('print_design_file')
            ->result();


        // print_r($files);
        // die;

        

        if (empty($files)) {
            $this->json_response([
                'success' => false,
                'message' => 'No print files found for this order'
            ], 404);
        }
        // echo 1;
        // die;

        /*
         * Product title.
         *
         * You can replace this with your actual order name.
         */
        $order = $this->db
            ->where('id', $order_id)
            ->get('orders')
            ->row();

        

        $product_title = !empty($order->order_name)
            ? $order->order_name
            : 'Printadors Order #' . $order_id;

        /*
         * Create image media array
         */
        $media = [];
        // print_r($files);
        // die;

        foreach ($files as $file) {

            /*
             * IMPORTANT:
             * shopify_file_url must return the actual image.
             */
            $image_url = $file->path;

            if (empty($image_url)) {
                continue;
            }

            $media[] = [
                'originalSource' => $image_url,
                'mediaContentType' => 'IMAGE',
                'alt' => !empty($file->description)
                    ? $file->description
                    : $product_title
            ];
        }



        if (empty($media)) {
            $this->json_response([
                'success' => false,
                'message' => 'No valid image URLs found'
            ], 400);
        }
        // echo 1;
        // die;


        /*
         * Shopify GraphQL mutation
         *
         * Creates the product AND attaches images.
         */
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

                media(first: 20) {
                    nodes {
                        id
                        alt
                        mediaContentType
                        status

                        ... on MediaImage {
                            image {
                                url
                            }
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

        $variables = [
            'product' => [
                'title' => $product_title,
                'descriptionHtml' =>
                    '<p>Created from Printadors order #' .
                    $order_id .
                    '</p>',
                'vendor' => 'Printadors',
                'productType' => 'Custom Product',
                'status' => 'ACTIVE'
            ],

            'media' => $media
        ];

        /*
         * Call Shopify
         */
        $response = $this->shopify_api->graphql(
            $query,
            $variables
        );

        /*
         * Check HTTP/API errors
         */
        if (!$response['success']) {

            $this->json_response([
                'success' => false,
                'message' => 'Shopify API request failed',
                'response' => $response
            ], 500);
        }

        /*
         * Shopify GraphQL response
         */
        $shopify_data =
            $response['data']['data']['productCreate']
            ?? null;

        if (!$shopify_data) {

            $this->json_response([
                'success' => false,
                'message' => 'Invalid Shopify response',
                'response' => $response
            ], 500);
        }

        /*
         * Check Shopify user errors
         */
        if (!empty($shopify_data['userErrors'])) {

            $this->json_response([
                'success' => false,
                'message' => 'Shopify product creation failed',
                'errors' => $shopify_data['userErrors']
            ], 400);
        }

        /*
         * Shopify product
         */
        $product = $shopify_data['product'];

        $shopify_product_id = $product['id'];

        /*
         * Save Shopify product ID against order
         */

        // Save Printadors order ID + Shopify product ID
        $this->db->insert('shopify_products', [
            'order_id' => $order_id,
            'shopify_product_id' => $shopify_product_id,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        /*
         * Return result
         */
        $this->json_response([
            'success' => true,
            'message' => 'Product created successfully in Shopify',
            'order_id' => $order_id,
            'shopify_product_id' => $shopify_product_id,
            'product' => $product
        ]);
    }
}