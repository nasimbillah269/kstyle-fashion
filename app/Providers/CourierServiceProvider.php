<?php

namespace App\Providers;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Models\General;
use Http;

class CourierServiceProvider
{

    
    public function getStores($provider){
        
        $provider = strtolower($provider);
        switch ($provider) {
            
            case 'pathao':
                $stores =[];
                //Send API
                $uri     = "https://api-hermes.pathao.com/aladdin/api/v1/stores";
                $method  = "GET";
                $accessToken = $this->authenticate('pathao');
                $headers = [
                    "Content-Type" => "application/json",
                    "Authorization" => "Bearer " . $accessToken
                ];
                $body = [];
                $type = 'json';

                $stores = $this->send($method,$uri, $headers, $body);
                //Send API end
                return $stores;

            case 'steadfast':
                $stores =[];
                
                return $stores;

            case 'redx':
                
                $stores =[];
                
                //Send API
                $uri     = "https://sandbox.redx.com.bd/v1.0.0-beta/pickup/stores";
                // $uri     = "https://openapi.redx.com.bd/v1.0.0-beta/pickup/stores";
                $method  = "GET";
                $accessToken = $this->authenticate('redx');
                $headers = [
                    "Accept"       => "application/json",
                    "Content-Type" => "application/json",
                    "API-ACCESS-TOKEN" => "Bearer " . $accessToken
                ];
                $body = [];
                $type = 'json';

                $stores = $this->send($method,$uri, $headers, $body);
                //Send API end
                return $stores;

            case 'carrybee':
                $stores =[];
                
                //Send API
                $uri     = "https://developers.carrybee.com/api/stores";
                $method  = "GET";
                $accessToken = $this->authenticate('carrybee');
                $headers = [
                    'Content-Type' => 'application/json; charset=UTF-8',
                    "Authorization" => "Bearer " . $accessToken
                ];
                $body = [];
                $type = 'json';

                $stores = $this->send($method,$uri, $headers, $body);
                //Send API end
                
                return $stores;

            default:
                $stores =[];
                
                return $stores;
        }
    }
    
    
    public function getAreas($provider){
        $provider = strtolower($provider);
        $areas=null;
        if($provider=='redx'){
            $uri     = "https://sandbox.redx.com.bd/v1.0.0-beta/areas";
            $method  = "GET";
            $accessToken = $this->authenticate('redx');
            $headers = [
                "Accept"       => "application/json",
                "Content-Type" => "application/json",
                "API-ACCESS-TOKEN" => "Bearer " . $accessToken
            ];
            $body = [];
            $type = 'json';

            $areas = $this->send($method,$uri, $headers, $body);
            
        }elseif($provider=='carrybee'){
            $uri     = "https://developers.carrybee.com/api/city-list";
            $method  = "GET";
            $accessToken = $this->authenticate('carrybee');
            $headers = [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Authorization' => "Bearer {$accessToken}",
            ];
            $body = [];
            $type = 'json';

            $areas = $this->send($method,$uri, $headers, $body);

        }
        return $areas;
    }
    
    public function getCity($provider,$cityId){
        $provider = strtolower($provider);
        $areas=null;
        if($provider=='carrybee'){
            $uri     = "https://developers.carrybee.com/api/cities/{$cityId}/zones";
            $method  = "GET";
            $accessToken = $this->authenticate('carrybee');
            $headers = [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Authorization' => "Bearer {$accessToken}",
            ];
            $body = [];
            $type = 'json';

            $areas = $this->send($method,$uri, $headers, $body);
        }
        return $areas;
    }
    
