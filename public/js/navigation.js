/**
 * AYIRA - Navigation Interactive Script
 * Gestion des interactions du header et de la navigation
 */

(function() {
    'use strict';

    // ========================================
    // Variables globales
    // ========================================
    
    let userDropdown = null;
    let languageDropdown = null;
    let mobileMenu = null;
    let isUpdatingCart = false;

    // ========================================
    // Initialisation
    // ========================================
    
    document.addEventListener('DOMContentLoaded', function() {
        initElements();
        initEventListeners();
        initCartAutoUpdate();
        initScrollBehavior();
    });

    function initElements() {
        userDropdown = document.getElementById('userDropdown');
        languageDropdown = document.getElementById('languageDropdown');
        mobileMenu = document.getElementById('mobileMenu');
    }

    function initEventListeners() {
        // Fermer les dropdowns en cliquant ailleurs
        document.addEventListener('click', handleOutsideClick);
        
        // Fermer avec la touche Escape
        document.addEventListener('keydown', handleEscapeKey);
        
        // Prévenir la fermeture quand on clique à l'intérieur des menus
        if (userDropdown) {
            userDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
        
        if (languageDropdown) {
            languageDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }

    // ========================================
    // Gestion du menu utilisateur
    // ========================================
    
    window.toggleUserMenu = function() {
        if (!userDropdown) return;
        
        const isOpen = userDropdown.classList.contains('show');
        
        // Fermer tous les autres menus
        closeAllMenus();
        
        // Toggle le menu utilisateur
        if (!isOpen) {
            userDropdown.classList.add('show');
            userDropdown.setAttribute('aria-expanded', 'true');
        }
    };

    // ========================================
    // Gestion du menu langue
    // ========================================
    
    window.toggleLanguageMenu = function() {
        if (!languageDropdown) return;
        
        const isOpen = languageDropdown.classList.contains('show');
        
        // Fermer tous les autres menus
        closeAllMenus();
        
        // Toggle le menu langue
        if (!isOpen) {
            languageDropdown.classList.add('show');
            languageDropdown.setAttribute('aria-expanded', 'true');
        }
    };

    window.changeLanguage = function(lang) {
        const languageMap = {
            'fr': 'FR',
            'en': 'EN',
            'es': 'ES'
        };
        
        // Afficher un loader
        const currentLangElement = document.getElementById('current-language');
        if (currentLangElement) {
            currentLangElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        
        // Changer la langue via AJAX
        fetch(`/language/change/${lang}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Mettre à jour l'affichage
            if (currentLangElement) {
                currentLangElement.textContent = languageMap[lang];
            }
            
            // Mettre à jour les options actives
            updateLanguageOptions(lang, languageMap);
            
            // Recharger la page pour appliquer les traductions
            setTimeout(() => {
                window.location.reload();
            }, 300);
        })
        .catch(error => {
            console.error('Erreur changement de langue:', error);
            if (currentLangElement) {
                currentLangElement.textContent = languageMap['fr'];
            }
            showNotification('Erreur lors du changement de langue', 'error');
        });
        
        // Fermer le menu
        closeAllMenus();
    };

    function updateLanguageOptions(selectedLang, languageMap) {
        const options = document.querySelectorAll('.language-option');
        options.forEach(option => {
            option.classList.remove('active');
            const existingCheck = option.querySelector('i.fa-check');
            if (existingCheck) {
                existingCheck.remove();
            }
        });
        
        const activeOption = Array.from(options).find(opt => 
            opt.textContent.includes(languageMap[selectedLang])
        );
        
        if (activeOption) {
            activeOption.classList.add('active');
            activeOption.insertAdjacentHTML('afterbegin', '<i class="fas fa-check"></i>');
        }
    }

    // ========================================
    // Gestion du menu mobile
    // ========================================
    
    window.toggleMobileMenu = function() {
        if (!mobileMenu) return;
        
        const isOpen = mobileMenu.classList.contains('show');
        
        if (isOpen) {
            mobileMenu.classList.remove('show');
            document.body.style.overflow = '';
        } else {
            closeAllMenus();
            mobileMenu.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    };

    // ========================================
    // Mise à jour automatique du panier
    // ========================================
    
    function initCartAutoUpdate() {
        // Vérifier si l'utilisateur est connecté
        const isAuthenticated = document.querySelector('.user-menu') !== null;
        
        if (isAuthenticated) {
            // Mettre à jour le compteur toutes les 30 secondes
            setInterval(updateCartCount, 30000);
            
            // Mettre à jour immédiatement
            updateCartCount();
        }
    }

    window.updateCartCount = function() {
        if (isUpdatingCart) return;
        
        isUpdatingCart = true;
        
        fetch('/cart', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.cart) {
                const count = data.cart.items_count || 0;
                updateBadges(count);
            }
        })
        .catch(error => {
            console.error('Erreur mise à jour panier:', error);
        })
        .finally(() => {
            isUpdatingCart = false;
        });
    };

    function updateBadges(count) {
        const badges = document.querySelectorAll('.badge-counter');
        badges.forEach(badge => {
            const parent = badge.closest('a');
            if (parent && parent.href.includes('cart')) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'block' : 'none';
            }
        });
    }

    // ========================================
    // Comportement au scroll
    // ========================================
    
    function initScrollBehavior() {
        let lastScrollTop = 0;
        const header = document.querySelector('.main-header');
        
        if (!header) return;
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Ajouter une ombre au header quand on scroll
            if (scrollTop > 10) {
                header.style.boxShadow = '0 4px 20px rgba(243, 156, 18, 0.3)';
            } else {
                header.style.boxShadow = '0 4px 20px rgba(243, 156, 18, 0.2)';
            }
            
            lastScrollTop = scrollTop;
        }, { passive: true });
    }

    // ========================================
    // Fonctions utilitaires
    // ========================================
    
    function closeAllMenus() {
        if (userDropdown) {
            userDropdown.classList.remove('show');
            userDropdown.setAttribute('aria-expanded', 'false');
        }
        
        if (languageDropdown) {
            languageDropdown.classList.remove('show');
            languageDropdown.setAttribute('aria-expanded', 'false');
        }
        
        if (mobileMenu && mobileMenu.classList.contains('show')) {
            mobileMenu.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function handleOutsideClick(e) {
        // Fermer user menu si on clique ailleurs
        if (userDropdown && 
            userDropdown.classList.contains('show') && 
            !e.target.closest('.user-menu')) {
            userDropdown.classList.remove('show');
        }
        
        // Fermer language menu si on clique ailleurs
        if (languageDropdown && 
            languageDropdown.classList.contains('show') && 
            !e.target.closest('.language-selector')) {
            languageDropdown.classList.remove('show');
        }
    }

    function handleEscapeKey(e) {
        if (e.key === 'Escape') {
            closeAllMenus();
        }
    }

    function showNotification(message, type = 'info') {
        // Créer une notification toast
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: ${type === 'error' ? 'rgba(211, 47, 47, 0.95)' : 'rgba(76, 175, 80, 0.95)'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
        `;
        
        notification.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // ========================================
    // Gestion des événements de panier
    // ========================================
    
    // Écouter les événements personnalisés pour mettre à jour le panier
    window.addEventListener('cartUpdated', function() {
        updateCartCount();
    });

    // Ajouter un style pour les animations
    const style = document.createElement('style');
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
    `;
    document.head.appendChild(style);

})();