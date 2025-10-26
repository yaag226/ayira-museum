/**
 * Script pour validation Unity ID en temps réel
 * À inclure dans les vues create.blade.php et edit.blade.php
 */

document.addEventListener('DOMContentLoaded', function() {
    const unityIdInput = document.getElementById('unity_id');
    const checkButton = document.getElementById('check-unity-id');
    const generateButton = document.getElementById('generate-unity-id');
    const feedbackDiv = document.getElementById('unity-id-feedback');
    
    if (!unityIdInput) return;
    
    // Vérifier Unity ID
    async function checkUnityId() {
        const unityId = unityIdInput.value.trim();
        
        if (!unityId) {
            showFeedback('Veuillez entrer un Unity ID', 'warning');
            return;
        }
        
        feedbackDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Vérification...';
        feedbackDiv.className = 'alert alert-info';
        feedbackDiv.style.display = 'block';
        
        try {
            const response = await fetch(`/admin/artworks/check-unity-id?unity_id=${encodeURIComponent(unityId)}`);
            const data = await response.json();
            
            if (data.available) {
                showFeedback('✅ Cet Unity ID est disponible', 'success');
            } else {
                showFeedback('❌ Cet Unity ID est déjà utilisé', 'danger');
            }
        } catch (error) {
            showFeedback('Erreur lors de la vérification', 'danger');
            console.error('Unity ID check error:', error);
        }
    }
    
    // Générer un nouveau Unity ID
    async function generateUnityId() {
        feedbackDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Génération...';
        feedbackDiv.className = 'alert alert-info';
        feedbackDiv.style.display = 'block';
        
        try {
            const response = await fetch('/admin/artworks/generate-unity-id');
            const data = await response.json();
            
            if (data.unity_id) {
                unityIdInput.value = data.unity_id;
                showFeedback(`✅ Unity ID généré: ${data.unity_id}`, 'success');
            }
        } catch (error) {
            showFeedback('Erreur lors de la génération', 'danger');
            console.error('Unity ID generation error:', error);
        }
    }
    
    // Afficher feedback
    function showFeedback(message, type) {
        feedbackDiv.innerHTML = message;
        feedbackDiv.className = `alert alert-${type}`;
        feedbackDiv.style.display = 'block';
        
        // Masquer après 5 secondes sauf erreur
        if (type !== 'danger') {
            setTimeout(() => {
                feedbackDiv.style.display = 'none';
            }, 5000);
        }
    }
    
    // Event listeners
    if (checkButton) {
        checkButton.addEventListener('click', checkUnityId);
    }
    
    if (generateButton) {
        generateButton.addEventListener('click', generateUnityId);
    }
    
    // Vérification automatique après 1 seconde d'inactivité
    let typingTimer;
    unityIdInput.addEventListener('input', function() {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(checkUnityId, 1000);
    });
});