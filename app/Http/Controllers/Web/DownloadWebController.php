<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AyiraApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class DownloadWebController extends Controller
{
    protected $api;

    public function __construct(AyiraApiService $api)
    {
        $this->api = $api;
    }

    /**
     * ✅ Afficher la page de téléchargement d'une œuvre
     */
    public function show($artworkId)
    {
        try {
            // Récupérer les infos de l'œuvre
            $artworkResponse = $this->api->getArtwork($artworkId);

            if (!($artworkResponse['success'] ?? false)) {
                return redirect()->route('marketplace.index')
                    ->with('error', 'Œuvre non trouvée');
            }

            $artwork = $artworkResponse['data'];

            // Récupérer les infos de téléchargement
            $downloadInfo = $this->getDownloadInfoData($artworkId);

            return view('downloads.show', compact('artwork', 'downloadInfo'));

        } catch (\Exception $e) {
            Log::error('DOWNLOADS_SHOW_PAGE_ERROR', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('marketplace.index')
                ->with('error', 'Erreur lors du chargement de la page');
        }
    }

    /**
     * ✅ API AJAX: Vérifier les permissions de téléchargement
     */
    public function checkPermission($artworkId)
    {
        try {
            // Récupérer les infos de l'œuvre
            $artworkResponse = $this->api->getArtwork($artworkId);

            if (!($artworkResponse['success'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'can_download' => false,
                    'message' => 'Œuvre non trouvée'
                ], 404);
            }

            $artwork = $artworkResponse['data'];

            // Vérifier si l'œuvre est téléchargeable
            if (!($artwork['is_downloadable'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'can_download' => false,
                    'message' => 'Cette œuvre n\'est pas téléchargeable',
                    'reason' => 'not_downloadable'
                ]);
            }

            // Vérifier si l'œuvre est gratuite
            $isFree = ($artwork['is_free'] ?? false) || 
                      ($artwork['price'] ?? 0) == 0 || 
                      ($artwork['current_price'] ?? 0) == 0;

            if ($isFree) {
                return response()->json([
                    'success' => true,
                    'can_download' => true,
                    'message' => 'Téléchargement autorisé',
                    'reason' => 'free',
                    'data' => [
                        'reason' => 'free',
                        'can_download' => true,
                        'files' => $this->getArtworkFiles($artwork)
                    ]
                ]);
            }

            // Pour les œuvres payantes, vérifier si l'utilisateur l'a achetée
            // TODO: Implémenter la vérification d'achat via l'API
            return response()->json([
                'success' => false,
                'can_download' => false,
                'message' => 'Vous devez acheter cette œuvre pour la télécharger',
                'reason' => 'not_purchased',
                'data' => [
                    'reason' => 'not_purchased',
                    'can_download' => false
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('CHECK_DOWNLOAD_PERMISSION_ERROR', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'can_download' => false,
                'message' => 'Erreur lors de la vérification des permissions'
            ], 500);
        }
    }

    /**
     * ✅ API AJAX: Obtenir les infos détaillées de téléchargement
     */
    public function getInfo($artworkId)
    {
        try {
            $downloadInfo = $this->getDownloadInfoData($artworkId);

            return response()->json([
                'success' => true,
                'data' => $downloadInfo
            ]);

        } catch (\Exception $e) {
            Log::error('GET_DOWNLOAD_INFO_ERROR', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des informations'
            ], 500);
        }
    }

    /**
     * ✅ Télécharger un fichier individuel
     */
    public function downloadFile($artworkId, $fileName)
    {
        try {
            $token = session('api_token');

            if (!$token) {
                abort(403, 'Non authentifié');
            }

            // Vérifier les permissions
            $permissionCheck = $this->checkPermission($artworkId);
            $permissionData = $permissionCheck->getData(true);

            if (!($permissionData['can_download'] ?? false)) {
                abort(403, $permissionData['message'] ?? 'Téléchargement non autorisé');
            }

            // Récupérer l'œuvre
            $artworkResponse = $this->api->getArtwork($artworkId);
            $artwork = $artworkResponse['data'];

            // Construire le chemin du fichier
            $baseUrl = rtrim(config('services.ayira_api.url'), '/api');
            $decodedFileName = urldecode($fileName);
            
            // Chercher le fichier dans les différents champs possibles
            $fileUrl = null;
            
            if (!empty($artwork['main_image']) && basename($artwork['main_image']) === $decodedFileName) {
                $fileUrl = $this->buildFullUrl($artwork['main_image']);
            } elseif (!empty($artwork['model_3d_glb']) && basename($artwork['model_3d_glb']) === $decodedFileName) {
                $fileUrl = $this->buildFullUrl($artwork['model_3d_glb']);
            }

            if (!$fileUrl) {
                abort(404, 'Fichier non trouvé');
            }

            Log::info('FILE_DOWNLOAD_ATTEMPT', [
                'artwork_id' => $artworkId,
                'file_name' => $decodedFileName,
                'file_url' => $fileUrl
            ]);

            // Télécharger le fichier depuis l'API
            $response = Http::timeout(120)->get($fileUrl);

            if (!$response->successful()) {
                Log::error('FILE_DOWNLOAD_FAILED', [
                    'status' => $response->status(),
                    'url' => $fileUrl
                ]);
                abort(500, 'Erreur lors du téléchargement');
            }

            // Déterminer le type MIME
            $mimeType = $response->header('Content-Type') ?? $this->getMimeType($decodedFileName);

            // Retourner le fichier
            return response($response->body())
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'attachment; filename="' . $decodedFileName . '"')
                ->header('Content-Length', strlen($response->body()));

        } catch (\Exception $e) {
            Log::error('DOWNLOAD_FILE_ERROR', [
                'artwork_id' => $artworkId,
                'file_name' => $fileName,
                'error' => $e->getMessage()
            ]);

            abort(500, 'Erreur lors du téléchargement du fichier');
        }
    }

    /**
     * ✅ Télécharger tous les fichiers en ZIP
     */
    public function downloadAll($artworkId)
    {
        try {
            $token = session('api_token');

            if (!$token) {
                abort(403, 'Non authentifié');
            }

            // Vérifier les permissions
            $permissionCheck = $this->checkPermission($artworkId);
            $permissionData = $permissionCheck->getData(true);

            if (!($permissionData['can_download'] ?? false)) {
                abort(403, $permissionData['message'] ?? 'Téléchargement non autorisé');
            }

            // Récupérer les infos de l'œuvre
            $artworkResponse = $this->api->getArtwork($artworkId);
            $artwork = $artworkResponse['data'];
            $files = $this->getArtworkFiles($artwork);

            if (empty($files)) {
                abort(404, 'Aucun fichier disponible pour cette œuvre');
            }

            // Créer le ZIP
            $zipFileName = 'ayira_' . ($artwork['slug'] ?? 'artwork_' . $artworkId) . '_' . time() . '.zip';
            $zipPath = storage_path('app/temp/' . $zipFileName);

            // Créer le dossier temp s'il n'existe pas
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                abort(500, 'Erreur lors de la création du ZIP');
            }

            $successCount = 0;
            $failedCount = 0;

            // Ajouter chaque fichier au ZIP
            foreach ($files as $file) {
                try {
                    $fileUrl = $file['url'];

                    $response = Http::timeout(60)->get($fileUrl);

                    if ($response->successful()) {
                        $zip->addFromString($file['name'], $response->body());
                        $successCount++;
                    } else {
                        $failedCount++;
                    }
                } catch (\Exception $e) {
                    Log::warning('FAILED_TO_ADD_FILE_TO_ZIP', [
                        'file' => $file['name'],
                        'error' => $e->getMessage()
                    ]);
                    $failedCount++;
                }
            }

            $zip->close();

            Log::info('ZIP_CREATED', [
                'artwork_id' => $artworkId,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'zip_size' => filesize($zipPath)
            ]);

            // Retourner le ZIP
            return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error('DOWNLOAD_ALL_ERROR', [
                'artwork_id' => $artworkId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(500, 'Erreur lors de la création du ZIP');
        }
    }

    /**
     * 🔧 Helper: Obtenir les fichiers d'une œuvre
     */
    private function getArtworkFiles($artwork)
    {
        $files = [];

        // Image principale
        if (!empty($artwork['main_image'])) {
            $files[] = [
                'name' => basename($artwork['main_image']),
                'url' => $this->buildFullUrl($artwork['main_image']),
                'type' => 'image'
            ];
        }

        // Modèle 3D
        if (!empty($artwork['model_3d_glb'])) {
            $files[] = [
                'name' => basename($artwork['model_3d_glb']),
                'url' => $this->buildFullUrl($artwork['model_3d_glb']),
                'type' => '3d_model'
            ];
        }

        // Médias additionnels
        if (!empty($artwork['media']) && is_array($artwork['media'])) {
            foreach ($artwork['media'] as $media) {
                if (!empty($media['file_path'])) {
                    $files[] = [
                        'name' => basename($media['file_path']),
                        'url' => $this->buildFullUrl($media['file_path']),
                        'type' => $media['type'] ?? 'file'
                    ];
                }
            }
        }

        // Audios
        if (!empty($artwork['audios']) && is_array($artwork['audios'])) {
            foreach ($artwork['audios'] as $audio) {
                if (!empty($audio['file_path'])) {
                    $files[] = [
                        'name' => basename($audio['file_path']),
                        'url' => $this->buildFullUrl($audio['file_path']),
                        'type' => 'audio'
                    ];
                }
            }
        }

        return $files;
    }

    /**
     * 🔧 Helper: Construire l'URL complète d'un fichier
     */
    private function buildFullUrl($path)
    {
        $baseUrl = rtrim(config('services.ayira_api.url'), '/api');
        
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
     * 🔧 Helper: Construire les infos de téléchargement pour les vues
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
                        'size_human' => 'N/A',
                        'url' => route('downloads.file', [
                            'artworkId' => $artworkId,
                            'fileName' => urlencode($file['name'])
                        ])
                    ];
                }
            }
        }

        // Ajouter l'URL de téléchargement ZIP
        if ($downloadInfo['can_download'] && !empty($downloadInfo['files'])) {
            $downloadInfo['zip_url'] = route('downloads.zip', ['artworkId' => $artworkId]);
        }

        return $downloadInfo;
    }

    /**
     * 🔧 Helper: Formater la taille des fichiers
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
     * 🔧 Helper: Déterminer le type MIME d'un fichier
     */
    private function getMimeType($fileName)
    {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            
            // Audio
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            
            // Video
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            
            // 3D Models
            'glb' => 'model/gltf-binary',
            'gltf' => 'model/gltf+json',
            
            // Documents
            'pdf' => 'application/pdf',
            'zip' => 'application/zip',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }
}