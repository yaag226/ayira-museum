<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\AyiraApiService;

class ApiTokenMiddleware
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // ✅ VÉRIFIER SI L'UTILISATEUR EST AUTHENTIFIÉ
        if (!$this->api->isAuthenticated()) {
            // ✅ DISTINCTION ENTRE REQUÊTE AJAX ET REQUÊTE NORMALE
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                // 🔴 REQUÊTE AJAX : Retourner une réponse JSON avec code 401
                return response()->json([
                    'success' => false,
                    'requires_login' => true,
                    'message' => 'Vous devez être connecté pour effectuer cette action',
                    'redirect_url' => route('login')
                ], 401);
            }
            
            // 🔴 REQUÊTE NORMALE : Rediriger vers la page de connexion
            Session::put('url.intended', $request->fullUrl());
            
            return redirect()
                ->route('login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page');
        }

        // ✅ VÉRIFIER QUE LES INFORMATIONS UTILISATEUR SONT EN SESSION
        if (!Session::has('user')) {
            try {
                // Récupérer les informations utilisateur depuis l'API
                $response = $this->api->get('user');
                
                if ($response['success']) {
                    Session::put('user', $response['user']);
                } else {
                    // Token invalide, déconnecter
                    $this->api->logout();
                    Session::flush();
                    
                    // ✅ DISTINCTION AJAX/NORMAL
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'requires_login' => true,
                            'message' => 'Session expirée. Veuillez vous reconnecter',
                            'redirect_url' => route('login')
                        ], 401);
                    }
                    
                    return redirect()
                        ->route('login')
                        ->with('error', 'Session expirée. Veuillez vous reconnecter');
                }
            } catch (\Exception $e) {
                // Erreur API, déconnecter
                $this->api->logout();
                Session::flush();
                
                // ✅ DISTINCTION AJAX/NORMAL
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'requires_login' => true,
                        'message' => 'Erreur d\'authentification. Veuillez vous reconnecter',
                        'redirect_url' => route('login')
                    ], 401);
                }
                
                return redirect()
                    ->route('login')
                    ->with('error', 'Erreur d\'authentification. Veuillez vous reconnecter');
            }
        }

        return $next($request);
    }
}