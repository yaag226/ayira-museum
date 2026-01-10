<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\MarketplaceController;
use App\Http\Controllers\Web\CartWebController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\VirtualTourWebController;
use App\Http\Controllers\Web\DownloadWebController;
use App\Http\Controllers\Web\EventWebController;

/*
|--------------------------------------------------------------------------
| AYIRA - Routes Web du Site Client
|--------------------------------------------------------------------------
| Routes pour le site web Laravel qui communique avec le backend API
*/

// ====================================================
// 🏠 PAGES PUBLIQUES
// ====================================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// ====================================================
// 🔐 AUTHENTIFICATION
// ====================================================

Route::prefix('auth')->group(function () {
    // Inscription
    Route::get('/register', [AuthWebController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthWebController::class, 'register'])->name('register.submit');
    
    // Vérification email
    Route::get('/verify-email', [AuthWebController::class, 'showVerifyForm'])->name('verify.show');
    Route::post('/verify-email', [AuthWebController::class, 'verifyEmail'])->name('verify.submit');
    Route::post('/resend-verification', [AuthWebController::class, 'resendVerification'])->name('verify.resend');
    
    // Connexion
    Route::get('/login', [AuthWebController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login'])->name('login.submit');
});

// Déconnexion
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout')->middleware('api.token');

// Vérifier code invitation (AJAX)
Route::get('/invitation/{code}', [AuthWebController::class, 'checkInvitation'])->name('invitation.check');

// ====================================================
// 🎨 MARKETPLACE
// ====================================================

Route::prefix('marketplace')->name('marketplace.')->group(function () {
    // Liste des œuvres
    Route::get('/', [MarketplaceController::class, 'index'])->name('index');
    
    // Recherche
    Route::get('/search', [MarketplaceController::class, 'search'])->name('search');
    
    // Par catégorie
    Route::get('/category/{id}', [MarketplaceController::class, 'category'])->name('category');
    
    // Par type
    Route::get('/type/{type}', [MarketplaceController::class, 'type'])->name('type');
    
    // Détails d'une œuvre
    Route::get('/artwork/{id}', [MarketplaceController::class, 'show'])->name('show');
    
    // Actions authentifiées
    Route::middleware('api.token')->group(function () {
        // Like/Unlike
        Route::post('/artwork/{id}/like', [MarketplaceController::class, 'toggleLike'])->name('like');
        
        // Mes likes
        Route::get('/likes', [MarketplaceController::class, 'likes'])->name('likes');
    });
});

// ====================================================
// 🛒 PANIER & COMMANDES
// ====================================================

Route::middleware('api.token')->group(function () {
    
    // Panier
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartWebController::class, 'index'])->name('index');
        Route::post('/add', [CartWebController::class, 'add'])->name('add');
        Route::put('/update/{itemId}', [CartWebController::class, 'update'])->name('update');
        Route::delete('/remove/{itemId}', [CartWebController::class, 'remove'])->name('remove');
        Route::delete('/clear', [CartWebController::class, 'clear'])->name('clear');
        
        // Checkout
        Route::get('/checkout', [CartWebController::class, 'checkoutForm'])->name('checkout.form');
        Route::post('/checkout', [CartWebController::class, 'checkout'])->name('checkout.submit');
    });
    
    // Commandes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [CartWebController::class, 'orders'])->name('index');
        Route::get('/{orderNumber}', [CartWebController::class, 'showOrder'])->name('show');
    });
});

// ====================================================
// 👤 PROFIL UTILISATEUR
// ====================================================

Route::middleware('api.token')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/update', [ProfileController::class, 'update'])->name('update');
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/coins', [ProfileController::class, 'coins'])->name('coins');
    Route::get('/referral', [ProfileController::class, 'referral'])->name('referral');
    Route::get('/downloads', [ProfileController::class, 'downloads'])->name('downloads');
});

// ====================================================
// 📥 TÉLÉCHARGEMENTS (Routes consolidées)
// ====================================================

