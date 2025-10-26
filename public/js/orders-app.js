/**
 * =================================================================
 * AYIRA - Système de Suivi de Commandes
 * JavaScript pour les interactions et fonctionnalités dynamiques
 * =================================================================
 */

// ============================================
// CONFIGURATION
// ============================================
const OrdersApp = {
    config: {
        autoRefreshInterval: 30000, // 30 secondes
        animationDuration: 300,
        toastDuration: 3000
    },
    
    state: {
        currentFilter: {
            status: '',
            period: ''
        },
        autoRefresh: null
    }
};

// ============================================
// INITIALISATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 AYIRA Orders System - Initializing...');
    
    // Initialiser les composants
    initFilters();
    initOrderCards();
    initTooltips();
    initAutoRefresh();
    initPrintButtons();
    
    console.log('✅ AYIRA Orders System - Ready!');
});

// ============================================
// GESTION DES FILTRES
// ============================================
function initFilters() {
    const statusFilter = document.getElementById('statusFilter');
    const periodFilter = document.getElementById('periodFilter');
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            OrdersApp.state.currentFilter.status = this.value;
            applyFilters();
        });
    }
    
    if (periodFilter) {
        periodFilter.addEventListener('change', function() {
            OrdersApp.state.currentFilter.period = this.value;
            applyFilters();
        });
    }
}

function applyFilters() {
    const { status, period } = OrdersApp.state.currentFilter;
    const orders = document.querySelectorAll('.order-card');
    
    let visibleCount = 0;
    
    orders.forEach(order => {
        let show = true;
        
        // Filtre par statut
        if (status && order.dataset.status !== status) {
            show = false;
        }
        
        // Filtre par période
        if (period && !matchesPeriod(order, period)) {
            show = false;
        }
        
        // Appliquer l'affichage avec animation
        if (show) {
            order.style.display = 'block';
            order.classList.add('animate-fade-in');
            visibleCount++;
        } else {
            order.style.display = 'none';
        }
    });
    
    // Afficher message si aucun résultat
    updateEmptyState(visibleCount);
    
    console.log(`📊 Filtres appliqués: ${visibleCount} commande(s) visible(s)`);
}

function matchesPeriod(orderElement, period) {
    const dateText = orderElement.querySelector('.order-date')?.textContent;
    if (!dateText) return true;
    
    // Extraire la date (format: "dd/mm/yyyy à HH:mm")
    const dateMatch = dateText.match(/(\d{2})\/(\d{2})\/(\d{4})/);
    if (!dateMatch) return true;
    
    const [, day, month, year] = dateMatch;
    const orderDate = new Date(year, month - 1, day);
    const now = new Date();
    
    switch(period) {
        case 'week':
            const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
            return orderDate >= weekAgo;
        
        case 'month':
            const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
            return orderDate >= monthAgo;
        
        case 'year':
            const yearAgo = new Date(now.getFullYear() - 1, now.getMonth(), now.getDate());
            return orderDate >= yearAgo;
        
        default:
            return true;
    }
}

function updateEmptyState(visibleCount) {
    let emptyMessage = document.getElementById('filterEmptyMessage');
    
    if (visibleCount === 0) {
        if (!emptyMessage) {
            emptyMessage = document.createElement('div');
            emptyMessage.id = 'filterEmptyMessage';
            emptyMessage.className = 'empty-state animate-fade-in';
            emptyMessage.innerHTML = `
                <div class="empty-icon"><i class="fas fa-search"></i></div>
                <h2 class="empty-title">Aucun résultat</h2>
                <p class="empty-text">Aucune commande ne correspond aux filtres sélectionnés</p>
                <button class="btn-action btn-secondary" onclick="resetFilters()">
                    <i class="fas fa-redo"></i> Réinitialiser les filtres
                </button>
            `;
            document.querySelector('.orders-list')?.appendChild(emptyMessage);
        }
    } else if (emptyMessage) {
        emptyMessage.remove();
    }
}

function resetFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('periodFilter').value = '';
    OrdersApp.state.currentFilter = { status: '', period: '' };
    applyFilters();
}

// ============================================
// GESTION DES CARTES DE COMMANDES
// ============================================
function initOrderCards() {
    const orderCards = document.querySelectorAll('.order-card');
    
    orderCards.forEach(card => {
        // Empêcher la propagation des clics sur les boutons
        const buttons = card.querySelectorAll('.btn-view, .btn-download, .order-actions button');
        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
        
        // Animation au survol
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
}

// ============================================
// TOOLTIPS
// ============================================
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            showTooltip(this, this.dataset.tooltip);
        });
        
        element.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });
}

function showTooltip(element, text) {
    let tooltip = document.getElementById('ayira-tooltip');
    
    if (!tooltip) {
        tooltip = document.createElement('div');
        tooltip.id = 'ayira-tooltip';
        tooltip.style.cssText = `
            position: fixed;
            background: rgba(26, 26, 26, 0.95);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            pointer-events: none;
            z-index: 10000;
            border: 1px solid rgba(243, 156, 18, 0.3);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        `;
        document.body.appendChild(tooltip);
    }
    
    tooltip.textContent = text;
    tooltip.style.display = 'block';
    
    const rect = element.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
}

function hideTooltip() {
    const tooltip = document.getElementById('ayira-tooltip');
    if (tooltip) {
        tooltip.style.display = 'none';
    }
}

// ============================================
// AUTO-REFRESH
// ============================================
function initAutoRefresh() {
    // Activer le rafraîchissement automatique seulement sur la page de détails
    if (document.querySelector('.tracking-section')) {
        startAutoRefresh();
    }
}

function startAutoRefresh() {
    if (OrdersApp.state.autoRefresh) return;
    
    OrdersApp.state.autoRefresh = setInterval(function() {
        refreshOrderStatus();
    }, OrdersApp.config.autoRefreshInterval);
    
    console.log('🔄 Auto-refresh activé');
}

function stopAutoRefresh() {
    if (OrdersApp.state.autoRefresh) {
        clearInterval(OrdersApp.state.autoRefresh);
        OrdersApp.state.autoRefresh = null;
        console.log('⏸️ Auto-refresh désactivé');
    }
}

function refreshOrderStatus() {
    const orderNumber = extractOrderNumber();
    if (!orderNumber) return;
    
    console.log('🔄 Rafraîchissement du statut...', orderNumber);
    
    fetch(`/orders/${orderNumber}/status`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.status) {
            updateOrderStatus(data.status);
        }
    })
    .catch(error => {
        console.error('❌ Erreur lors du rafraîchissement:', error);
    });
}

function extractOrderNumber() {
    const titleElement = document.querySelector('.order-title');
    if (!titleElement) return null;
    
    const match = titleElement.textContent.match(/CMD-[\d-]+/);
    return match ? match[0] : null;
}

function updateOrderStatus(newStatus) {
    const currentBadge = document.querySelector('.order-status-badge');
    if (!currentBadge) return;
    
    const currentStatus = currentBadge.className.match(/status-(\w+)/)?.[1];
    
    if (currentStatus !== newStatus) {
        console.log(`✅ Statut mis à jour: ${currentStatus} → ${newStatus}`);
        
        // Recharger la page pour mettre à jour la timeline
        location.reload();
    }
}

// ============================================
// IMPRESSION
// ============================================
function initPrintButtons() {
    const printBtn = document.getElementById('printOrderBtn');
    
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            window.print();
        });
    }
}

// ============================================
// TÉLÉCHARGEMENT
// ============================================
function downloadOrder(orderNumber) {
    showToast('⏳ Préparation du téléchargement...', 'info');
    
    fetch(`/orders/${orderNumber}/download`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ Téléchargement démarré !', 'success');
            
            if (data.download_url) {
                window.location.href = data.download_url;
            }
        } else {
            showToast('❌ ' + (data.message || 'Erreur'), 'error');
        }
    })
    .catch(error => {
        console.error('❌ Erreur téléchargement:', error);
        showToast('❌ Erreur lors du téléchargement', 'error');
    });
}