    public function createOrder($order,$provider){
        
        $provider = strtolower($provider);

        switch ($provider) {

            case 'pathao':
                return $this->sendToPathao($order);

            case 'steadfast':
                return $this->sendToSteadfast($order);

            case 'redx':
                return $this->sendToRedx($order);

            case 'carrybee':
                return $this->sendToCarrybee($order);

            default:
                return [
                    'status' => 'error',
                    'message' => "Unknown courier provider: {$provider}"
                ];
        }
    }
    
    
    protected function sendToPathao($order){
        
        $accessToken = $this->authenticate('pathao');
    
        $method = 'POST';
        $uri = "https://api-hermes.pathao.com/aladdin/api/v1/orders";
    
        $headers = [
            'Authorization' => "Bearer {$accessToken}",
            'Content-Type'  => 'application/json',
        ];

        $body = [
            'store_id'            => $order->pickup_store_id,
            'merchant_order_id'   => (string) ($order->invoice ?? $order->id),
            'recipient_name'      => $order->name,
            'recipient_phone'     => $order->mobile,
            'recipient_address'   => $order->fullAddress(),
            // 'recipient_city'      => $order->courier_city,
            // 'recipient_zone'      => $order->courier_zone,
            'delivery_type'       => 48, // 48 = Pathao standard code
            'item_type'           => 2,  // 2 = parcel
            'item_quantity'       => $order->items->sum('quantity'),
            'item_weight'         => 0.5,
            'item_description'    => $order->items->pluck('product_name')->join(', '),
            'amount_to_collect'   => (float) $order->due_amount,
            'special_instruction' => $order->delivered_msg ?? '',
        ];
    
        $response = $this->send($method, $uri, $headers, $body);
        return $response;
        
    }
    
    
    protected function sendToSteadfast($order)
    {

        $method = 'POST';
        $uri = 'https://portal.packzy.com/api/v1/create_order';
        $general = General::first();
        $headers = [
            'Api-Key'       => $general->steadFast_api_key,
            'Secret-Key'    => $general->steadFast_secret_key,
            'Content-Type'  => 'application/json',
        ];
    
        $body = [
            'invoice'           => (string) ($order->invoice ?? $order->id),
            'recipient_name'    => $order->name,
            'recipient_phone'   => $order->mobile,
            'alternative_phone' => $order->alternative_phone ?? null,
            'recipient_email'   => $order->email ?? null,
            'recipient_address' => $order->address,
            'cod_amount'        => (float) $order->due_amount,
            'note'              => $order->instruction ?? null,
            'item_description'  => $order->items->pluck('product_name')->join(', '),
            'total_lot'         => count($order->items),
            'delivery_type'     => 0,
        ];
    
        $response = $this->send($method, $uri, $headers, $body);
        return $response;
        
    }
    
    protected function sendToRedx($order)
    {
        
        $accessToken = $this->authenticate('redx');
        $method  = "POST";
        $uri = 'https://sandbox.redx.com.bd/v1.0.0-beta/parcel';
        $headers = [
            'API-ACCESS-TOKEN' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ];
    
        $parcelDetails = [];
        foreach ($order->items as $item) {
            $parcelDetails[] = [
                'name' => $item->product_name,
                'category' => 'General',
                'value' => $item->final_price,
            ];
        }
    
        $body = [
            'customer_name' => $order->name,
            'customer_phone' => $order->mobile,
            'delivery_area' => $order->delivery_area,
            'delivery_area_id' => (int) $order->delivery_area_id,
            'customer_address' => $order->address,
            'merchant_invoice_id' => (string) $order->invoice?:$order->id,
            'cash_collection_amount' => (string) $order->due_amount,
            'parcel_weight' => (string) $order->weight ?? 0.5,
            'instruction' => $order->instruction ?? '',
            'value' => (string)$order->grand_total,
            // 'is_closed_box' => $order->is_closed_box ? 'yes' : 'no',
            'pickup_store_id' => $order->pickup_store_id,
            'parcel_details_json' => $parcelDetails,
        ];
        $type = 'json';
        $response = $this->send($method,$uri, $headers, $body);
        return $response;
       
    }
    
    
    protected function sendToCarrybee($order)
    {
        
        $accessToken = $this->authenticate('carrybee');

        $method  = "POST";
        $uri = 'https://developers.carrybee.com/api/orders';
        $body = [
            'store_id' => $order->pickup_store_id,
            'merchant_order_id' => $order->invoice ?: $order->id,
            'recipient_name' => $order->name,
            'recipient_phone' => $order->mobile,
            'recipient_address' => $order->address,
            'city_id' => $order->shipping_district,
            'zone_id' => $order->shipping_city,
            'delivery_type' => 48,
            'product_type' => 2,
            'quantity' => $order->items->sum('quantity'),
            'weight' => 0.5,
            'item_desc' => $order->items->pluck('product_name')->join(', '),
            'amount_collect' => $order->due_amount,
            'special_instraction' => $order->instruction,
        ];
        
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer {$accessToken}",
        ];
        
