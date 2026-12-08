<?php

namespace App\Library\Bkash;

use App\Models\Bkash;
use Illuminate\Support\Facades\Http;

class BkashPayment
{
    protected $config = [];
    protected $baseUrl;
    protected $idToken;

    /**
     * BkashPayment constructor.
     */
    public function __construct()
    {
        $this->config = config('bkash');

        // Admin setting (DB) theke credential thakle seta age pabe, na thakle .env/config theke nibe
        try {
            $settings = Bkash::first();

            if ($settings) {
                if ($settings->app_key) {
                    $this->config['app_key'] = $settings->app_key;
                }
                if ($settings->app_secret) {
                    $this->config['app_secret'] = $settings->app_secret;
                }
                if ($settings->username) {
                    $this->config['username'] = $settings->username;
                }
                if ($settings->password) {
                    $this->config['password'] = $settings->password;
                }
                if (!is_null($settings->sandbox)) {
                    $this->config['sandbox'] = (bool) $settings->sandbox;
                }
            }
        } catch (\Exception $e) {
            // bkashs table na thakle .env/config thekei cholbe
        }

        $this->baseUrl = $this->config['sandbox']
            ? $this->config['sandbox_base_url']
            : $this->config['live_base_url'];
    }

    # GRANT TOKEN
    public function grantToken()
    {
        $response = Http::withHeaders([
            'username' => $this->config['username'],
            'password' => $this->config['password'],
        ])->post($this->baseUrl . '/tokenized/checkout/token/grant', [
            'app_key' => $this->config['app_key'],
            'app_secret' => $this->config['app_secret'],
        ]);

        $result = $response->json();

        if (!empty($result['id_token'])) {
            $this->idToken = $result['id_token'];
        }

        return $result;
    }

    # CREATE PAYMENT
    public function createPayment($order, $callbackUrl)
    {
        $token = $this->grantToken();

        if (empty($this->idToken)) {
            return $token;
        }

        $response = Http::withHeaders([
            'Authorization' => $this->idToken,
            'X-APP-Key' => $this->config['app_key'],
        ])->post($this->baseUrl . '/tokenized/checkout/create', [
            'mode' => '0011',
            'payerReference' => $order->phone,
            'callbackURL' => $callbackUrl,
            'amount' => number_format($order->amount, 2, '.', ''),
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $order->transaction_id,
        ]);

        return $response->json();
    }

    # EXECUTE PAYMENT
    public function executePayment($paymentID)
    {
        $token = $this->grantToken();

        if (empty($this->idToken)) {
            return $token;
        }

        $response = Http::withHeaders([
            'Authorization' => $this->idToken,
            'X-APP-Key' => $this->config['app_key'],
        ])->post($this->baseUrl . '/tokenized/checkout/execute', [
            'paymentID' => $paymentID,
        ]);

        return $response->json();
    }

    # QUERY PAYMENT STATUS
    public function queryPayment($paymentID)
    {
        $token = $this->grantToken();

        if (empty($this->idToken)) {
            return $token;
        }

        $response = Http::withHeaders([
            'Authorization' => $this->idToken,
            'X-APP-Key' => $this->config['app_key'],
        ])->post($this->baseUrl . '/tokenized/checkout/payment/status', [
            'paymentID' => $paymentID,
        ]);

        return $response->json();
    }
}
