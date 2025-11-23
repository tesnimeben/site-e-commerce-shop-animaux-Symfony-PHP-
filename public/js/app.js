// Fonction pour ajouter au panier
function addToCart(animalId) {
    fetch('/panier/ajouter/' + animalId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Notification de succès
            showNotification('Produit ajouté au panier !', 'success');
            
            // Mettre à jour le badge du panier
            updateCartBadge(data.cart_count);
        } else {
            showNotification('Erreur lors de l\'ajout au panier', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur de connexion', 'error');
    });
}

// Mettre à jour le badge du panier
function updateCartBadge(count) {
    const badge = document.querySelector('.icon-btn .badge');
    if (badge) {
        badge.textContent = count;
    } else if (count > 0) {
        // Créer le badge s'il n'existe pas
        const cartBtn = document.querySelector('.icon-btn');
        const newBadge = document.createElement('span');
        newBadge.className = 'badge';
        newBadge.textContent = count;
        cartBtn.appendChild(newBadge);
    }
}

// Afficher une notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#4caf50' : '#f44336'};
        color: white;
        padding: 15px 25px;
        border-radius: 5px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Animation du carousel
document.addEventListener('DOMContentLoaded', function() {
    const leftArrow = document.querySelector('.arrow.left');
    const rightArrow = document.querySelector('.arrow.right');
    
    if (leftArrow && rightArrow) {
        leftArrow.addEventListener('click', () => {
            console.log('Previous slide');
            // Logique du carousel ici
        });
        
        rightArrow.addEventListener('click', () => {
            console.log('Next slide');
            // Logique du carousel ici
        });
    }
});

// Animation CSS pour les notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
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