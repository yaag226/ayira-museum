<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * Afficher le profil utilisateur
     */
    public function index()
    {
        $user = session('user');
        
        // Récupérer les informations de coins si disponibles
        $coinsInfo = null;
        try {
            $response = $this->api->getCoinsInfo();
            if ($response['success']) {
                $coinsInfo = $response['data'];
            }
        } catch (\Exception $e) {
            // Ignorer l'erreur, on affichera juste sans les infos de coins
        }
        
        return view('profile.index', [
            'user' => $user,
            'coinsInfo' => $coinsInfo
        ]);
    }

    /**
     * Afficher le tableau de bord
     */
    public function dashboard()
    {
        $response = $this->api->getCoinsInfo();
        
        if (!$response['success']) {
            return redirect()->route('marketplace.index')
                ->withErrors(['error' => 'Impossible de charger vos informations']);
        }

        $coinsData = $response['data'] ?? [];

        return view('profile.dashboard', [
            'coinsInfo' => $coinsData,
            'totalOrders' => 0,
            'totalSpent' => 0,
            'totalLikes' => 0,
            'memberSince' => 'N/A',
            'recentOrders' => []
        ]);
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Mettre à jour le profil
     */
    public function update(Request $request)
    {
        $response = $this->api->updateProfile([
            'pseudo' => $request->pseudo,
            'pays' => $request->pays,
            'customization_data' => [
                'email_notifications' => $request->has('email_notifications'),
                'newsletter' => $request->has('newsletter')
            ]
        ]);

        if (!$response['success']) {
            return redirect()->back()
                ->withErrors(['error' => $response['message']]);
        }

        // Mettre à jour la session
        $user = session('user');
        $user['pseudo'] = $request->pseudo;
        $user['pays'] = $request->pays;
        session(['user' => $user]);

        return redirect()->route('profile.dashboard')
            ->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * Afficher les pièces AYIRA
     */
    public function coins()
    {
        $response = $this->api->getCoinsInfo();

        if (!$response['success']) {
            return redirect()->back()
                ->withErrors(['error' => 'Impossible de charger vos pièces']);
        }

        return view('profile.coins', [
            'coinsInfo' => $response['data'] ?? []
        ]);
    }

    /**
     * Afficher le programme de parrainage
     */
    public function referral()
    {
        $response = $this->api->getCoinsInfo();

        if (!$response['success']) {
            return redirect()->back()
                ->withErrors(['error' => 'Impossible de charger vos informations de parrainage']);
        }

        return view('profile.referral', [
            'coinsInfo' => $response['data'] ?? []
        ]);
    }

    /**
     * Afficher les téléchargements
     */
    public function downloads()
    {
        // Récupérer les téléchargements depuis l'API
        // À implémenter selon votre backend API

        return view('profile.downloads', [
            'downloads' => [],
            'totalDownloads' => 0
        ]);
    }
}