<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class ShopifyController extends Controller
{

    public function GetAllProduct(): void
    {
        $client = new Client([
            'base_uri' => "https://vtbm1v-q1.myshopify.com/admin/api/2025-07/"
        ]);

        try {

            $response = $client->get('products.json', [
            'headers' => [
                'X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN'),  
                'Content-Type' => 'application/json'
            ]
        ]);


            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $responseBody = json_decode($body->__toString(), true);

            // dd($responseBody);
            if ($statusCode == 200) {

                $products = $responseBody["products"];

                foreach ($products as $product) {
                    $sku = $this->findskuProduct($product);
                    if ($sku) {
                        $sku = $this->updateProduct($product->id, $product);
                    } else {
                        $this->createProductSass($product);
                    }
                }
                // $this->product = [
                //     "id" => $product['id'],
                //     "title" => $product['title'],
                //     "body_html" => $product['body_html']
                // ];

            } else {

                $this->addError("API", 'Failed to update product: ' . $statusCode);
            }
        } catch (GuzzleHttp\Exception\ClientException $e) {
            echo 'Client error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\ServerException $e) {
            echo 'Server error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\RequestException $e) {
            echo 'Request error: ' . $e->getMessage();
        }
    }

    public function createProductSass($product)
    {

        // dd($product['variants'][0]['sku']);

        $client = new Client([
            'base_uri' => "https://box.saasintegrator.ai/api/"
        ]);

        $product =
            [
                "sku" => $product['variants'][0]['sku'],
                "name" => $product['title'],
                "slug" => $product['variants'][0]['barcode'],
                "description" => $product['title'],
                "is_active" => true,
                "price" => $product['variants'][0]['price'],
                "category_id" => 1,
            ];

        //  dd($product);

        try {

            $response = $client->post('products', [
                "headers" => [
                    "Authorization" => 'Bearer ' . 'CbdrXfVLAruEFeAbib0PN9E09ssKtK',
                    "Accept" => "application/json",
                    'Content-Type: application/json'
                ],
                'json' => $product,
            ]);

            // dd('response',$response);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $responseBody = json_decode($body->__toString(), true);

            // dd($responseBody);
            if ($statusCode == 200) {

                $products = $responseBody["products"];

                // $this->product = [
                //     "id" => $product['id'],
                //     "title" => $product['title'],
                //     "body_html" => $product['body_html']
                // ];

            } else {

                // $this->addError("API", 'Failed to update product: ' . $statusCode);

            }
        } catch (GuzzleHttp\Exception\ClientException $e) {
            echo 'Client error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\ServerException $e) {
            echo 'Server error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\RequestException $e) {
            echo 'Request error: ' . $e->getMessage();
        }
    }

    public function updateProduct($id, $data)
    {

        $client = new Client([
            'base_uri' => "https://box.saasintegrator.ai/api/" // commented out the shop id
        ]);

        $id = $request->id;

        try {
            $response = $client->get('products/{$id}', [
                "headers" => [
                    "Authorization" => 'Bearer ' . 'CbdrXfVLAruEFeAbib0PN9E09ssKtK',
                    "Accept" => "application/json"
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $responseBody = json_decode($body->__toString(), true);

            // dd($responseBody);
            if ($statusCode == 200) {

                $products = $responseBody["products"];

                // $this->product = [
                //     "id" => $product['id'],
                //     "title" => $product['title'],
                //     "body_html" => $product['body_html']
                // ];

            } else {

                $this->addError("API", 'Failed to update product: ' . $statusCode);
            }
        } catch (GuzzleHttp\Exception\ClientException $e) {
            echo 'Client error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\ServerException $e) {
            echo 'Server error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\RequestException $e) {
            echo 'Request error: ' . $e->getMessage();
        }
    }

    public function deleteProduct($id)
    {

        // $id = 154;
        // Initialize Guzzle client
        $client = new Client([
            'base_uri' => "https://box.saasintegrator.ai/api/"
        ]);

        try {
            // Send DELETE request to remove the product
            $response = $client->delete("products/{$id}", [
                "headers" => [
                    "Authorization" => 'Bearer ' . $this->saasApiToken,
                    "Accept" => "application/json"
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $responseBody = json_decode($body->__toString(), true);

            if ($statusCode == 200) {
                // Product successfully deleted
                return response()->json([
                    'message' => 'Product deleted successfully',
                    'data' => $responseBody
                ], 200);
            } else {
                // Handle failure response
                return response()->json([
                    'message' => 'Failed to delete product',
                    'status_code' => $statusCode,
                    'error' => $responseBody
                ], $statusCode);
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json([
                'message' => 'Error deleting product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function findskuProduct($product)
    {

        $client = new Client([
            'base_uri' => "https://box.saasintegrator.ai/api/"
        ]);

        try {
            $response = $client->get("products/{$product->id}", [
                "headers" => [
                    "Authorization" => 'Bearer ' . 'CbdrXfVLAruEFeAbib0PN9E09ssKtK',
                    "Accept" => "application/json"
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $responseBody = json_decode($body->__toString(), true);

            if ($statusCode == 200) {
                return $responseBody['products'];  // If the product exists
            } else {
                return false;  // If the product doesn't exist
            }
        } catch (GuzzleHttp\Exception\ClientException $e) {
            echo 'Client error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\ServerException $e) {
            echo 'Server error: ' . $e->getMessage();
        } catch (GuzzleHttp\Exception\RequestException $e) {
            echo 'Request error: ' . $e->getMessage();
        }

        return false;
    }
}
