<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadWebController extends Controller
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * 🔧 Helper: Obtenir les fichiers d'une œuvre
     */
private function getArtworkFiles($artwork)
{
    Log::info('🗂️ [getArtworkFiles] Début extraction des fichiers', [
        'artwork_id' => $artwork['id'] ?? 'unknown'
    ]);

    $files = [];
    
    // Fonction helper pour nettoyer le nom de fichier
    $getCleanFileName = function($path, $customName = null) {
        if ($customName) {
            return $customName;
        }
        
        $basename = basename($path);
        
        // Si le fichier commence par un timestamp (ex: 1765722072_ayira-api-main.zip)
        // on retourne le nom sans le timestamp
        if (preg_match('/^\d+_(.+)$/', $basename, $matches)) {
            return $matches[1]; // Retourne "ayira-api-main.zip"
        }
        
        return $basename; // Retourne tel quel si pas de timestamp
    };

    // ✅ 1. FICHIER TÉLÉCHARGEABLE (PRIORITÉ ABSOLUE)
    if (!empty($artwork['downloadable_file'])) {
        $cleanName = $getCleanFileName(
            $artwork['downloadable_file'], 
            $artwork['downloadable_file_name'] ?? null
        );
        
        $files[] = [
            'name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['downloadable_file']),
            'type' => 'downloadable',
            'size' => $artwork['downloadable_file_size'] ?? null,
            'mime_type' => $artwork['downloadable_file_type'] ?? 'application/octet-stream',
            'priority' => 1
        ];
        
        Log::info('  ✅ Fichier téléchargeable trouvé', [
            'original_path' => $artwork['downloadable_file'],
            'clean_name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['downloadable_file'])
        ]);
    }

    // 2. Image principale
    if (!empty($artwork['main_image'])) {
        $cleanName = $getCleanFileName($artwork['main_image']);
        
        $files[] = [
            'name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['main_image']),
            'type' => 'image',
            'priority' => 2
        ];
        
        Log::info('  ✅ Image principale trouvée', [
            'original_path' => $artwork['main_image'],
            'clean_name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['main_image'])
        ]);
    }

    // 3. Modèle 3D
    if (!empty($artwork['model_3d_glb'])) {
        $cleanName = $getCleanFileName($artwork['model_3d_glb']);
        
        $files[] = [
            'name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['model_3d_glb']),
            'type' => '3d_model',
            'priority' => 3
        ];
        
        Log::info('  ✅ Modèle 3D trouvé', [
            'original_path' => $artwork['model_3d_glb'],
            'clean_name' => $cleanName,
            'url' => $this->buildFullUrl($artwork['model_3d_glb'])
        ]);
    }

    // 4. Médias additionnels
    if (!empty($artwork['media']) && is_array($artwork['media'])) {
        Log::info('  📁 Médias additionnels', ['count' => count($artwork['media'])]);
        
        foreach ($artwork['media'] as $index => $media) {
            if (!empty($media['file_path'])) {
                $cleanName = $getCleanFileName(
                    $media['file_path'],
                    $media['file_name'] ?? null
                );
                
                $files[] = [
                    'name' => $cleanName,
                    'url' => $this->buildFullUrl($media['file_path']),
                    'type' => $media['type'] ?? 'file',
                    'size' => $media['file_size'] ?? null,
                    'mime_type' => $media['mime_type'] ?? null,
                    'priority' => 4
                ];
                
                Log::info("    ✅ Média #{$index}", [
                    'original_path' => $media['file_path'],
                    'clean_name' => $cleanName,
                    'type' => $media['type'] ?? 'file'
                ]);
            }
        }
    }

    // 5. Audios
    if (!empty($artwork['audios']) && is_array($artwork['audios'])) {
        Log::info('  🔊 Audios', ['count' => count($artwork['audios'])]);
        
        foreach ($artwork['audios'] as $index => $audio) {
            if (!empty($audio['audio_file'])) {
                $cleanName = 'audio_' . ($audio['language'] ?? 'fr') . '.mp3';
                
                $files[] = [
                    'name' => $cleanName,
                    'url' => $this->buildFullUrl($audio['audio_file']),
                    'type' => 'audio_description',
                    'language' => $audio['language'] ?? 'fr',
                    'priority' => 5
                ];
                
                Log::info("    ✅ Audio #{$index}", [
                    'original_path' => $audio['audio_file'],
                    'clean_name' => $cleanName,
                    'language' => $audio['language'] ?? 'fr'
                ]);
            }
        }
    }

    usort($files, function($a, $b) {
        return ($a['priority'] ?? 99) - ($b['priority'] ?? 99);
    });

    Log::info('🗂️ [getArtworkFiles] Total fichiers extraits', [
        'count' => count($files),
        'files' => array_map(function($f) {
            return $f['name'];
        }, $files)
    ]);

    return $files;
}


    /**
     * ✅ Afficher la page de téléchargement
     */
    public function show($artworkId)
    {
        Log::info('═══════════════════════════════════════════════════');
        Log::info('📄 [SHOW] Affichage page de téléchargement');
        Log::info('═══════════════════════════════════════════════════');
        Log::info('Artwork ID: ' . $artworkId);

        try {
            $artworkResponse = $this->api->getArtwork($artworkId);

            if (!($artworkResponse['success'] ?? false)) {
                Log::error('❌ Artwork non trouvé', ['artwork_id' => $artworkId]);
                return redirect()->route('marketplace.index')
                    ->with('error', 'Œuvre non trouvée');
            }

            $artwork = $artworkResponse['data'];
            Log::info('✅ Artwork récupéré', [
                'title' => $artwork['title'] ?? 'unknown',
                'is_downloadable' => $artwork['is_downloadable'] ?? false,
                'is_free' => $artwork['is_free'] ?? false
            ]);

            $downloadInfo = $this->getDownloadInfoData($artworkId);
            Log::info('✅ Infos de téléchargement générées', [
                'can_download' => $downloadInfo['can_download'],
                'files_count' => count($downloadInfo['files'])
            ]);

            return view('downloads.show', compact('artwork', 'downloadInfo'));

        } catch (\Exception $e) {
            Log::error('❌ [SHOW] Erreur', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('marketplace.index')
                ->with('error', 'Erreur lors du chargement de la page');
        }
    }

    /**
     * ✅ Vérifier les permissions
     */
    public function checkPermission($artworkId)
    {
        Log::info('═══════════════════════════════════════════════════');
        Log::info('🔐 [CHECK_PERMISSION] Vérification des permissions');
        Log::info('═══════════════════════════════════════════════════');
        Log::info('Artwork ID: ' . $artworkId);
        Log::info('Has API Token: ' . (session('api_token') ? 'YES' : 'NO'));

        try {
            $artworkResponse = $this->api->getArtwork($artworkId);

            if (!($artworkResponse['success'] ?? false)) {
                Log::error('❌ Artwork non trouvé');
                return response()->json([
                    'success' => false,
                    'can_download' => false,
                    'message' => 'Œuvre non trouvée'
                ], 404);
            }

            $artwork = $artworkResponse['data'];
            Log::info('📦 Artwork récupéré', [
                'title' => $artwork['title'] ?? 'unknown',
                'is_downloadable' => $artwork['is_downloadable'] ?? false,
                'is_free' => $artwork['is_free'] ?? false,
                'price' => $artwork['price'] ?? 0,
                'current_price' => $artwork['current_price'] ?? 0
            ]);

            // ✅ 1. Vérifier si téléchargeable
            if (!($artwork['is_downloadable'] ?? false)) {
                Log::warning('⚠️ Artwork non téléchargeable');
                return response()->json([
                    'success' => false,
                    'can_download' => false,
                    'message' => 'Cette œuvre n\'est pas téléchargeable',
                    'reason' => 'not_downloadable'
                ]);
            }

            // ✅ 2. Vérifier si gratuit (PRIORITÉ sur l'authentification)
            $isFree = ($artwork['is_free'] ?? false) || 
                      ($artwork['price'] ?? 0) == 0 || 
                      ($artwork['current_price'] ?? 0) == 0;

            Log::info('💰 Analyse du prix', [
                'is_free_flag' => $artwork['is_free'] ?? false,
                'price' => $artwork['price'] ?? 0,
                'current_price' => $artwork['current_price'] ?? 0,
                'is_free_computed' => $isFree
            ]);

            if ($isFree) {
                Log::info('✅ ACCÈS AUTORISÉ - Artwork GRATUIT');
                
                return response()->json([
                    'success' => true,
                    'can_download' => true,
                    'message' => 'Téléchargement gratuit autorisé',
                    'reason' => 'free',
                    'data' => [
                        'reason' => 'free',
                        'can_download' => true,
                        'requires_auth' => false,
                        'files' => $this->getArtworkFiles($artwork)
                    ]
                ]);
            }

            // ✅ 3. Pour les œuvres payantes, vérifier l'authentification
            if (!session('api_token')) {
                Log::warning('⚠️ ACCÈS REFUSÉ - Pas d\'authentification pour artwork payant');
                return response()->json([
                    'success' => false,
                    'can_download' => false,
                    'message' => 'Vous devez être connecté pour télécharger cette œuvre payante',
                    'reason' => 'not_authenticated',
                    'data' => [
                        'requires_auth' => true,
                        'price' => $artwork['current_price'] ?? $artwork['price'] ?? 0
                    ]
                ]);
            }

            // ✅ 4. Vérifier si l'utilisateur a acheté l'œuvre
            Log::info('🔍 Vérification des achats utilisateur...');
            try {
                $purchaseResponse = $this->api->get('user/purchases');
                
                if (isset($purchaseResponse['success']) && $purchaseResponse['success']) {
                    $purchases = $purchaseResponse['data'] ?? [];
                    Log::info('📋 Achats trouvés', ['count' => count($purchases)]);
                    
                    foreach ($purchases as $purchase) {
                        if (isset($purchase['artwork_id']) && 
                            $purchase['artwork_id'] == $artworkId && 
                            ($purchase['status'] ?? '') === 'completed') {
                            
                            Log::info('✅ ACCÈS AUTORISÉ - Artwork ACHETÉ', [
                                'purchase_id' => $purchase['id'] ?? 'unknown'
                            ]);
                            
                            return response()->json([
                                'success' => true,
                                'can_download' => true,
                                'message' => 'Téléchargement autorisé (œuvre achetée)',
                                'reason' => 'purchased',
                                'data' => [
                                    'reason' => 'purchased',
                                    'can_download' => true,
                                    'files' => $this->getArtworkFiles($artwork)
                                ]
                            ]);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('❌ Erreur lors de la vérification des achats', [
                    'error' => $e->getMessage()
                ]);
            }

            // ✅ 5. Pas d'accès
            Log::warning('⚠️ ACCÈS REFUSÉ - Artwork non acheté');
            return response()->json([
                'success' => false,
                'can_download' => false,
                'message' => 'Vous devez acheter cette œuvre pour la télécharger',
                'reason' => 'not_purchased',
                'data' => [
                    'price' => $artwork['current_price'] ?? $artwork['price'] ?? 0,
                    'requires_purchase' => true
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ [CHECK_PERMISSION] Erreur fatale', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'can_download' => false,
                'message' => 'Erreur lors de la vérification'
            ], 500);
        }
    }

/**
 * ✅ Télécharger un fichier - VERSION FINALE CORRIGÉE
 */
public function downloadFile($artworkId, $fileName)
{
    Log::info('═══════════════════════════════════════════════════');
    Log::info('📥 [DOWNLOAD_FILE] DÉBUT TÉLÉCHARGEMENT');
    Log::info('═══════════════════════════════════════════════════');

    try {
        // 1. Vérifier permissions
        $permissionCheck = $this->checkPermission($artworkId);
        $permissionData = $permissionCheck->getData(true);

        if (!($permissionData['can_download'] ?? false)) {
            Log::warning('❌ Permission refusée');
            abort(403, $permissionData['message'] ?? 'Téléchargement non autorisé');
        }

        Log::info('✅ Permissions OK');

        // 2. Récupérer l'artwork
        $artworkResponse = $this->api->getArtwork($artworkId);
        
        if (!($artworkResponse['success'] ?? false)) {
            abort(404, 'Œuvre introuvable');
        }
        
        $artwork = $artworkResponse['data'];
        $decodedFileName = urldecode($fileName);
        
        Log::info('📦 Artwork récupéré', [
            'title' => $artwork['title'] ?? 'unknown',
            'file_requested' => $decodedFileName
        ]);

        // 3. Trouver l'URL du fichier
        $fileUrl = $this->findFileUrl($artwork, $decodedFileName);

        if (!$fileUrl) {
            Log::error('❌ Fichier non trouvé', [
                'requested' => $decodedFileName
            ]);
            abort(404, 'Fichier "' . $decodedFileName . '" non trouvé');
        }

        Log::info('✅ URL trouvée', ['url' => $fileUrl]);

        // 4. Tester l'accessibilité
        try {
            $testResponse = Http::timeout(10)->head($fileUrl);
            
            Log::info('🧪 Test HTTP HEAD', [
                'status' => $testResponse->status(),
                'content_length' => $testResponse->header('Content-Length'),
                'content_type' => $testResponse->header('Content-Type')
            ]);

            if (!$testResponse->successful()) {
                Log::error('❌ Fichier non accessible', [
                    'status' => $testResponse->status()
                ]);
                abort(404, 'Le fichier n\'est pas accessible sur le serveur');
            }

        } catch (\Exception $testError) {
            Log::warning('⚠️ Test échoué, on continue', [
                'error' => $testError->getMessage()
            ]);
        }

        // 5. TÉLÉCHARGEMENT - TOUJOURS utiliser downloadViaTempFile
        // (Le streaming ne fonctionne pas correctement)
        Log::info('💾 Méthode: Téléchargement via fichier temporaire');
        return $this->downloadViaTempFile($fileUrl, $decodedFileName);

    } catch (\Exception $e) {
        Log::error('💥 ERREUR FATALE', [
            'artwork_id' => $artworkId,
            'file_name' => $fileName,
            'error' => $e->getMessage(),
            'line' => $e->getLine()
        ]);

        // Relancer les erreurs abort()
        if (in_array($e->getCode(), [403, 404, 500])) {
            throw $e;
        }

        abort(500, 'Erreur: ' . $e->getMessage());
    }
}


    /**
     * 🔄 FALLBACK: Télécharger via fichier temporaire
     */
    private function downloadViaTempFile($fileUrl, $fileName)
    {
        Log::info('💾 [downloadViaTempFile] Début téléchargement temporaire');
        
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        try {
            // Créer un fichier temporaire
            $tempFile = tempnam(sys_get_temp_dir(), 'ayira_download_');
            
            Log::info('📁 Fichier temporaire créé', [
                'temp_path' => $tempFile,
                'source_url' => $fileUrl
            ]);

            // Télécharger avec HTTP Client Laravel
            Log::info('⬇️ Téléchargement depuis l\'URL distante...');
            $response = Http::timeout(600)
                ->sink($tempFile)
                ->get($fileUrl);

            if (!$response->successful()) {
                @unlink($tempFile);
                Log::error('❌ Téléchargement temporaire échoué', [
                    'status' => $response->status(),
                    'url' => $fileUrl,
                    'reason' => $response->reason()
                ]);
                abort(500, 'Impossible de télécharger le fichier distant (HTTP ' . $response->status() . ')');
            }

            $fileSize = filesize($tempFile);
            Log::info('✅ Téléchargement temporaire réussi', [
                'file_size_bytes' => $fileSize,
                'file_size_human' => $this->formatBytes($fileSize)
            ]);

            // Vérifier que ce n'est pas du JSON
            if ($fileSize < 10000) {
                $sample = file_get_contents($tempFile, false, null, 0, 500);
                if (str_starts_with(trim($sample), '{') || str_starts_with(trim($sample), '[')) {
                    @unlink($tempFile);
                    Log::error('❌ Le fichier téléchargé est du JSON (erreur)', [
                        'content' => $sample
                    ]);
                    abort(500, 'Le fichier distant est une erreur JSON');
                }
            }

            Log::info('📤 Envoi du fichier au client...');

            // Servir le fichier temporaire
            return response()->download($tempFile, $fileName, [
                'Content-Type' => $this->getMimeType($fileName),
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            if (isset($tempFile) && file_exists($tempFile)) {
                @unlink($tempFile);
            }
            
            Log::error('❌ [downloadViaTempFile] Erreur', [
                'url' => $fileUrl,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    /**
     * 🚀 STREAMING de fichier lourd
     */
    private function streamFileDownload($fileUrl, $fileName)
    {
        Log::info('📡 [streamFileDownload] Début streaming');
        
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $mimeType = $this->getMimeType($fileName);

        try {
            return response()->stream(function() use ($fileUrl) {
                try {
                    Log::info('📡 Création du stream HTTP...');
                    
                    $response = Http::timeout(600)
                        ->withOptions([
                            'stream' => true,
                            'verify' => false,
                        ])
                        ->get($fileUrl);

                    if (!$response->successful()) {
                        Log::error('❌ Streaming échoué', [
                            'url' => $fileUrl,
                            'status' => $response->status()
                        ]);
                        echo json_encode(['error' => 'Fichier introuvable (HTTP ' . $response->status() . ')']);
                        return;
                    }

                    Log::info('✅ Stream HTTP établi, début envoi des données...');

                    $stream = $response->toPsrResponse()->getBody();
                    $chunkSize = 8 * 1024 * 1024; // 8MB
                    $totalSent = 0;
                    
                    while (!$stream->eof()) {
                        $chunk = $stream->read($chunkSize);
                        echo $chunk;
                        flush();
                        
                        $totalSent += strlen($chunk);
                        
                        if (connection_status() != 0) {
                            Log::warning('⚠️ Connexion client interrompue', [
                                'bytes_sent' => $totalSent
                            ]);
                            break;
                        }
                    }

                    Log::info('✅ Streaming terminé', [
                        'total_bytes_sent' => $totalSent,
                        'total_mb_sent' => round($totalSent / 1024 / 1024, 2) . ' MB'
                    ]);

                } catch (\Exception $e) {
                    Log::error('❌ [streamFileDownload] Erreur dans le stream', [
                        'url' => $fileUrl,
                        'error' => $e->getMessage()
                    ]);
                    echo json_encode(['error' => 'Erreur de streaming: ' . $e->getMessage()]);
                }
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
                'X-Accel-Buffering' => 'no'
            ]);

        } catch (\Exception $e) {
            Log::error('❌ [streamFileDownload] Erreur fatale', [
                'url' => $fileUrl,
                'file' => $fileName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(500, 'Erreur lors du streaming du fichier');
        }
    }

    /**
     * ✅ Télécharger tout en ZIP
     */
    public function downloadAll($artworkId)
    {
        Log::info('═══════════════════════════════════════════════════');
        Log::info('📦 [DOWNLOAD_ALL] Téléchargement ZIP');
        Log::info('═══════════════════════════════════════════════════');
        Log::info('Artwork ID: ' . $artworkId);

        try {
            // Vérifier les permissions
            $permissionCheck = $this->checkPermission($artworkId);
            $permissionData = $permissionCheck->getData(true);

            if (!($permissionData['can_download'] ?? false)) {
                Log::warning('❌ Permission refusée pour ZIP');
                abort(403, $permissionData['message'] ?? 'Téléchargement non autorisé');
            }

            $artworkResponse = $this->api->getArtwork($artworkId);
            $artwork = $artworkResponse['data'];
            $files = $this->getArtworkFiles($artwork);

            if (empty($files)) {
                Log::error('❌ Aucun fichier disponible');
                abort(404, 'Aucun fichier disponible');
            }

            Log::info('📁 Fichiers à zipper', ['count' => count($files)]);

            // Configuration pour gros fichiers
            set_time_limit(0);
            ini_set('memory_limit', '1G');

            $zipFileName = 'ayira_' . ($artwork['slug'] ?? 'artwork_' . $artworkId) . '_' . time() . '.zip';
            $zipPath = storage_path('app/temp/' . $zipFileName);

            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                Log::error('❌ Impossible de créer le ZIP');
                abort(500, 'Erreur lors de la création du ZIP');
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($files as $index => $file) {
                try {
                    $fileUrl = $file['url'];
                    
                    Log::info("  📥 Téléchargement fichier #{$index}: {$file['name']}");
                    
                    $context = stream_context_create([
                        'http' => [
                            'timeout' => 600,
                            'ignore_errors' => true
                        ]
                    ]);

                    $tempFile = tempnam(sys_get_temp_dir(), 'ayira_');
                    
                    if (@copy($fileUrl, $tempFile, $context)) {
                        $prefix = $this->getFilePrefixByType($file['type']);
                        
                        if ($zip->addFile($tempFile, $prefix . $file['name'])) {
                            $successCount++;
                            Log::info("    ✅ Ajouté au ZIP: {$prefix}{$file['name']}");
                        } else {
                            $failedCount++;
                            Log::warning("    ⚠️ Échec ajout ZIP: {$file['name']}");
                        }
                        
                        register_shutdown_function(function() use ($tempFile) {
                            if (file_exists($tempFile)) {
                                @unlink($tempFile);
                            }
                        });
                    } else {
                        $failedCount++;
                        @unlink($tempFile);
                        Log::warning("    ⚠️ Échec téléchargement: {$file['name']}");
                    }
                    
                } catch (\Exception $e) {
                    Log::warning("  ⚠️ Erreur fichier {$file['name']}", [
                        'error' => $e->getMessage()
                    ]);
                    $failedCount++;
                }
            }

            $zip->close();

            $zipSize = filesize($zipPath);

            Log::info('✅ ZIP créé avec succès', [
                'artwork_id' => $artworkId,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'zip_size_bytes' => $zipSize,
                'zip_size_human' => $this->formatBytes($zipSize)
            ]);

            return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error('❌ [DOWNLOAD_ALL] Erreur', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(500, 'Erreur lors de la création du ZIP');
        }
    }

    /**
     * 🔧 Helper: Trouver l'URL d'un fichier
     */private function findFileUrl($artwork, $fileName)
{
    Log::info('🔍 [findFileUrl] Recherche du fichier', [
        'requested_name' => $fileName
    ]);

    // Fonction helper pour comparer les noms de fichiers
    $fileNamesMatch = function($storedPath, $requestedName) {
        $storedName = basename($storedPath);
        
        // Comparaison exacte
        if ($storedName === $requestedName) {
            return true;
        }
        
        // Comparaison en retirant le timestamp au début (ex: 1765722072_)
        // Pattern: nombre_nom-de-fichier.ext
        if (preg_match('/^\d+_(.+)$/', $storedName, $matches)) {
            $nameWithoutTimestamp = $matches[1];
            if ($nameWithoutTimestamp === $requestedName) {
                Log::info('  ✅ Match trouvé avec timestamp', [
                    'stored' => $storedName,
                    'requested' => $requestedName,
                    'without_timestamp' => $nameWithoutTimestamp
                ]);
                return true;
            }
        }
        
        return false;
    };

    // 1. Fichier téléchargeable
    if (!empty($artwork['downloadable_file'])) {
        if ($fileNamesMatch($artwork['downloadable_file'], $fileName)) {
            $url = $this->buildFullUrl($artwork['downloadable_file']);
            Log::info('  ✅ Trouvé dans downloadable_file', [
                'stored_path' => $artwork['downloadable_file'],
                'url' => $url
            ]);
            return $url;
        }
    }

    // 2. Image principale
    if (!empty($artwork['main_image'])) {
        if ($fileNamesMatch($artwork['main_image'], $fileName)) {
            $url = $this->buildFullUrl($artwork['main_image']);
            Log::info('  ✅ Trouvé dans main_image', [
                'stored_path' => $artwork['main_image'],
                'url' => $url
            ]);
            return $url;
        }
    }

    // 3. Modèle 3D
    if (!empty($artwork['model_3d_glb'])) {
        if ($fileNamesMatch($artwork['model_3d_glb'], $fileName)) {
            $url = $this->buildFullUrl($artwork['model_3d_glb']);
            Log::info('  ✅ Trouvé dans model_3d_glb', [
                'stored_path' => $artwork['model_3d_glb'],
                'url' => $url
            ]);
            return $url;
        }
    }

    // 4. Audios
    if (!empty($artwork['audios']) && is_array($artwork['audios'])) {
        foreach ($artwork['audios'] as $audio) {
            if (!empty($audio['audio_file'])) {
                if ($fileNamesMatch($audio['audio_file'], $fileName)) {
                    $url = $this->buildFullUrl($audio['audio_file']);
                    Log::info('  ✅ Trouvé dans audios', [
                        'stored_path' => $audio['audio_file'],
                        'url' => $url
                    ]);
                    return $url;
                }
            }
        }
    }

    // 5. Médias
    if (!empty($artwork['media']) && is_array($artwork['media'])) {
        foreach ($artwork['media'] as $media) {
            if (!empty($media['file_path'])) {
                if ($fileNamesMatch($media['file_path'], $fileName)) {
                    $url = $this->buildFullUrl($media['file_path']);
                    Log::info('  ✅ Trouvé dans media', [
                        'stored_path' => $media['file_path'],
                        'url' => $url
                    ]);
                    return $url;
                }
            }
        }
    }

    Log::warning('  ❌ Fichier non trouvé dans aucune source', [
        'requested_name' => $fileName,
        'available_sources' => [
            'downloadable_file' => $artwork['downloadable_file'] ?? 'null',
            'main_image' => $artwork['main_image'] ?? 'null',
            'model_3d_glb' => $artwork['model_3d_glb'] ?? 'null',
            'media_count' => isset($artwork['media']) ? count($artwork['media']) : 0,
            'audios_count' => isset($artwork['audios']) ? count($artwork['audios']) : 0
        ]
    ]);
    
    return null;
}


    /**
     * 🔧 Helper: Préfixe par type de fichier
     */
    private function getFilePrefixByType($type)
    {
        $prefixes = [
            'downloadable' => '01_PRINCIPAL/',
            'image' => '02_IMAGES/',
            '3d_model' => '03_MODELES_3D/',
            'audio_description' => '04_AUDIOS_DESCRIPTION/',
        ];

        return $prefixes[$type] ?? '05_AUTRES/';
    }

    /**
     * 🔧 Helper: Construire URL complète
     */
    private function buildFullUrl($path)
    {
        $baseUrl = rtrim(config('services.ayira_api.url'), '/api');
        
        Log::debug('[buildFullUrl] Construction URL', [
            'base_url' => $baseUrl,
            'path' => $path
        ]);
        
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        
        if (str_starts_with($path, 'storage/')) {
            return $baseUrl . '/' . $path;
        } elseif (str_starts_with($path, '/storage/')) {
            return $baseUrl . $path;
        } else {
            return $baseUrl . '/storage/' . ltrim($path, '/');
        }
    }

    /**
     * 🔧 Helper: Infos de téléchargement
     */
    private function getDownloadInfoData($artworkId)
    {
        $permissionCheck = $this->checkPermission($artworkId);
        $permissionData = $permissionCheck->getData(true);

        $downloadInfo = [
            'can_download' => $permissionData['can_download'] ?? false,
            'message' => $permissionData['message'] ?? '',
            'reason' => $permissionData['reason'] ?? '',
            'files' => []
        ];

        if ($downloadInfo['can_download']) {
            $artworkResponse = $this->api->getArtwork($artworkId);
            if ($artworkResponse['success'] ?? false) {
                $artwork = $artworkResponse['data'];
                $files = $this->getArtworkFiles($artwork);
                
                foreach ($files as $file) {
                    $downloadInfo['files'][] = [
                        'name' => $file['name'],
                        'type' => $file['type'],
                        'size_human' => isset($file['size']) ? $this->formatBytes($file['size'] * 1024) : 'N/A',
                        'url' => route('downloads.file', [
                            'artworkId' => $artworkId,
                            'fileName' => urlencode($file['name'])
                        ]),
                        'language' => $file['language'] ?? null
                    ];
                }
            }
        }

        return $downloadInfo;
    }

    /**
     * 🔧 Helper: Formater taille
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * 🔧 Helper: Type MIME
     */
    private function getMimeType($fileName)
    {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'glb' => 'model/gltf-binary',
            'gltf' => 'model/gltf+json',
            'pdf' => 'application/pdf',
            'zip' => 'application/zip',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }
}