Route::middleware('api.token')->prefix('downloads')->name('downloads.')->group(function () {
    
    // ✅ 1. Routes spécifiques EN PREMIER (file, zip, check, info)
    
    // Télécharger un fichier spécifique
    Route::get('{artworkId}/file/{fileName}', [DownloadWebController::class, 'downloadFile'])
        ->name('file')
        ->where('fileName', '.*'); // Accepte tous les caractères dans le nom de fichier
    
    // Télécharger tous les fichiers en ZIP
    Route::get('{artworkId}/zip', [DownloadWebController::class, 'downloadAll'])
        ->name('zip');
    
    // API AJAX: Vérifier les permissions
    Route::get('{artworkId}/check', [DownloadWebController::class, 'checkPermission'])
        ->name('check');
    
    // API AJAX: Obtenir les infos détaillées
    Route::get('{artworkId}/info', [DownloadWebController::class, 'getInfo'])
        ->name('info');
    
    // ✅ 2. Route générale EN DERNIER (pour éviter les conflits)
    
    // Page de téléchargement
    Route::get('{artworkId}', [DownloadWebController::class, 'show'])
        ->name('show')
        ->where('artworkId', '[0-9]+'); // Uniquement des chiffres
});

// ====================================================
// 🥽 VISITES VIRTUELLES
// ====================================================

Route::prefix('virtual-tours')->name('virtual-tours.')->group(function () {
    Route::get('/', [VirtualTourWebController::class, 'index'])->name('index');
    Route::get('/{id}', [VirtualTourWebController::class, 'show'])->name('show');
    Route::get('/{id}/launch', [VirtualTourWebController::class, 'launch'])->name('launch');
});

// ====================================================
// 📅 ÉVÉNEMENTS
// ====================================================

Route::prefix('events')->name('events.')->group(function () {
    // Liste de tous les événements
    Route::get('/', [EventWebController::class, 'index'])->name('index');
    
    // Événements à venir
    Route::get('/upcoming', [EventWebController::class, 'upcoming'])->name('upcoming');
    
    // Événements passés
    Route::get('/past', [EventWebController::class, 'past'])->name('past');
    
    // Détails d'un événement
    Route::get('/{id}', [EventWebController::class, 'show'])->name('show');
    
    // Lancer l'événement dans le métaverse
    Route::get('/{id}/launch', [EventWebController::class, 'launch'])->name('launch');
});

// ====================================================
// 🎮 MÉTAVERSE (Unity WebGL)
// ====================================================

Route::get('/metaverse', function () {
    return view('metaverse');
})->name('metaverse');

// ====================================================
// 📱 API POUR UNITY (si nécessaire)
// ====================================================

Route::prefix('api/unity')->name('api.unity.')->group(function () {
    // Données du musée pour Unity
    Route::get('/museum-data', function () {
        $api = new \App\Services\AyiraApiService();
        $artworks = $api->get('artworks', ['per_page' => 100]);
        
        return response()->json([
            'success' => true,
            'artworks' => $artworks['data'] ?? [],
            'timestamp' => now()->toISOString()
        ]);
    })->name('museum.data');
    
    // Détails d'une œuvre pour Unity
    Route::get('/artwork/{id}', function ($id) {
        $api = new \App\Services\AyiraApiService();
        $response = $api->get("artworks/{$id}");
        
        return response()->json($response);
    })->name('artwork.details');
    
    // Détails d'un événement pour Unity
    Route::get('/event/{id}', function ($id) {
        $api = new \App\Services\AyiraApiService();
        $response = $api->getEvent($id);
        
        return response()->json($response);
    })->name('event.details');
});

// ====================================================
// 🔍 RECHERCHE GLOBALE
// ====================================================

Route::get('/search', [MarketplaceController::class, 'search'])->name('search');

// ====================================================
// 📄 PAGES LÉGALES
// ====================================================

Route::get('/terms', function () {
    return view('legal.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('legal.privacy');
})->name('privacy');

Route::get('/faq', function () {
    return view('legal.faq');
})->name('faq');

// ====================================================
// 🧪 ROUTES DE TEST (à supprimer en production)
// ====================================================

if (app()->environment('local')) {
    Route::get('/test-api', function () {
        $api = new \App\Services\AyiraApiService();
        $response = $api->get('test');
        
        return response()->json([
            'api_connection' => $response,
            'api_url' => config('services.ayira_api.url'),
            'timestamp' => now()
        ]);
    })->name('test.api');
    
    Route::get('/test-auth', function () {
        $api = new \App\Services\AyiraApiService();
        
        if ($api->isAuthenticated()) {
            $user = $api->get('user');
            return response()->json([
                'authenticated' => true,
                'user' => $user
            ]);
        }
        
        return response()->json([
            'authenticated' => false,
            'message' => 'Non connecté'
        ]);
    })->name('test.auth');
}

// ====================================================
// ❌ PAGE 404
// ====================================================

Route::fallback(function () {
    return view('errors.404');
});