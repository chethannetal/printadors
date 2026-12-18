<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shopify_api
{
    private $shop;
    private $access_token;

    public function __construct()
    {
        $this->shop = "printadors.shopify.com";
        $this->access_token = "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";
    }

    public function graphql($query, $variables = [])
    {
        $url = 'https://' . $this->shop .
               '/admin/api/2026-07/graphql.json';

        $payload = [
            'query' => $query,
            'variables' => $variables
        ];

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-Shopify-Access-Token: ' . $this->access_token
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 60
        ]);

        $response = curl_exec($ch);

        $http_code = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $curl_error = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            return [
                'success' => false,
                'http_code' => $http_code,
                'message' => $curl_error
            ];
        }

        $data = json_decode($response, true);

        return [
            'success' => ($http_code >= 200 && $http_code < 300),
            'http_code' => $http_code,
            'data' => $data
        ];
    }
}