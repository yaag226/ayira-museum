<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class AuthWebController extends Controller
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegisterForm()
    {
        // Si déjà connecté, rediriger vers le profil
        if ($this->api->isAuthenticated()) {
            return redirect()->route('profile.index');
        }

        return view('auth.register');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'pseudo' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'pays' => 'required|string|max:100',
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|same:password',
            'invitation_code' => 'nullable|string'
        ], [
            'name.required' => 'Le nom complet est obligatoire',
            'pseudo.required' => 'Le pseudo est obligatoire',
            'email.required' => 'L\'adresse email est obligatoire',
            'email.email' => 'Veuillez saisir une adresse email valide',
            'pays.required' => 'Le pays est obligatoire',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
            'password_confirmation.same' => 'Les mots de passe ne correspondent pas'
        ]);

        try {
            // Appeler l'API pour inscription
            $response = $this->api->register([
                'nom_complet' => $validated['name'],
                'pseudo' => $validated['pseudo'],
                'email' => $validated['email'],
                'pays' => $validated['pays'],
                'password' => $validated['password'],
                'invitation_code' => $validated['invitation_code'] ?? null
            ]);

            if (!$response['success']) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->with('error', $response['message'] ?? 'Erreur lors de l\'inscription');
            }

            // Stocker les infos en session pour la vérification
            Session::put('temp_user_id', $response['temp_user_id']);
            Session::put('email', $validated['email']);
            Session::put('registration_data', [
                'name' => $validated['name'],
                'email' => $validated['email']
            ]);

            Log::info('REGISTRATION_SUCCESS_WEB', [
                'email' => $validated['email'],
                'temp_user_id' => $response['temp_user_id']
            ]);

            return redirect()
                ->route('verify.show')
                ->with('success', 'Code de vérification envoyé ! Vérifiez votre email.');

        } catch (\Exception $e) {
            Log::error('REGISTRATION_WEB_ERROR', [
                'error' => $e->getMessage(),
                'email' => $validated['email']
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Erreur lors de l\'inscription. Veuillez réessayer.');
        }
    }

    /**
     * Afficher le formulaire de vérification d'email
     */
    public function showVerifyForm()
    {
        if (!Session::has('temp_user_id')) {
            return redirect()->route('register')
                ->with('error', 'Session expirée. Veuillez recommencer l\'inscription.');
        }

        return view('auth.verify-email');
    }

    /**
     * Vérifier le code email
     */
    public function verifyEmail(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|size:6'
        ], [
            'code.required' => 'Le code de vérification est obligatoire',
            'code.size' => 'Le code doit contenir 6 chiffres'
        ]);

        $tempUserId = Session::get('temp_user_id');

        if (!$tempUserId) {
            return back()->with('error', 'Session expirée. Veuillez recommencer l\'inscription.');
        }

        try {
            $response = $this->api->verifyEmail($tempUserId, $validated['code']);

            if (!$response['success']) {
                return back()->with('error', $response['message'] ?? 'Code invalide ou expiré');
            }

            // Vérification réussie - connexion automatique
            if (isset($response['token'])) {
                $this->api->setToken($response['token']);
                Session::put('user', $response['user']);
                Session::forget(['temp_user_id', 'email', 'registration_data']);

                Log::info('EMAIL_VERIFIED_AUTO_LOGIN_WEB', [
                    'user_id' => $response['user']['id'],
                    'email' => $response['user']['email']
                ]);

                return redirect()
                    ->route('marketplace.index')
                    ->with('success', '🎉 Compte créé avec succès ! Bienvenue sur AYIRA.');
            }

            return redirect()
                ->route('login')
                ->with('success', 'Email vérifié ! Vous pouvez maintenant vous connecter.');

        } catch (\Exception $e) {
            Log::error('VERIFY_EMAIL_WEB_ERROR', [
                'error' => $e->getMessage(),
                'temp_user_id' => $tempUserId
            ]);

            return back()->with('error', 'Erreur lors de la vérification. Veuillez réessayer.');
        }
    }

    /**
     * Renvoyer le code de vérification
     */
    public function resendVerification(Request $request)
    {
        $tempUserId = Session::get('temp_user_id');

        if (!$tempUserId) {
            return response()->json([
                'success' => false,
                'message' => 'Session expirée'
            ], 400);
        }

        try {
            $response = $this->api->resendVerification($tempUserId);

            return response()->json([
                'success' => $response['success'],
                'message' => $response['message'] ?? 'Code renvoyé avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('RESEND_VERIFICATION_WEB_ERROR', [
                'error' => $e->getMessage(),
                'temp_user_id' => $tempUserId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du code'
            ], 500);
        }
    }

    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        // Si déjà connecté, rediriger vers le profil
        if ($this->api->isAuthenticated()) {
            return redirect()->route('profile.index');
        }

        return view('auth.login');
    }

    /**
     * ✅ CORRECTION : Traiter la connexion avec nom_complet OU pseudo
     */
    public function login(Request $request)
    {
        // ✅ CHANGEMENT : Valider identifier (nom_complet ou pseudo)
        $validated = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string'
        ], [
            'identifier.required' => 'Le nom complet ou pseudo est obligatoire',
            'password.required' => 'Le mot de passe est obligatoire'
        ]);

        try {
            // ✅ CORRECTION : Appeler directement l'API avec identifier
            $response = $this->api->login($validated['identifier'], $validated['password']);

            if (!$response['success']) {
                Log::warning('LOGIN_FAILED_WEB', [
                    'identifier' => $validated['identifier'],
                    'message' => $response['message'] ?? 'Identifiants incorrects'
                ]);
                
                return back()
                    ->withInput($request->only('identifier'))
                    ->with('error', 'Nom complet/pseudo ou mot de passe incorrect');
            }

            // Connexion réussie
            $this->api->setToken($response['token']);
            Session::put('user', $response['user']);

            // Gérer "Se souvenir de moi"
            if ($request->has('remember')) {
                Session::put('remember_token', $response['token']);
            }

            Log::info('LOGIN_SUCCESS_WEB', [
                'user_id' => $response['user']['id'],
                'nom_complet' => $response['user']['nom_complet'],
                'email' => $response['user']['email']
            ]);

            // Rediriger vers la page prévue ou le marketplace
            $intendedUrl = Session::pull('url.intended', route('marketplace.index'));
            
            return redirect($intendedUrl)
                ->with('success', '🎉 Connexion réussie ! Bienvenue ' . $response['user']['nom_complet']);

        } catch (\Exception $e) {
            Log::error('LOGIN_WEB_ERROR', [
                'error' => $e->getMessage(),
                'identifier' => $validated['identifier'],
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput($request->only('identifier'))
                ->with('error', 'Erreur lors de la connexion. Veuillez réessayer.');
        }
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        try {
            // Appeler l'API pour logout si token existe
            if ($this->api->isAuthenticated()) {
                $this->api->post('auth/logout');
            }

            // Nettoyer la session
            $this->api->logout();
            Session::flush();

            Log::info('LOGOUT_SUCCESS_WEB', [
                'ip' => $request->ip()
            ]);

            return redirect()
                ->route('home')
                ->with('success', 'Déconnexion réussie');

        } catch (\Exception $e) {
            Log::error('LOGOUT_WEB_ERROR', [
                'error' => $e->getMessage()
            ]);

            // Forcer le nettoyage même en cas d'erreur
            $this->api->logout();
            Session::flush();

            return redirect()->route('home');
        }
    }

    /**
     * Vérifier un code d'invitation (AJAX)
     */
    public function checkInvitation($code)
    {
        try {
            $response = $this->api->get("invitation/{$code}");

            if ($response['success']) {
                return response()->json([
                    'success' => true,
                    'inviter' => $response['inviter']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Code d\'invitation invalide'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la vérification'
            ], 500);
        }
    }
}