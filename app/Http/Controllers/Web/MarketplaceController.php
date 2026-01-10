<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MarketplaceController extends Controller
{
    protected $apiService;

    public function __construct(AyiraApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Afficher la liste des œuvres (marketplace)
     */
    public function index(Request $request)
    {
        $params = [
            'per_page' => $request->get('per_page', 20),
            'type' => $request->get('type'),
            'category_id' => $request->get('category_id'),
            'featured' => $request->get('featured'),
            'on_promotion' => $request->get('on_promotion'),
            'downloadable' => $request->get('downloadable'),
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_order' => $request->get('sort_order', 'desc')
        ];

        $params = array_filter($params, fn($value) => !is_null($value));

        $response = $this->apiService->getArtworks($params);
        $categories = $this->apiService->getCategories();

        $artworks = [];
        $pagination = null;

        if (isset($response['success']) && $response['success'] === true) {
            $artworks = $response['data'] ?? [];
            $pagination = $response['pagination'] ?? null;
        } elseif (isset($response['data'])) {
            $artworks = $response['data'];
            $pagination = $response['pagination'] ?? null;
        } elseif (is_array($response) && !isset($response['success'])) {
            $artworks = $response;
        }

        $artworks = $this->normalizeArtworksData($artworks);

        return view('marketplace.index', [
            'artworks' => $artworks,
            'pagination' => $pagination,
            'categories' => $categories['data'] ?? [],
            'currentFilters' => $params
        ]);
    }

    /**
     * Afficher les détails d'une œuvre
     */
    public function show($id)
    {
        $response = $this->apiService->getArtwork($id);

        if (!$response['success']) {
            return redirect()->route('marketplace.index')
                ->with('error', 'Œuvre non trouvée');
        }

        $artwork = $response['data'];
        $artwork = $this->normalizeArtworkData($artwork);

        // Récupérer les œuvres similaires
        $similarResponse = $this->apiService->getArtworks([
            'category_id' => $artwork['category_id'] ?? null,
            'per_page' => 4
        ]);

        $similarArtworks = $similarResponse['data'] ?? [];
        $similarArtworks = $this->normalizeArtworksData($similarArtworks);

        return view('marketplace.show', [
            'artwork' => $artwork,
            'similarArtworks' => $similarArtworks
        ]);
    }

    /**
     * Rechercher des œuvres
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->route('marketplace.index');
        }

        $response = $this->apiService->searchArtworks($query);
        $artworks = $response['data'] ?? [];
        $artworks = $this->normalizeArtworksData($artworks);

        return view('marketplace.search', [
            'artworks' => $artworks,
            'query' => $query,
            'pagination' => $response['pagination'] ?? null
        ]);
    }

    /**
     * Liker/Unliker une œuvre (AJAX)
     */
    public function toggleLike(Request $request, $id)
    {
        if (!$this->apiService->isAuthenticated()) {
            return response()->json([
                'success' => false,
                'requires_login' => true,
                'message' => 'Veuillez vous connecter'
            ], 401);
        }

        $response = $this->apiService->toggleLike($id);
        
        return response()->json($response);
    }

    /**
     * Télécharger une œuvre (AJAX)
     */
    public function download(Request $request, $id)
    {
        // Récupérer les informations de l'œuvre
        $response = $this->apiService->getArtwork($id);

        if (!$response['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Œuvre non trouvée'
            ], 404);
        }

        $artwork = $response['data'];

        // Vérifier si l'œuvre est téléchargeable
        if (!($artwork['is_downloadable'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => 'Cette œuvre n\'est pas téléchargeable'
            ], 403);
        }

        // Si l'œuvre est gratuite, autoriser le téléchargement
        $isFree = ($artwork['current_price'] ?? $artwork['price'] ?? 0) == 0;

        if (!$isFree) {
            // Pour les œuvres payantes, vérifier l'authentification
            if (!$this->apiService->isAuthenticated()) {
                return response()->json([
                    'success' => false,
                    'requires_login' => true,
                    'message' => 'Vous devez être connecté pour télécharger cette œuvre'
                ], 401);
            }

            // Vérifier si l'utilisateur a acheté l'œuvre
            // TODO: Implémenter la vérification d'achat via l'API
            // Pour l'instant, on retourne une erreur
            return response()->json([
                'success' => false,
                'message' => 'Vous devez acheter cette œuvre pour la télécharger'
            ], 403);
        }

        // Construire l'URL de téléchargement
        $baseUrl = config('services.ayira_api.url');
        $baseUrl = str_replace('/api', '', $baseUrl);

        // Déterminer le fichier à télécharger
        $downloadUrl = null;
        $filename = null;

        if (!empty($artwork['main_image'])) {
            if (str_starts_with($artwork['main_image'], 'http')) {
                $downloadUrl = $artwork['main_image'];
            } else {
                $downloadUrl = $baseUrl . '/storage/' . $artwork['main_image'];
            }
            $filename = basename($artwork['main_image']);
        } elseif (!empty($artwork['model_3d_glb'])) {
            $downloadUrl = $baseUrl . '/storage/' . $artwork['model_3d_glb'];
            $filename = basename($artwork['model_3d_glb']);
        }

        if (!$downloadUrl) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun fichier disponible pour le téléchargement'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'download_url' => $downloadUrl,
            'filename' => $filename,
            'message' => 'Téléchargement prêt'
        ]);
    }

    /**
     * Afficher les œuvres likées par l'utilisateur
     */
    public function likes()
    {
        $response = $this->apiService->getUserLikes();
        $artworks = $response['data'] ?? [];
        $artworks = $this->normalizeArtworksData($artworks);

        return view('marketplace.likes', [
            'artworks' => $artworks,
            'pagination' => $response['pagination'] ?? null
        ]);
    }

    /**
     * Afficher par catégorie
     */
    public function category($categoryId)
    {
        $params = [
            'category_id' => $categoryId,
            'per_page' => 20
        ];

        $response = $this->apiService->getArtworks($params);
        $categories = $this->apiService->getCategories();

        $artworks = $response['data'] ?? [];
        $artworks = $this->normalizeArtworksData($artworks);

        $currentCategory = collect($categories['data'] ?? [])
            ->firstWhere('id', $categoryId);

        return view('marketplace.category', [
            'artworks' => $artworks,
            'pagination' => $response['pagination'] ?? null,
            'category' => $currentCategory,
            'categories' => $categories['data'] ?? []
        ]);
    }

    /**
     * Filtrer par type
     */
    public function type($type)
    {
        $params = [
            'type' => $type,
            'per_page' => 20
        ];

        $response = $this->apiService->getArtworks($params);
        $artworks = $response['data'] ?? [];
        $artworks = $this->normalizeArtworksData($artworks);

        $typeNames = [
            'digital' => 'Art Numérique',
            'audio' => 'Œuvres Audio',
            'video' => 'Vidéos',
            '3d_model' => 'Modèles 3D',
            'plastic' => 'Arts Plastiques'
        ];

        return view('marketplace.type', [
            'artworks' => $artworks,
            'pagination' => $response['pagination'] ?? null,
            'type' => $type,
            'typeName' => $typeNames[$type] ?? $type
        ]);
    }

    /**
     * ✅ HELPER: Normaliser les données complètes d'UN artwork
     */
