<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AyiraApiService
{
    protected $baseUrl;
    protected $apiUrl;
    protected $token;

    public function __construct()
    {
        // ✅ URL de base (sans /api) pour les fichiers storage
        $configUrl = config('services.ayira_api.url', 'http://localhost:8000/api');
        
        // Séparer l'URL de base et l'URL API
        if (str_ends_with($configUrl, '/api')) {
            $this->baseUrl = rtrim($configUrl, '/api');
            $this->apiUrl = $configUrl;
        } else {
            $this->baseUrl = $configUrl;
            $this->apiUrl = $configUrl . '/api';
        }
        
        // ✅ Chercher le token
        $this->token = Session::get('api_token') ?? Session::get('auth_token');
        
        // Log pour debug
        if (config('app.debug')) {
            Log::debug('AyiraApiService Init', [
                'base_url' => $this->baseUrl,
                'api_url' => $this->apiUrl,
                'has_token' => !empty($this->token),
                'token_preview' => $this->token ? substr($this->token, 0, 20) . '...' : null
            ]);
        }
    }

    /**
     * ✅ NOUVELLE MÉTHODE: Obtenir l'URL de base (pour les fichiers storage)
     */
    public function getBaseUrl()
    {
        return $this->baseUrl;
    }

    /**
     * ✅ NOUVELLE MÉTHODE: Construire l'URL complète d'un fichier storage
     */
    public function buildStorageUrl($path)
    {
        if (empty($path)) {
            return null;
        }

        // Si c'est déjà une URL complète
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        // Si ça commence par storage/
        if (str_starts_with($path, 'storage/')) {
            return $this->baseUrl . '/' . $path;
        }

        // Si ça commence par /storage/
        if (str_starts_with($path, '/storage/')) {
            return $this->baseUrl . $path;
        }

        // Sinon, ajouter /storage/ devant
        return $this->baseUrl . '/storage/' . ltrim($path, '/');
    }

    /**
     * Effectuer une requête GET vers l'API
     */
    public function get($endpoint, $params = [])
    {
        try {
            Log::info('🔵 API GET Request', [
                'endpoint' => $endpoint,
                'params' => $params,
                'full_url' => "{$this->apiUrl}/{$endpoint}",
                'has_token' => !empty($this->token)
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get("{$this->apiUrl}/{$endpoint}", $params);

            return $this->handleResponse($response, $endpoint);
        } catch (\Exception $e) {
            Log::error('❌ API GET Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'message' => 'Erreur de connexion à l\'API: ' . $e->getMessage()];
        }
    }

    /**
     * Effectuer une requête POST vers l'API
     */
    public function post($endpoint, $data = [])
    {
        try {
            Log::info('🟢 API POST Request', [
                'endpoint' => $endpoint,
                'data' => $data,
                'full_url' => "{$this->apiUrl}/{$endpoint}",
                'has_token' => !empty($this->token)
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post("{$this->apiUrl}/{$endpoint}", $data);

            return $this->handleResponse($response, $endpoint);
        } catch (\Exception $e) {
            Log::error('❌ API POST Error', [
                'endpoint' => $endpoint,
                'data' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'message' => 'Erreur de connexion à l\'API: ' . $e->getMessage()];
        }
    }

    /**
     * Effectuer une requête PUT vers l'API
     */
    public function put($endpoint, $data = [])
    {
        try {
            Log::info('🟡 API PUT Request', [
                'endpoint' => $endpoint,
                'data' => $data,
                'full_url' => "{$this->apiUrl}/{$endpoint}"
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->put("{$this->apiUrl}/{$endpoint}", $data);

            return $this->handleResponse($response, $endpoint);
        } catch (\Exception $e) {
            Log::error('❌ API PUT Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Erreur de connexion à l\'API'];
        }
    }

    /**
     * Effectuer une requête DELETE vers l'API
     */
    public function delete($endpoint)
    {
        try {
            Log::info('🔴 API DELETE Request', [
                'endpoint' => $endpoint,
                'full_url' => "{$this->apiUrl}/{$endpoint}"
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->delete("{$this->apiUrl}/{$endpoint}");

            return $this->handleResponse($response, $endpoint);
        } catch (\Exception $e) {
            Log::error('❌ API DELETE Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => 'Erreur de connexion à l\'API'];
        }
    }

    /**
     * Définir le token d'authentification
     */
    public function setToken($token)
    {
        $this->token = $token;
        Session::put('api_token', $token);
        Session::put('auth_token', $token);
        
        Log::info('✅ Token Set', [
            'token_preview' => substr($token, 0, 20) . '...'
        ]);
    }

    /**
     * Obtenir le token actuel
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * Vérifier si l'utilisateur est authentifié
     */
    public function isAuthenticated()
    {
        $authenticated = !empty($this->token);
        
        Log::debug('Auth Check', [
            'authenticated' => $authenticated,
            'has_session_token' => Session::has('api_token'),
            'has_user_session' => Session::has('user')
        ]);
        
        return $authenticated;
    }

    /**
     * Déconnecter l'utilisateur
     */
    public function logout()
    {
        $this->token = null;
        Session::forget('api_token');
        Session::forget('auth_token');
        Session::forget('user');
        
        Log::info('👋 User Logged Out');
    }

    /**
     * Obtenir les headers pour les requêtes
     */
    protected function getHeaders()
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Requested-With' => 'XMLHttpRequest',
        ];

        if ($this->token) {
            $headers['Authorization'] = "Bearer {$this->token}";
        }

        return $headers;
    }

    /**
     * Gérer la réponse de l'API
     */
    protected function handleResponse($response, $endpoint = '')
    {
        $statusCode = $response->status();
        $body = $response->body();
        
        Log::info('📥 API Response', [
            'endpoint' => $endpoint,
            'status' => $statusCode,
            'body_length' => strlen($body),
            'first_100_chars' => substr($body, 0, 100)
        ]);

        if ($response->successful()) {
            // Nettoyer les caractères parasites
            $body = preg_replace('/^[\x00-\x1F\x80-\xFF]+/', '', $body);
            
            while (!empty($body) && !in_array($body[0], ['{', '[', '"'])) {
                $body = substr($body, 1);
            }
            
            $json = json_decode($body, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                Log::info('✅ JSON Decoded Successfully', [
                    'has_success_field' => isset($json['success']),
                    'success_value' => $json['success'] ?? 'not_set'
                ]);
                
                return $json;
            }
            
            Log::error('❌ JSON Parse Error', [
                'error' => json_last_error_msg(),
                'error_code' => json_last_error(),
                'body_hex' => bin2hex(substr($body, 0, 50)),
                'body_length' => strlen($body),
                'first_200_chars' => substr($body, 0, 200)
            ]);
            
            return [
                'success' => false,
                'message' => 'Erreur de décodage JSON: ' . json_last_error_msg()
            ];
        }

        Log::warning('⚠️ API Response Error', [
            'endpoint' => $endpoint,
            'status' => $statusCode,
            'body' => substr($body, 0, 500)
        ]);

        $errorJson = json_decode($body, true);
        
        return [
            'success' => false,
            'message' => $errorJson['message'] ?? ($this->getHttpErrorMessage($statusCode)),
            'status' => $statusCode,
            'errors' => $errorJson['errors'] ?? null
        ];
    }

    /**
     * Obtenir un message d'erreur HTTP friendly
     */
    protected function getHttpErrorMessage($statusCode)
    {
        $messages = [
            400 => 'Requête invalide',
            401 => 'Non authentifié',
            403 => 'Accès refusé',
            404 => 'Ressource non trouvée',
            422 => 'Données de validation invalides',
            429 => 'Trop de requêtes',
            500 => 'Erreur serveur',
            502 => 'Serveur indisponible',
            503 => 'Service temporairement indisponible'
        ];

        return $messages[$statusCode] ?? 'Une erreur est survenue';
    }

    // ==================== MÉTHODES SPÉCIFIQUES ====================

    /**
     * AUTHENTICATION
     */
    public function register($data)
    {
        return $this->post('auth/register', $data);
    }

    public function login($identifier, $password)
    {
        return $this->post('auth/login', [
            'identifier' => $identifier,
            'password' => $password
        ]);
    }

    public function verifyEmail($userId, $code)
    {
        return $this->post('auth/verify-email', [
            'user_id' => $userId,
            'verification_code' => $code
        ]);
    }

    public function resendVerification($userId)
    {
        return $this->post('auth/resend-verification', [
            'user_id' => $userId
        ]);
    }

    /**
     * ARTWORKS
     */
    public function getArtworks($params = [])
    {
        return $this->get('artworks', $params);
    }

    public function getArtwork($id)
    {
        return $this->get("artworks/{$id}");
    }

    public function searchArtworks($query)
    {
        return $this->get('artworks/search', ['q' => $query]);
    }

    public function getCategories()
    {
        return $this->get('artworks/categories');
    }

    public function toggleLike($artworkId)
    {
        return $this->post("artworks/{$artworkId}/like");
    }

    public function getUserLikes()
    {
        return $this->get('artworks/liked/my-likes');
    }

    /**
     * CART - MÉTHODES CORRIGÉES
     */
    public function getCart()
    {
        Log::info('🛒 Getting Cart');
        return $this->get('cart');
    }

    public function addToCart($artworkId, $quantity = 1)
    {
        Log::info('🛒 Adding to Cart', [
            'artwork_id' => $artworkId,
            'quantity' => $quantity
        ]);
        
        return $this->post('cart/add', [
            'artwork_id' => $artworkId,
            'quantity' => $quantity
        ]);
    }

    public function updateCartItem($itemId, $quantity)
    {
        Log::info('🛒 Updating Cart Item', [
            'item_id' => $itemId,
            'quantity' => $quantity
        ]);
        
        return $this->put("cart/items/{$itemId}", [
            'quantity' => $quantity
        ]);
    }

    public function removeFromCart($itemId)
    {
        Log::info('🛒 Removing from Cart', [
            'item_id' => $itemId
        ]);
        
        return $this->delete("cart/items/{$itemId}");
    }

    public function clearCart()
    {
        Log::info('🛒 Clearing Cart');
        return $this->delete('cart/clear');
    }

    public function checkout($data)
    {
        Log::info('💳 Checkout', [
            'payment_method' => $data['payment_method'] ?? 'not_set'
        ]);
        
        return $this->post('cart/checkout', $data);
    }

    /**
     * ORDERS
     */
    public function getOrders()
    {
        return $this->get('orders');
    }

    public function getOrder($orderNumber)
    {
        return $this->get("orders/{$orderNumber}");
    }

    /**
     * PROFILE
     */
    public function getUser()
    {
        return $this->get('user');
    }

    public function updateProfile($data)
    {
        return $this->post('profile/update', $data);
    }

    public function getCoinsInfo()
    {
        return $this->get('profile/coins-info');
    }

    /**
     * VIRTUAL TOURS
     */
  public function getVirtualTours()
{
    Log::info('📡 API Call: Get Virtual Tours');
    return $this->get('virtual-tours');
}

public function getFeaturedTours()
{
    Log::info('📡 API Call: Get Featured Tours');
    return $this->get('virtual-tours/featured');
}

public function getVirtualTour($id)
{
    Log::info('📡 API Call: Get Virtual Tour', ['id' => $id]);
    return $this->get("virtual-tours/{$id}");
}

    /**
     * ✅ DOWNLOADS
     */
    public function checkDownloadPermission($artworkId)
    {
        return $this->get("downloads/artworks/{$artworkId}/check");
    }

    public function getDownloadInfo($artworkId)
    {
        return $this->get("downloads/artworks/{$artworkId}");
    }

    /**
     * EVENTS
     */
/**
 * Récupérer les événements en vedette
 */
public function getFeaturedEvents($params = [])
{
    try {
        $query = http_build_query($params);
        $endpoint = empty($query) ? 'events/featured' : "events/featured?{$query}";
        
        Log::info('📅 Getting Featured Events', [
            'endpoint' => $endpoint,
            'params' => $params
        ]);
        
        $response = $this->get($endpoint);
        
        Log::info('📅 Featured Events Response', [
            'success' => $response['success'] ?? false,
            'count' => isset($response['data']) ? count($response['data']) : 0
        ]);
        
        return $response;
    } catch (\Exception $e) {
        Log::error('❌ API_GET_FEATURED_EVENTS_ERROR', [
            'params' => $params,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return ['success' => false, 'data' => [], 'message' => $e->getMessage()];
    }
}

/**
 * Récupérer les événements (tous)
 */
public function getEvents($params = [])
{
    try {
        $query = http_build_query($params);
        $endpoint = empty($query) ? 'events' : "events?{$query}";
        
        Log::info('📅 Getting Events', [
            'endpoint' => $endpoint,
            'params' => $params
        ]);
        
        $response = $this->get($endpoint);
        
        Log::info('📅 Events Response', [
            'success' => $response['success'] ?? false,
            'count' => isset($response['data']) ? count($response['data']) : 0
        ]);
        
        return $response;
    } catch (\Exception $e) {
        Log::error('❌ API_GET_EVENTS_ERROR', [
            'params' => $params,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return ['success' => false, 'data' => [], 'message' => $e->getMessage()];
    }
}

/**
 * Récupérer un événement spécifique
 */
public function getEvent($id)
 {
    try {
        Log::info('📅 Getting Event', ['id' => $id]);
        return $this->get("events/{$id}");
    } catch (\Exception $e) {
        Log::error('❌ API_GET_EVENT_ERROR', [
            'id' => $id,
            'error' => $e->getMessage()
        ]);
        
        return ['success' => false, 'message' => $e->getMessage()];
    }
 }
}