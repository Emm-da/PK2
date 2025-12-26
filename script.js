// Модальное окно списка покупок
function initWishlistModal() {
    const wishlistModal = document.getElementById('wishlist-modal');
    const wishlistToggle = document.getElementById('wishlist-toggle');
    const closeModal = document.querySelector('.close-modal');
    
    if (!wishlistModal || !wishlistToggle) return;
    
    // Открытие модального окна
    wishlistToggle.addEventListener('click', (e) => {
        e.preventDefault();
        wishlistModal.style.display = 'block';
        loadWishlist();
    });
    
    // Закрытие модального окна
    if (closeModal) {
        closeModal.addEventListener('click', () => {
            wishlistModal.style.display = 'none';
        });
    }
    
    // Закрытие при клике вне окна
    window.addEventListener('click', (e) => {
        if (e.target === wishlistModal) {
            wishlistModal.style.display = 'none';
        }
    });
}

// Загрузка списка покупок
function loadWishlist() {
    const wishlistItems = document.getElementById('wishlist-items');
    if (!wishlistItems) return;
    
    // Показываем индикатор загрузки
    wishlistItems.innerHTML = '<div class="loading">Загрузка...</div>';
    
    fetch('wishlist_ajax.php?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.items.length > 0) {
                renderWishlistItems(data.items);
            } else {
                wishlistItems.innerHTML = `
                    <div class="empty-wishlist">
                        <i class="fas fa-heart-broken"></i>
                        <h3>Ваш список покупок пуст</h3>
                        <p>Добавляйте товары, нажимая на сердечко ❤️</p>
                        <a href="shop.php" class="btn-small">Перейти в магазин</a>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            wishlistItems.innerHTML = '<div class="error">Ошибка загрузки списка покупок</div>';
        });
}

// Отображение товаров в списке покупок
function renderWishlistItems(items) {
    const wishlistItems = document.getElementById('wishlist-items');
    
    let html = `
        <div class="wishlist-items-container">
    `;
    
    items.forEach(item => {
        const price = parseFloat(item.price).toFixed(2).replace('.', ',');
        const date = new Date(item.added_at).toLocaleDateString('ru-RU');
        
        html += `
            <div class="wishlist-item" data-id="${item.id}">
                
                <div class="wishlist-item-info">
                    <h4>${item.name}</h4>

                    <div class="wishlist-item-meta">
                        <span class="price">${price} ₽</span>
                    </div>
                </div>
                <div class="wishlist-item-actions">
                    <a href="product_detail.php?id=${item.id}" class="btn-small" title="Посмотреть товар">
                        <i class="fas fa-eye"></i>
                    </a>
                    <button class="btn-small remove-from-wishlist" data-id="${item.id}" title="Удалить">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    wishlistItems.innerHTML = html;
    
    // Добавляем обработчики для кнопок удаления
    document.querySelectorAll('.remove-from-wishlist').forEach(btn => {
        btn.addEventListener('click', function() {
            const wishlistId = this.dataset.id;
            removeFromWishlist(wishlistId);
        });
    });
    
    
}

// Добавление в список покупок
function addToWishlist(productId, button) {
    // Показываем анимацию загрузки
    if (button) {
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
    }
    
    fetch('wishlist_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Показываем уведомление
            showNotification('Товар добавлен в список покупок!', 'success');
            
            // Обновляем кнопку
            if (button) {
                button.innerHTML = '<i class="fas fa-check"></i> В списке';
                button.classList.add('added');
            }
            
            // Обновляем количество в шапке (если есть)
            updateWishlistCounter();
        } else {
            showNotification(data.message || 'Ошибка при добавлении', 'error');
            
            // Возвращаем кнопку в исходное состояние
            if (button) {
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-heart"></i> В список';
                    button.disabled = false;
                }, 1000);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Ошибка при добавлении товара', 'error');
        
        if (button) {
            button.innerHTML = '<i class="fas fa-heart"></i> В список';
            button.disabled = false;
        }
    });
}

// Удаление из списка покупок
function removeFromWishlist(wishlistId) {
    const item = document.querySelector(`.wishlist-item[data-id="${wishlistId}"]`);
    
    if (item) {
        item.style.opacity = '0.5';
        item.style.pointerEvents = 'none';
    }
    
    fetch('wishlist_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=remove&wishlist_id=${wishlistId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Товар удален из списка покупок', 'success');
            
            // Удаляем элемент из DOM
            if (item) {
                item.remove();
            }
            
            // Проверяем, не пуст ли список
            const container = document.querySelector('.wishlist-items-container');
            if (!container || container.children.length === 0) {
                loadWishlist(); // Перезагружаем для показа пустого состояния
            }
            
            // Обновляем счетчик
            updateWishlistCounter();
        } else {
            showNotification(data.message || 'Ошибка при удалении', 'error');
            
            if (item) {
                item.style.opacity = '1';
                item.style.pointerEvents = 'auto';
            }
        }
    });
}



// Обновление счетчика в шапке
function updateWishlistCounter() {
    fetch('wishlist_ajax.php?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const count = data.items.length;
                const counter = document.getElementById('wishlist-counter');
                
                if (counter) {
                    counter.textContent = count;
                    counter.style.display = count > 0 ? 'inline-block' : 'none';
                } else if (count > 0) {
                    // Создаем счетчик, если его нет
                    const wishlistToggle = document.getElementById('wishlist-toggle');
                    if (wishlistToggle) {
                        const counterSpan = document.createElement('span');
                        counterSpan.id = 'wishlist-counter';
                        counterSpan.className = 'wishlist-counter';
                        counterSpan.textContent = count;
                        wishlistToggle.appendChild(counterSpan);
                    }
                }
            }
        });
}

// Всплывающие уведомления
function showNotification(message, type = 'success') {
    // Удаляем старое уведомление
    const oldNotification = document.querySelector('.notification');
    if (oldNotification) {
        oldNotification.remove();
    }
    
    // Создаем новое уведомление
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Показываем уведомление
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Скрываем через 3 секунды
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Инициализация кнопок добавления в список покупок
function initWishlistButtons() {
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.id;
            addToWishlist(productId, this);
        });
    });
}

// Добавьте в DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    initWishlistModal();
    initWishlistButtons();
    
    // Загружаем счетчик при загрузке страницы
    if (document.getElementById('wishlist-toggle')) {
        updateWishlistCounter();
    }
});