protected function normalizeArtworkData($artwork)
    {
        if (!is_array($artwork)) {
            return $artwork;
        }

        // Normaliser les images
        $artwork = $this->normalizeArtworkImages($artwork);

        // ✅ Normaliser le prix actuel
        if (!isset($artwork['current_price'])) {
            if (isset($artwork['is_on_promotion']) && $artwork['is_on_promotion'] && isset($artwork['promo_price'])) {
                $artwork['current_price'] = $artwork['promo_price'];
            } else {
                $artwork['current_price'] = $artwork['price'] ?? 0;
            }
        }

        // ✅ Déterminer si l'œuvre est gratuite
        if (!isset($artwork['is_free'])) {
            $artwork['is_free'] = ($artwork['current_price'] ?? 0) == 0;
        }

        // ✅ Déterminer la disponibilité
        if (!isset($artwork['is_available'])) {
            $artwork['is_available'] = ($artwork['is_active'] ?? true) && 
                                       (($artwork['is_unlimited'] ?? false) || ($artwork['stock'] ?? 0) > 0);
        }

        // ✅ Normaliser les informations de l'artiste AVEC NATIONALITÉ
        if (isset($artwork['artist']) && is_array($artwork['artist'])) {
            $artwork['author_name'] = $artwork['artist']['name'] ?? $artwork['author_name'] ?? 'Artiste Anonyme';
            $artwork['author_bio'] = $artwork['artist']['bio'] ?? $artwork['author_bio'] ?? null;
            
            // ✅ CORRECTION: Récupérer la vraie nationalité
            $artwork['author_country'] = $artwork['artist']['nationality'] ??  // PRIORITÉ 1
                                        $artwork['artist']['pays'] ??          // PRIORITÉ 2
                                        $artwork['artist']['country'] ??       // PRIORITÉ 3
                                        $artwork['author_country'] ??          // PRIORITÉ 4
                                        'Non spécifiée';                       // Par défaut
            
            $artwork['author_photo'] = $artwork['artist']['photo_url'] ?? $artwork['artist']['photo'] ?? null;
        }

        // ✅ Assurer les valeurs par défaut
        $artwork['title'] = $artwork['title'] ?? 'Sans titre';
        $artwork['description'] = $artwork['description'] ?? 'Aucune description disponible';
        $artwork['category_name'] = $artwork['category']['name'] ?? $artwork['category_name'] ?? 'Art';
        
        return $artwork;
    }

    /**
     * 🔧 HELPER: Normaliser les URLs d'images pour UN artwork
     */
    protected function normalizeArtworkImages($artwork)
    {
        if (!is_array($artwork)) {
            return $artwork;
        }

        $baseUrl = config('services.ayira_api.url');
        $baseUrl = str_replace('/api', '', $baseUrl);

        // ✅ NORMALISER L'IMAGE DE L'ŒUVRE
        $imageFields = ['main_image', 'main_image_url', 'image', 'image_url', 'thumbnail'];

        foreach ($imageFields as $field) {
            if (isset($artwork[$field]) && !empty($artwork[$field])) {
                $imagePath = $artwork[$field];
                
                if (str_starts_with($imagePath, 'http')) {
                    $artwork['main_image_url'] = $imagePath;
                    break;
                }
                
                if (str_starts_with($imagePath, 'storage/')) {
                    $artwork['main_image_url'] = $baseUrl . '/' . $imagePath;
                    break;
                } elseif (str_starts_with($imagePath, '/storage/')) {
                    $artwork['main_image_url'] = $baseUrl . $imagePath;
                    break;
                } else {
                    $artwork['main_image_url'] = $baseUrl . '/storage/' . $imagePath;
                    break;
                }
            }
        }

        if (!isset($artwork['main_image_url'])) {
            $title = $artwork['title'] ?? 'AYIRA';
            $artwork['main_image_url'] = 'https://via.placeholder.com/400x280/1a1a1a/F39C12?text=' . urlencode($title);
        }

        // ✅ NORMALISER LA PHOTO DE L'ARTISTE
        if (isset($artwork['artist']) && is_array($artwork['artist'])) {
            if (!empty($artwork['artist']['photo'])) {
                $photoPath = $artwork['artist']['photo'];
                
                // Si c'est déjà une URL complète
                if (str_starts_with($photoPath, 'http')) {
                    $artwork['artist']['photo_url'] = $photoPath;
                } 
                // Si le chemin commence par 'storage/'
                elseif (str_starts_with($photoPath, 'storage/')) {
                    $artwork['artist']['photo_url'] = $baseUrl . '/' . $photoPath;
                } 
                // Si le chemin commence par '/storage/'
                elseif (str_starts_with($photoPath, '/storage/')) {
                    $artwork['artist']['photo_url'] = $baseUrl . $photoPath;
                } 
                // Si le chemin commence par 'artists/' ou autre
                else {
                    $artwork['artist']['photo_url'] = $baseUrl . '/storage/' . $photoPath;
                }
            } else {
                // Fallback vers UI Avatars
                $artistName = $artwork['artist']['name'] ?? 'Artiste';
                $artwork['artist']['photo_url'] = 'https://ui-avatars.com/api/?name=' . urlencode($artistName) . '&size=80&background=F39C12&color=fff';
            }
            
            // Copier photo_url vers author_photo pour compatibilité
            $artwork['author_photo'] = $artwork['artist']['photo_url'];
        } else {
            // Pas d'artiste défini, créer un avatar par défaut
            $artistName = $artwork['author_name'] ?? 'Artiste';
            $artwork['author_photo'] = 'https://ui-avatars.com/api/?name=' . urlencode($artistName) . '&size=80&background=F39C12&color=fff';
        }

        // ✅ NORMALISER LES AUDIOS (URLs complètes)
        if (!empty($artwork['audios']) && is_array($artwork['audios'])) {
            $artwork['audios'] = array_map(function($audio) use ($baseUrl) {
                // Normaliser le fichier audio
                if (!empty($audio['audio_file'])) {
                    $audioPath = $audio['audio_file'];
                    
                    // Si c'est déjà une URL complète
                    if (str_starts_with($audioPath, 'http')) {
                        $audio['audio_file'] = $audioPath;
                    } 
                    // Si le chemin commence par 'storage/'
                    elseif (str_starts_with($audioPath, 'storage/')) {
                        $audio['audio_file'] = $baseUrl . '/' . $audioPath;
                    } 
                    // Si le chemin commence par '/storage/'
                    elseif (str_starts_with($audioPath, '/storage/')) {
                        $audio['audio_file'] = $baseUrl . $audioPath;
                    } 
                    // Sinon ajouter /storage/ au début
                    else {
                        $audio['audio_file'] = $baseUrl . '/storage/' . $audioPath;
                    }
                }
                
                // ✅ Normaliser l'image de couverture de l'audio (artwork)
                if (!empty($audio['artwork'])) {
                    $artworkPath = $audio['artwork'];
                    
                    if (str_starts_with($artworkPath, 'http')) {
                        $audio['artwork_url'] = $artworkPath;
                    } 
                    elseif (str_starts_with($artworkPath, 'storage/')) {
                        $audio['artwork_url'] = $baseUrl . '/' . $artworkPath;
                    } 
                    elseif (str_starts_with($artworkPath, '/storage/')) {
                        $audio['artwork_url'] = $baseUrl . $artworkPath;
                    } 
                    else {
                        $audio['artwork_url'] = $baseUrl . '/storage/' . $artworkPath;
                    }
                } else {
                    // Fallback image si pas d'artwork
                    $audio['artwork_url'] = 'https://via.placeholder.com/400x400/1a1a1a/F39C12?text=Audio';
                }
                
                return $audio;
            }, $artwork['audios']);
        }

        // ✅ NORMALISER LES MÉDIAS (URLs complètes pour vidéos)
        if (!empty($artwork['media']) && is_array($artwork['media'])) {
            $artwork['media'] = array_map(function($media) use ($baseUrl) {
                if (!empty($media['file_path'])) {
                    $mediaPath = $media['file_path'];
                    
                    // Si c'est déjà une URL complète
                    if (str_starts_with($mediaPath, 'http')) {
                        $media['file_path'] = $mediaPath;
                    } 
                    // Si le chemin commence par 'storage/'
                    elseif (str_starts_with($mediaPath, 'storage/')) {
                        $media['file_path'] = $baseUrl . '/' . $mediaPath;
                    } 
                    // Si le chemin commence par '/storage/'
                    elseif (str_starts_with($mediaPath, '/storage/')) {
                        $media['file_path'] = $baseUrl . $mediaPath;
                    } 
                    // Sinon ajouter /storage/ au début
                    else {
                        $media['file_path'] = $baseUrl . '/storage/' . $mediaPath;
                    }
                }
                
                return $media;
            }, $artwork['media']);
        }

        return $artwork;
    }

    /**
     * 🔧 HELPER: Normaliser les données pour PLUSIEURS artworks
     */
    protected function normalizeArtworksData($artworks)
    {
        if (!is_array($artworks)) {
            return [];
        }

        return array_map(function($artwork) {
            return $this->normalizeArtworkData($artwork);
        }, $artworks);
    }
}