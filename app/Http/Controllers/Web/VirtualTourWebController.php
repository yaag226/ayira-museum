<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VirtualTourWebController extends Controller
{
    protected $apiService;

    public function __construct(AyiraApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Liste des visites virtuelles
     */
    public function index()
    {
        try {
            // Récupérer toutes les visites
            $response = $this->apiService->getVirtualTours();
            
            // Récupérer les visites en vedette
            $featuredResponse = $this->apiService->getFeaturedTours();
            
            // Log pour debug
            Log::info('🏛️ Virtual Tours Index', [
                'tours_count' => isset($response['data']) ? count($response['data']) : 0,
                'featured_count' => isset($featuredResponse['data']) ? count($featuredResponse['data']) : 0,
                'response_success' => $response['success'] ?? false
            ]);
            
            // Vérifier les réponses
            $tours = [];
            $featuredTours = [];
            
            if (isset($response['success']) && $response['success'] && isset($response['data'])) {
                $tours = $response['data'];
            }
            
            if (isset($featuredResponse['success']) && $featuredResponse['success'] && isset($featuredResponse['data'])) {
                $featuredTours = $featuredResponse['data'];
            }
            
            return view('virtual-tours.index', [
                'tours' => $tours,
                'featuredTours' => $featuredTours
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Virtual Tours Index Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return view('virtual-tours.index', [
                'tours' => [],
                'featuredTours' => []
            ])->with('error', 'Erreur lors du chargement des visites virtuelles');
        }
    }

    /**
     * Détails d'une visite virtuelle
     */
    public function show($id)
    {
        try {
            $response = $this->apiService->getVirtualTour($id);
            
            Log::info('🏛️ Virtual Tour Show', [
                'tour_id' => $id,
                'success' => $response['success'] ?? false,
                'has_data' => isset($response['data'])
            ]);
            
            if (!isset($response['success']) || !$response['success']) {
                return redirect()->route('virtual-tours.index')
                    ->with('error', $response['message'] ?? 'Visite virtuelle non trouvée');
            }
            
            if (!isset($response['data'])) {
                return redirect()->route('virtual-tours.index')
                    ->with('error', 'Données de la visite virtuelle introuvables');
            }
            
            return view('virtual-tours.show', [
                'tour' => $response['data']
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Virtual Tour Show Error', [
                'tour_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('virtual-tours.index')
                ->with('error', 'Erreur lors du chargement de la visite virtuelle');
        }
    }

    /**
     * Lancer la visite en VR/360
     */
    public function launch($id)
    {
        try {
            $response = $this->apiService->getVirtualTour($id);
            
            Log::info('🥽 Virtual Tour Launch', [
                'tour_id' => $id,
                'success' => $response['success'] ?? false
            ]);
            
            if (!isset($response['success']) || !$response['success']) {
                return redirect()->route('virtual-tours.index')
                    ->with('error', $response['message'] ?? 'Visite virtuelle non trouvée');
            }
            
            if (!isset($response['data'])) {
                return redirect()->route('virtual-tours.index')
                    ->with('error', 'Données de la visite virtuelle introuvables');
            }
            
            return view('virtual-tours.launch', [
                'tour' => $response['data']
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Virtual Tour Launch Error', [
                'tour_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('virtual-tours.index')
                ->with('error', 'Erreur lors du lancement de la visite virtuelle');
        }
    }
}