// script.js - вся клиентская логика

document.addEventListener('DOMContentLoaded', function() {
    
    // Функция добавления в корзину
    function addToCart(productId, productName, productPrice) {
        fetch('ajax_add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id: productId,
                name: productName,
                price: productPrice
            })
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                var cartCounter = document.getElementById('cart-count');
                if (cartCounter) {
                    cartCounter.textContent = data.cart_count;
                }
                showNotification('Товар добавлен в корзину', 'success');
            } else {
                showNotification(data.error || 'Ошибка при добавлении', 'error');
            }
        })
        .catch(function(error) {
            console.error('Ошибка:', error);
            showNotification('Ошибка сервера', 'error');
        });
    }
    
    // Находим все кнопки "В корзину" на странице каталога
    var catalogButtons = document.querySelectorAll('.add-to-cart');
    for (var i = 0; i < catalogButtons.length; i++) {
        catalogButtons[i].addEventListener('click', function(e) {
            var productId = this.dataset.id;
            var productName = this.dataset.name;
            var productPrice = this.dataset.price;
            addToCart(productId, productName, productPrice);
        });
    }
    
    // Кнопка на странице товара
    var productButton = document.querySelector('.add-to-cart-btn');
    if (productButton && productButton.classList && !productButton.classList.contains('login-required')) {
        productButton.addEventListener('click', function() {
            var productId = this.dataset.id;
            var productName = this.dataset.name;
            var productPrice = this.dataset.price;
            addToCart(productId, productName, productPrice);
        });
    }
});

// Функция для показа уведомлений
function showNotification(message, type) {
    var notification = document.createElement('div');
    notification.className = 'notification ' + type;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(function() {
        notification.classList.add('show');
    }, 10);
    
    setTimeout(function() {
        notification.classList.remove('show');
        setTimeout(function() {
            notification.remove();
        }, 300);
    }, 3000);
}
// АВТО-ИСЧЕЗНОВЕНИЕ УВЕДОМЛЕНИЯ ОБ УСПЕШНОЙ ОТПРАВКЕ
const successMessage = document.getElementById('success-message');
if (successMessage) {
    setTimeout(function() {
        successMessage.style.transition = 'opacity 0.5s';
        successMessage.style.opacity = '0';
        setTimeout(function() {
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 500);
    }, 5000);
}