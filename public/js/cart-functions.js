/**
 * ✅ Ajouter un article au panier (Version Corrigée)
 * 
 * @param {number} artworkId - ID de l'œuvre à ajouter
 * @param {number} quantity - Quantité (par défaut: 1)
 */
function addToCart(artworkId, quantity = 1) {
    // Trouver le bouton qui a déclenché l'événement
    const btn = event.target.closest('.add-to-cart-btn');
    if (!btn) {
        console.error('❌ Bouton add-to-cart-btn non trouvé');
        return;
    }
    
    // Sauvegarder le contenu original
    const originalContent = btn.innerHTML;
    
    // État de chargement
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Ajout...</span>';
    
    // ✅ Log pour débogage
    console.log('🛒 Tentative d\'ajout au panier:', {
        artwork_id: artworkId,
        quantity: quantity
    });
    
    // ✅ Requête AJAX vers le backend Laravel
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            artwork_id: artworkId,
            quantity: quantity
        })
    })
    .then(async response => {
        // ✅ Log de la réponse HTTP
        console.log('📊 Response Status:', response.status);
        console.log('📊 Response OK:', response.ok);
        
        // Parser le JSON
        const data = await response.json();
        console.log('📊 Response Data:', data);
        
        return { response, data };
    })
    .then(({ response, data }) => {
        if (data.success) {
            // ✅ SUCCÈS
            console.log('✅ Article ajouté au panier avec succès');
            
            // Changer l'apparence du bouton
            btn.innerHTML = '<i class="fas fa-check"></i> <span>Ajouté!</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            // Mettre à jour le compteur du panier si présent
            updateCartCount(data.cart_count);
            
            // Remettre le bouton à son état initial après 2 secondes
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
                btn.disabled = false;
            }, 2000);
        } else {
            // ✅ ÉCHEC
            console.error('❌ Échec de l\'ajout au panier:', data.message);
            
            btn.disabled = false;
            btn.innerHTML = originalContent;
            
            // Si l'utilisateur doit se connecter
            if (data.requires_login || (data.message && data.message.includes('connecter'))) {
                if (confirm('🔒 Vous devez être connecté pour ajouter au panier.\n\nSe connecter maintenant ?')) {
                    window.location.href = '/auth/login';
                }
            } else {
                // Afficher l'erreur
                showErrorMessage(data.message || 'Erreur lors de l\'ajout au panier');
            }
        }
    })
    .catch(error => {
        console.error('❌ Exception lors de l\'ajout au panier:', error);
        
        btn.disabled = false;
        btn.innerHTML = originalContent;
        
        showErrorMessage('Erreur réseau: ' + error.message);
    });
}

/**
 * ✅ Mettre à jour le compteur du panier dans la navbar
 * 
 * @param {number} count - Nouveau nombre d'articles
 */
function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count, #cart-count, [data-cart-count]');
    
    cartCountElements.forEach(element => {
        element.textContent = count || 0;
        
        // Animer le compteur
        element.classList.add('cart-count-updated');
        setTimeout(() => {
            element.classList.remove('cart-count-updated');
        }, 300);
    });
    
    console.log('🛒 Compteur panier mis à jour:', count);
}

/**
 * ✅ Afficher un message d'erreur élégant
 * 
 * @param {string} message - Message à afficher
 */
function showErrorMessage(message) {
    // Vérifier s'il existe déjà un conteneur de notifications
    let notificationContainer = document.querySelector('.notification-container');
    
    if (!notificationContainer) {
        // Créer le conteneur s'il n'existe pas
        notificationContainer = document.createElement('div');
        notificationContainer.className = 'notification-container';
        notificationContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
        document.body.appendChild(notificationContainer);
    }
    
    // Créer la notification
    const notification = document.createElement('div');
    notification.className = 'notification error';
    notification.style.cssText = `
        background: linear-gradient(135deg, #d32f2f, #c62828);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    `;
    
    notification.innerHTML = `
        <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            margin-left: auto;
            font-size: 1.2rem;
        ">×</button>
    `;
    
    // Ajouter l'animation CSS si elle n'existe pas
    if (!document.querySelector('#notification-animations')) {
        const style = document.createElement('style');
        style.id = 'notification-animations';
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
            .cart-count-updated {
                animation: pulse 0.3s ease-in-out;
            }
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
        `;
        document.head.appendChild(style);
    }
    
    notificationContainer.appendChild(notification);
    
    // Supprimer automatiquement après 5 secondes
    setTimeout(() => {
        notification.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

/**
 * ✅ Afficher un message de succès
 * 
 * @param {string} message - Message à afficher
 */
function showSuccessMessage(message) {
    let notificationContainer = document.querySelector('.notification-container');
    
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.className = 'notification-container';
        notificationContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
        document.body.appendChild(notificationContainer);
    }
    
    const notification = document.createElement('div');
    notification.className = 'notification success';
    notification.style.cssText = `
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    `;
    
    notification.innerHTML = `
        <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            margin-left: auto;
            font-size: 1.2rem;
        ">×</button>
    `;
    
    notificationContainer.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ✅ Exposer les fonctions globalement
window.addToCart = addToCart;
window.updateCartCount = updateCartCount;
window.showErrorMessage = showErrorMessage;
window.showSuccessMessage = showSuccessMessage;

console.log('✅ AYIRA Cart Functions chargées');