        $type = 'json';
        $response = $this->send($method,$uri, $headers, $body);
        
        return $response;
        
    }
    
    
    
    protected function authenticate($provider){
        $provider = strtolower($provider);
        $general = General::first();
        switch ($provider) {

            case 'pathao':
                
                $token=null;
                try {
                    
                    if ($general->patho_token_at && (int) Carbon::parse($general->patho_token_at)->diffInDays(Carbon::now(), true) < 4) {
                        return $general->patho_access_token;
                    } else {
                        $uri     = "https://api-hermes.pathao.com/aladdin/api/v1/issue-token";
                        $method  = "POST";
                        $headers = [
                            'Content-Type' => 'application/json',
                            'Accept'       => 'application/json',
                        ];
                        $body = [
                            'grant_type'    => 'password',
                            'client_id'     => $general->patho_client_id,
                            'client_secret' => $general->patho_client_secret,
                            'username'      => $general->patho_username,
                            'password'      => $general->patho_password,
                        ];
                        $type = 'json';
                        
                        $data = $this->send($method, $uri, $headers, $body, $type);

                        if (isset($data['access_token']) && isset($data['refresh_token'])){
                            
                            $general->patho_access_token = $data['access_token'];
                            $general->patho_refresh_token = $data['refresh_token'];
                            $general->patho_token_at = Carbon::now();
                            $general->save();
            
                            return $data['access_token'];
                        } else {
                            throw new \Exception('Access token or refresh token not received.');
                        }
                    }
                } catch (RequestException $e) {
                    $token=null;
                    // if ($e->hasResponse()) {
                    //     $errorResponse = $e->getResponse()->getBody()->getContents();
                    //     return 'Request Error: ' . $errorResponse;
                    // }
                    // return 'Request Exception: ' . $e->getMessage();
                } catch (\Exception $e) {
                    $token=null;
                    // return 'General Error: ' . $e->getMessage();
                }
                
                return $token;

            case 'steadfast':
                
                $token ='sdfssdfgdgdfgdf';
                
                
                return $token;

            case 'redx':
                
                $token =$general->redx_token;
                
                return $token;

            case 'carrybee':
                
                $token =null;
                
                //Send API
                $uri     = "https://developers.carrybee.com/api/login";
                $method  = "POST";
                $headers = [];
                $body = [
                    ['name' => 'grant_type', 'contents' => 'password'],
                    ['name' => 'email', 'contents' => general()->carrybee_username],
                    ['name' => 'password', 'contents' => general()->carrybee_password],
                ];
                $type = 'multipart';
                $data = $this->send($method, $uri, $headers, $body, $type);
                
                if (isset($data['data']['token'])) {
                    return $data['data']['token'];
                } else {
                    // throw new \Exception('Access token or refresh token not received.');
                }
                //Send API end
                
                return $token;

            default:
                
                return null;
        }
        
    }
    
    
    public function send($method, $uri,$headers, $body = [],$type = 'json'){
        try {

            $request = Http::withHeaders($headers);
            
            if ($type === 'form') {
                $request = $request->asForm();
            }
    
            $response = $request->send(strtoupper($method), $uri, [
                $type => $body
            ]);

            return $response->json();
    
        } catch (\Illuminate\Http\Client\RequestException $e) {
            $response = $e->response ? $e->response->json() : null;
            $message  = $response['message'] ?? $e->getMessage();
            $errors   = $response['errors'] ?? [];
            throw new \Exception($message, $e->getCode());
        }
    }
    
    
    
    
}