// ============================================
// NOTIFICATIONS TOAST
// ============================================
function showToast(message, type = 'info') {
    let toast = document.getElementById('ayira-toast');
    
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'ayira-toast';
        toast.style.cssText = `
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            z-index: 10000;
            display: none;
            animation: slideInRight 0.3s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        `;
        document.body.appendChild(toast);
    }
    
    // Styles selon le type
    const styles = {
        success: {
            background: 'rgba(76, 175, 80, 0.9)',
            color: 'white',
            border: '1px solid #4caf50'
        },
        error: {
            background: 'rgba(211, 47, 47, 0.9)',
            color: 'white',
            border: '1px solid #d32f2f'
        },
        info: {
            background: 'rgba(33, 150, 243, 0.9)',
            color: 'white',
            border: '1px solid #2196f3'
        },
        warning: {
            background: 'rgba(255, 193, 7, 0.9)',
            color: '#1a1a1a',
            border: '1px solid #ffc107'
        }
    };
    
    const style = styles[type] || styles.info;
    Object.assign(toast.style, style);
    
    toast.textContent = message;
    toast.style.display = 'block';
    
    // Auto-masquer après quelques secondes
    setTimeout(function() {
        toast.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(function() {
            toast.style.display = 'none';
        }, 300);
    }, OrdersApp.config.toastDuration);
}

// ============================================
// EXPORT DE DONNÉES
// ============================================
function exportOrdersToCSV() {
    const orders = document.querySelectorAll('.order-card');
    const csvRows = [];
    
    // En-têtes
    csvRows.push(['Numéro', 'Date', 'Statut', 'Total', 'Articles'].join(','));
    
    // Données
    orders.forEach(order => {
        const number = order.querySelector('.order-number')?.textContent.trim() || '';
        const date = order.querySelector('.order-date')?.textContent.trim() || '';
        const status = order.dataset.status || '';
        const total = order.querySelector('.total-value')?.textContent.trim() || '';
        const items = order.querySelectorAll('.order-item').length;
        
        csvRows.push([number, date, status, total, items].join(','));
    });
    
    // Télécharger
    const csvContent = csvRows.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', `ayira-commandes-${Date.now()}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showToast('✅ Export CSV réussi !', 'success');
}

// ============================================
// RECHERCHE
// ============================================
function initSearch() {
    const searchInput = document.getElementById('orderSearch');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const orders = document.querySelectorAll('.order-card');
            
            orders.forEach(order => {
                const orderNumber = order.querySelector('.order-number')?.textContent.toLowerCase() || '';
                const items = Array.from(order.querySelectorAll('.item-title'))
                    .map(el => el.textContent.toLowerCase())
                    .join(' ');
                
                const matches = orderNumber.includes(query) || items.includes(query);
                order.style.display = matches ? 'block' : 'none';
            });
        });
    }
}

// ============================================
// ANIMATIONS
// ============================================
function animateTimeline() {
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    timelineItems.forEach((item, index) => {
        setTimeout(function() {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            
            setTimeout(function() {
                item.style.transition = 'all 0.4s ease-out';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, 50);
        }, index * 100);
    });
}

// ============================================
// UTILITAIRES
// ============================================
function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'decimal',
        minimumFractionDigits: 0
    }).format(amount) + ' FCFA';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('fr-FR', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
}

// ============================================
// API PUBLIQUE
// ============================================
window.OrdersApp = OrdersApp;
window.resetFilters = resetFilters;
window.downloadOrder = downloadOrder;
window.exportOrdersToCSV = exportOrdersToCSV;
window.showToast = showToast;

// ============================================
// NETTOYAGE
// ============================================
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});

// ============================================
// ANIMATIONS CSS ADDITIONNELLES
// ============================================
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);

console.log('📦 AYIRA Orders JavaScript Module Loaded');