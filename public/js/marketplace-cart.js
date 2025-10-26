/**
 * ✅ AYIRA - Script Marketplace avec gestion complète du panier
 * Fichier: public/js/marketplace-cart.js
 */

// Configuration
const AYIRA_CONFIG = {
    baseUrl: window.location.origin,
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
    routes: {
        addToCart: '/cart/add',
        checkDownload: '/downloads/{id}/check',
        downloadPage: '/downloads/{id}'
    }
};

/**
 * ✅ Ajouter au panier avec feedback visuel
 */
async function addToCart(artworkId) {
    // Vérifier si l'utilisateur est connecté
    const isAuthenticated = document.body.dataset.authenticated === 'true';
    
    if (!isAuthenticated) {
        window.location.href = '/auth/login';
        return;
    }
    
    // Récupérer le bouton
    const button = event?.target?.closest('.add-to-cart-btn');
    if (!button) {
        console.error('Bouton non trouvé');
        return;
    }
    
    // Désactiver le bouton pendant la requête
    const originalContent = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
    
    try {
        const response = await fetch(AYIRA_CONFIG.routes.addToCart, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': AYIRA_CONFIG.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                artwork_id: artworkId,
                quantity: 1
            })
        });
        
        const data = await response.json();
        
        console.log('Réponse ajout panier:', data);
        
        if (data.success) {
            // ✅ Animation de succès
            button.innerHTML = '<i class="fas fa-check"></i> Ajouté!';
            button.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            // ✅ Mettre à jour le compteur du panier dans le header
            updateCartCount(data.cart_count || 0);
            
            // ✅ Afficher notification
            showNotification('Article ajouté au panier avec succès', 'success');
            
            // Restaurer le bouton après 2 secondes
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
                button.disabled = false;
            }, 2000);
            
        } else {
            // ✅ Gérer les erreurs
            button.innerHTML = '<i class="fas fa-times"></i> Erreur';
            button.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
            
            showNotification(data.message || 'Erreur lors de l\'ajout au panier', 'error');
            
            // Restaurer après 2 secondes
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
                button.disabled = false;
            }, 2000);
            
            // Si erreur d'authentification
            if (data.redirect) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            }
        }
        
    } catch (error) {
        console.error('Erreur réseau:', error);
        
        button.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erreur réseau';
        button.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
        
        showNotification('Erreur de connexion. Veuillez réessayer.', 'error');
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
            button.disabled = false;
        }, 2000);
    }
}

/**
 * ✅ Vérifier si une œuvre peut être téléchargée
 */
async function checkDownloadAccess(artworkId) {
    try {
        const url = AYIRA_CONFIG.routes.checkDownload.replace('{id}', artworkId);
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': AYIRA_CONFIG.csrfToken
            }
        });
        
        const data = await response.json();
        
        if (data.success && data.can_download) {
            return {
                canDownload: true,
                reason: data.reason, // 'free' ou 'purchased'
                filesCount: data.files_count || 0
            };
        }
        
        return {
            canDownload: false,
            reason: data.reason || 'not_purchased',
            message: data.message
        };
        
    } catch (error) {
        console.error('Erreur vérification téléchargement:', error);
        return {
            canDownload: false,
            reason: 'error',
            message: 'Erreur de vérification'
        };
    }
}

/**
 * ✅ Télécharger une œuvre (gratuite ou achetée)
 */
async function downloadArtwork(artworkId) {
    // Vérifier l'accès d'abord
    const access = await checkDownloadAccess(artworkId);
    
    if (!access.canDownload) {
        if (access.reason === 'not_purchased') {
            showNotification('Vous devez acheter cette œuvre pour la télécharger', 'warning');
            // Rediriger vers la page produit
            setTimeout(() => {
                window.location.href = `/marketplace/artwork/${artworkId}`;
            }, 1500);
        } else {
            showNotification(access.message || 'Téléchargement non autorisé', 'error');
        }
        return;
    }
    
    // Rediriger vers la page de téléchargement
    const downloadUrl = AYIRA_CONFIG.routes.downloadPage.replace('{id}', artworkId);
    window.location.href = downloadUrl;
}

/**
 * ✅ Mettre à jour le compteur du panier
 */
function updateCartCount(count) {
    const cartBadges = document.querySelectorAll('.cart-count, .cart-badge, [data-cart-count]');
    
    cartBadges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
        
        // Animation
        badge.classList.add('pulse-animation');
        setTimeout(() => {
            badge.classList.remove('pulse-animation');
        }, 600);
    });
}

/**
 * ✅ Afficher une notification toast
 */
function showNotification(message, type = 'info') {
    // Supprimer les notifications existantes
    const existing = document.querySelectorAll('.ayira-toast');
    existing.forEach(el => el.remove());
    
    // Créer la notification
    const toast = document.createElement('div');
    toast.className = `ayira-toast ayira-toast-${type}`;
    
    const icon = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    }[type] || 'info-circle';
    
    toast.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    // Styles inline pour la notification
    Object.assign(toast.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        background: type === 'success' ? 'linear-gradient(135deg, #27ae60, #2ecc71)' :
                    type === 'error' ? 'linear-gradient(135deg, #e74c3c, #c0392b)' :
                    type === 'warning' ? 'linear-gradient(135deg, #f39c12, #e67e22)' :
                    'linear-gradient(135deg, #3498db, #2980b9)',
        color: 'white',
        padding: '1rem 1.5rem',
        borderRadius: '8px',
        boxShadow: '0 10px 30px rgba(0,0,0,0.3)',
        display: 'flex',
        alignItems: 'center',
        gap: '0.75rem',
        zIndex: '10000',
        animation: 'slideInRight 0.3s ease-out',
        fontSize: '0.95rem',
        fontWeight: '500',
        maxWidth: '400px'
    });
    
    document.body.appendChild(toast);
    
    // Supprimer après 4 secondes
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/**
 * ✅ Initialisation au chargement de la page
 */
document.addEventListener('DOMContentLoaded', () => {
    console.log('✅ AYIRA Marketplace - Scripts chargés');
    
    // Ajouter les animations CSS si elles n'existent pas
    if (!document.querySelector('#ayira-animations')) {
        const style = document.createElement('style');
        style.id = 'ayira-animations';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
            
            @keyframes pulse-animation {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
            
            .pulse-animation {
                animation: pulse-animation 0.6s ease-in-out;
            }
        `;
        document.head.appendChild(style);
    }
    
    // Charger le compteur du panier au démarrage
    loadCartCount();
});

/**
 * ✅ Charger le compteur du panier depuis l'API
 */
async function loadCartCount() {
    try {
        const response = await fetch('/cart', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });
        
        if (response.ok) {
            const html = await response.text();
            // Extraire le nombre d'articles depuis le HTML si présent
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const cartItems = doc.querySelectorAll('.cart-item');
            updateCartCount(cartItems.length);
        }
    } catch (error) {
        console.log('Impossible de charger le compteur du panier');
    }
}

// Exposer les fonctions globalement
window.addToCart = addToCart;
window.checkDownloadAccess = checkDownloadAccess;
window.downloadArtwork = downloadArtwork;
window.showNotification = showNotification;