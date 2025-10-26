<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class CartWebController extends Controller
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * ✅ Normaliser les données d'une œuvre avec images
     */
    private function normalizeArtwork($artwork)
    {
        $baseUrl = rtrim(config('services.ayira_api.url'), '/api');
        
        // Normaliser l'image
        $mainImage = $artwork['main_image'] ?? null;
        $mainImageUrl = null;
        
        if (!empty($artwork['main_image_url'])) {
            $mainImageUrl = $artwork['main_image_url'];
        } elseif (!empty($mainImage)) {
            if (str_starts_with($mainImage, 'http')) {
                $mainImageUrl = $mainImage;
            } elseif (str_starts_with($mainImage, 'storage/')) {
                $mainImageUrl = $baseUrl . '/' . $mainImage;
            } else {
                $mainImageUrl = $baseUrl . '/storage/' . ltrim($mainImage, '/');
            }
        }
        
        // Normaliser l'auteur
        $author = $artwork['author'] ?? [];
        $authorName = $artwork['author_name'] ?? $author['name'] ?? 'Artiste';
        
        // Normaliser la catégorie
        $category = $artwork['category'] ?? [];
        $categoryName = is_array($category) ? ($category['name'] ?? 'Art') : $category;
        
        return [
            'id' => $artwork['id'] ?? 0,
            'title' => $artwork['title'] ?? 'Sans titre',
            'author_name' => $authorName,
            'main_image' => $mainImage,
            'main_image_url' => $mainImageUrl,
            'price' => $artwork['price'] ?? 0,
            'current_price' => $artwork['current_price'] ?? $artwork['price'] ?? 0,
            'type' => $artwork['type'] ?? 'digital',
            'category' => [
                'name' => $categoryName
            ]
        ];
    }

    /**
     * ✅ Afficher le panier avec normalisation des images
     */
    public function index()
    {
        try {
            if (!$this->api->isAuthenticated()) {
                return redirect()->route('login')
                    ->with('error', 'Vous devez être connecté pour voir votre panier');
            }

            Log::info('🛒 CART_INDEX_START');

            $response = $this->api->get('cart');

            if (!isset($response['success']) || !$response['success']) {
                return view('cart.index')->with([
                    'cart' => ['items' => []],
                    'subtotal' => 0,
                    'tax' => 0,
                    'total' => 0,
                    'error' => $response['message'] ?? 'Erreur lors du chargement du panier'
                ]);
            }

            $data = $response['data'] ?? [];
            
            if (isset($data['cart'])) {
                $cartData = $data['cart'];
                $items = $cartData['items'] ?? [];
                $subtotal = $data['subtotal'] ?? $cartData['subtotal'] ?? 0;
                $tax = $data['tax'] ?? $cartData['tax'] ?? 0;
                $total = $data['total'] ?? $cartData['total'] ?? 0;
            } else {
                $cartData = $data;
                $items = $data['items'] ?? [];
                $subtotal = $data['subtotal'] ?? 0;
                $tax = $data['tax'] ?? 0;
                $total = $data['total'] ?? 0;
            }

            // Normaliser les items pour afficher les images
            $normalizedItems = [];
            foreach ($items as $item) {
                $artwork = $item['artwork'] ?? [];
                $normalizedArtwork = $this->normalizeArtwork($artwork);
                
                $normalizedItems[] = [
                    'id' => $item['id'] ?? 0,
                    'quantity' => $item['quantity'] ?? 1,
                    'unit_price' => $item['unit_price'] ?? $normalizedArtwork['price'] ?? 0,
                    'total_price' => $item['total_price'] ?? ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0),
                    'artwork' => $normalizedArtwork
                ];
            }

            return view('cart.index')->with([
                'cart' => [
                    'items' => $normalizedItems,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total
                ],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total
            ]);

        } catch (\Exception $e) {
            Log::error('❌ CART_INDEX_WEB_ERROR', [
                'error' => $e->getMessage()
            ]);

            return view('cart.index')->with([
                'cart' => ['items' => []],
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
                'error' => 'Erreur lors du chargement du panier'
            ]);
        }
    }

    /**
     * ✅ Ajouter au panier (AJAX)
     */
    public function add(Request $request)
    {
        if (!$this->api->isAuthenticated()) {
            return response()->json([
                'success' => false,
                'message' => '🔒 Vous devez être connecté',
                'requires_login' => true,
                'redirect_url' => route('login')
            ], 401);
        }

        try {
            $validated = $request->validate([
                'artwork_id' => 'required|integer',
                'quantity' => 'nullable|integer|min:1|max:10'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);
        }

        try {
            $response = $this->api->post('cart/add', [
                'artwork_id' => $validated['artwork_id'],
                'quantity' => $validated['quantity'] ?? 1
            ]);

            if (isset($response['success']) && $response['success'] === true) {
                $cartData = $response['data'] ?? [];
                $cartSummary = $cartData['cart_summary'] ?? $cartData;

                return response()->json([
                    'success' => true,
                    'message' => '✅ Produit ajouté au panier !',
                    'cart_count' => $cartSummary['items_count'] ?? 1,
                    'cart_total' => $cartSummary['total'] ?? 0
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => $response['message'] ?? '❌ Erreur'
            ], $response['status'] ?? 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '❌ Erreur système'
            ], 500);
        }
    }

    public function update(Request $request, $itemId)
    {
        if (!$this->api->isAuthenticated()) {
            return response()->json(['success' => false, 'message' => 'Non authentifié'], 401);
        }

        $validated = $request->validate(['quantity' => 'required|integer|min:1']);

        try {
            $response = $this->api->put("cart/items/{$itemId}", ['quantity' => $validated['quantity']]);

            if (isset($response['success']) && $response['success']) {
                return response()->json(['success' => true, 'message' => '✅ Quantité mise à jour']);
            }

            return response()->json(['success' => false, 'message' => $response['message'] ?? 'Erreur'], 400);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur'], 500);
        }
    }

    public function remove(Request $request, $itemId)
    {
        if (!$this->api->isAuthenticated()) {
            return response()->json(['success' => false, 'message' => 'Non authentifié'], 401);
        }

        try {
            $response = $this->api->delete("cart/items/{$itemId}");

            if (isset($response['success']) && $response['success']) {
                return response()->json(['success' => true, 'message' => '✅ Article retiré']);
            }

            return response()->json(['success' => false, 'message' => $response['message'] ?? 'Erreur'], 400);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur'], 500);
        }
    }

    public function clear()
    {
        if (!$this->api->isAuthenticated()) {
            return response()->json(['success' => false, 'message' => 'Non authentifié'], 401);
        }

        try {
            $response = $this->api->delete('cart/clear');

            if (isset($response['success']) && $response['success']) {
                return response()->json(['success' => true, 'message' => '✅ Panier vidé']);
            }

            return response()->json(['success' => false, 'message' => $response['message'] ?? 'Erreur'], 400);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur'], 500);
        }
    }

    public function checkoutForm()
    {
        if (!$this->api->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté');
        }

        try {
            $cartResponse = $this->api->get('cart');

            if (!isset($cartResponse['success']) || !$cartResponse['success']) {
                return redirect()->route('cart.index')->with('error', 'Erreur');
            }

            $data = $cartResponse['data'] ?? [];
            $cart = $data['cart'] ?? $data;
            $items = $cart['items'] ?? [];

            if (empty($items)) {
                return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
            }
            
            return view('cart.checkout')->with([
                'cart' => $cart,
                'items' => $items,
                'totals' => [
                    'subtotal' => $cart['subtotal'] ?? 0,
                    'tax' => $cart['tax'] ?? 0,
                    'shipping' => 0,
                    'discount' => $cart['discount'] ?? 0,
                    'total' => $cart['total'] ?? 0
                ]
            ]);

        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Erreur');
        }
    }

    public function checkout(Request $request)
    {
        if (!$this->api->isAuthenticated()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'payment_method' => 'required|string|in:card,mobile_money,bank_transfer',
            'billing_name' => 'required|string',
            'billing_email' => 'required|email',
            'billing_phone' => 'required|string',
            'billing_address' => 'required|string',
            'billing_city' => 'required|string',
            'billing_country' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        try {
            $response = $this->api->post('cart/checkout', array_merge($validated, [
                'delivery_method' => 'digital_download'
            ]));

            if (!isset($response['success']) || !$response['success']) {
                return back()->withInput()->with('error', $response['message'] ?? 'Erreur');
            }

            $data = $response['data'] ?? [];
            $order = $data['order'] ?? $data;
            $orderNumber = $order['order_number'] ?? $response['order_number'] ?? null;

            if (!$orderNumber) {
                return back()->withInput()->with('error', 'Commande créée mais numéro non reçu');
            }

            return redirect()->route('orders.show', $orderNumber)->with('success', '🎉 Commande passée !');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur');
        }
    }

    /**
     * ✅ NOUVELLE: Liste des commandes avec normalisation des images
     */
    public function orders()
    {
        if (!$this->api->isAuthenticated()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->api->get('orders');
            
            $orders = [];
            if (isset($response['data']) && is_array($response['data'])) {
                foreach ($response['data'] as $order) {
                    // Normaliser les items de chaque commande
                    $items = $order['items'] ?? [];
                    $normalizedItems = [];
                    
                    foreach ($items as $item) {
                        $artwork = $item['artwork'] ?? [];
                        $normalizedArtwork = $this->normalizeArtwork($artwork);
                        
                        $normalizedItems[] = [
                            'id' => $item['id'] ?? 0,
                            'quantity' => $item['quantity'] ?? 1,
                            'unit_price' => $item['unit_price'] ?? 0,
                            'total_price' => $item['total_price'] ?? 0,
                            'artwork' => $normalizedArtwork
                        ];
                    }
                    
                    $order['items'] = $normalizedItems;
                    $orders[] = $order;
                }
            }
            
            return view('orders.index')->with(['orders' => $orders]);

        } catch (\Exception $e) {
            Log::error('❌ ORDERS_INDEX_ERROR', ['error' => $e->getMessage()]);
            return view('orders.index')->with(['orders' => [], 'error' => 'Erreur']);
        }
    }

    /**
     * ✅ NOUVELLE: Afficher une commande avec normalisation des images
     */
    public function showOrder($orderNumber)
    {
        if (!$this->api->isAuthenticated()) {
            return redirect()->route('login');
        }

        try {
            $response = $this->api->get("orders/{$orderNumber}");

            if (!isset($response['success']) || !$response['success']) {
                return redirect()->route('orders.index')->with('error', 'Commande non trouvée');
            }

            $order = $response['data'];
            
            // Normaliser les items de la commande
            $items = $order['items'] ?? [];
            $normalizedItems = [];
            
            foreach ($items as $item) {
                $artwork = $item['artwork'] ?? [];
                $normalizedArtwork = $this->normalizeArtwork($artwork);
                
                $normalizedItems[] = [
                    'id' => $item['id'] ?? 0,
                    'artwork_id' => $item['artwork_id'] ?? $normalizedArtwork['id'],
                    'quantity' => $item['quantity'] ?? 1,
                    'unit_price' => $item['unit_price'] ?? 0,
                    'total_price' => $item['total_price'] ?? 0,
                    'artwork' => $normalizedArtwork
                ];
            }
            
            $order['items'] = $normalizedItems;

            return view('orders.show')->with(['order' => $order]);

        } catch (\Exception $e) {
            Log::error('❌ ORDER_SHOW_ERROR', ['error' => $e->getMessage()]);
            return redirect()->route('orders.index')->with('error', 'Erreur');
        }
    }

    /**
     * ✅ NOUVELLE: Afficher le formulaire de paiement pour une commande
     */
    public function payOrder($orderNumber)
    {
        if (!$this->api->isAuthenticated()) {
            return redirect()->route('login');
        }

        try {
            // Récupérer les détails de la commande
            $response = $this->api->get("orders/{$orderNumber}");

            if (!isset($response['success']) || !$response['success']) {
                return redirect()->route('orders.index')->with('error', 'Commande non trouvée');
            }

            $order = $response['data'];
            
            // Vérifier que la commande est bien en attente de paiement
            if (($order['status'] ?? '') !== 'pending') {
                return redirect()->route('orders.show', $orderNumber)
                    ->with('error', 'Cette commande ne peut pas être payée');
            }

            // Normaliser les items
            $items = $order['items'] ?? [];
            $normalizedItems = [];
            
            foreach ($items as $item) {
                $artwork = $item['artwork'] ?? [];
                $normalizedArtwork = $this->normalizeArtwork($artwork);
                
                $normalizedItems[] = [
                    'id' => $item['id'] ?? 0,
                    'quantity' => $item['quantity'] ?? 1,
                    'unit_price' => $item['unit_price'] ?? 0,
                    'total_price' => $item['total_price'] ?? 0,
                    'artwork' => $normalizedArtwork
                ];
            }

            // Afficher le formulaire de paiement avec les données de la commande
            return view('cart.checkout')->with([
                'order' => $order,
                'items' => $normalizedItems,
                'totals' => [
                    'subtotal' => $order['subtotal'] ?? 0,
                    'tax' => $order['tax'] ?? 0,
                    'shipping' => 0,
                    'discount' => $order['discount'] ?? 0,
                    'total' => $order['total'] ?? 0
                ],
                'isRepayment' => true
            ]);

        } catch (\Exception $e) {
            Log::error('❌ PAY_ORDER_ERROR', ['error' => $e->getMessage()]);
            return redirect()->route('orders.index')->with('error', 'Erreur');
        }
    }
}