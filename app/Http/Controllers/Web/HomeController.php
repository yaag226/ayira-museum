<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    protected $apiService;

    public function __construct(AyiraApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Page d'accueil avec collections en vedette
     */
    public function index()
    {
        // Récupérer les œuvres en vedette
        $featuredArtworks = $this->apiService->getArtworks([
            'featured' => true,
            'per_page' => 6
        ]);

        // Récupérer les catégories
        $categories = $this->apiService->getCategories();

        // Récupérer les visites virtuelles en vedette
        $virtualTours = $this->apiService->getFeaturedTours();

        // 🆕 Récupérer les événements à venir EN VEDETTE
        Log::info('🏠 HOME: Fetching featured upcoming events');
        
        $upcomingEvents = $this->apiService->getFeaturedEvents([
            'status' => 'upcoming',
            'per_page' => 6
        ]);
        
        Log::info('🏠 HOME: Events response', [
            'success' => $upcomingEvents['success'] ?? false,
            'has_data' => isset($upcomingEvents['data']),
            'count' => isset($upcomingEvents['data']) ? count($upcomingEvents['data']) : 0,
            'raw_response' => $upcomingEvents
        ]);
        
        // Si aucun événement featured, essayer TOUS les événements upcoming
        if (empty($upcomingEvents['data'])) {
            Log::warning('⚠️ No featured events found, trying all upcoming events');
            
            $upcomingEvents = $this->apiService->getEvents([
                'status' => 'upcoming',
                'per_page' => 6
            ]);
            
            Log::info('🏠 HOME: All upcoming events fallback', [
                'count' => isset($upcomingEvents['data']) ? count($upcomingEvents['data']) : 0
            ]);
        }

        return view('home', [
            'featuredArtworks' => $featuredArtworks['data'] ?? [],
            'categories' => $categories['data'] ?? [],
            'virtualTours' => $virtualTours['data'] ?? [],
            'upcomingEvents' => $upcomingEvents['data'] ?? []
        ]);
    }

    /**
     * Page À propos
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Page Contact
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Traiter le formulaire de contact
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Ici tu pourrais envoyer un email ou sauvegarder dans une DB
        
        return back()->with('success', 'Votre message a été envoyé avec succès!');
    }
}