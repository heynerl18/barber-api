<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayPalController extends Controller
{
  private $clientId;
  private $secret;
  private $apiBaseUrl;
  private $monthlyPlanId;

  public function __construct()
  {
    $this->clientId = config('services.paypal.client_id');
    $this->secret = config('services.paypal.secret');
    $this->monthlyPlanId = config('services.paypal.monthly_plan_id');
    $this->apiBaseUrl = config('services.paypal.api_base_url');
  }

  private function generateAccessToken()
  {
    $response = Http::withBasicAuth($this->clientId, $this->secret)
      ->asForm()
      ->post("{$this->apiBaseUrl}/v1/oauth2/token", [
        'grant_type' => 'client_credentials',
      ]);

    return $response->json()['access_token'];
  }

  public function createSubscription(Request $request)
  {
    try {
      /* $validated = $request->validate([
        'plan_type' => 'required|string|in:monthly',
        'user_id' => 'required|string',
        'user_email' => 'required|email',
      ]); */

      //$planType = $validated['plan_type'];
      //$userId = $validated['user_id'];
      //$userEmail = $validated['user_email'];

      // Se puede usar $planType, $userId y $userEmail para lógica adicional si es necesario

      $accessToken = $this->generateAccessToken();

      $response = Http::withHeaders([
        'Authorization' => "Bearer {$accessToken}",
        'Content-Type' => 'application/json',
      ])->post("{$this->apiBaseUrl}/v1/billing/subscriptions", [
        'plan_id' => $this->monthlyPlanId,
        'application_context' => [
          'brand_name' => 'Barbershop',
          'locale' => 'es-ES',
          'shipping_preference' => 'NO_SHIPPING',
          'user_action' => 'SUBSCRIBE_NOW',
          'return_url' => url('/paypal/success'),
          'cancel_url' => url('/paypal/cancel'),
        ],
      ]);

      return response()->json($response->json());
    } catch (\Exception $e) {
      return response()->json(['error' => 'Error al crear la suscripción', 'details' => $e->getMessage()], 500);
    }
  }

  public function handleSuccess(Request $request)
  {
    $subscriptionId = $request->query('subscription_id');
    // Se usa para hacer deep linking a la app móvil
    return redirect("myapp://payment/success?subscription_id={$subscriptionId}");
  }

  public function handleCancel(Request $request)
  {
    // Se usa para hacer deep linking a la app móvil
    return redirect("myapp://payment/cancel");
  }
}
