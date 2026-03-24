// Pearl & Petal - JavaScript Functions

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Main initialization function
function initializeApp() {
    setupEventListeners();
    initializeTooltips();
    setupNavigation();
}

// Setup event listeners
function setupEventListeners() {
    // Smooth scrolling for anchor links
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
        link.addEventListener('click', smoothScroll);
    });

    // Search form submission
    const searchForm = document.querySelector('form[method="GET"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput && searchInput.value.trim() === '') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // Quantity input validation
    const qtyInputs = document.querySelectorAll('.qty-input');
    qtyInputs.forEach(input => {
        input.addEventListener('change', validateQuantity);
        input.addEventListener('input', function(e) {
            if (this.value < 1) this.value = 1;
            if (this.value > 100) this.value = 100;
        });
    });

    // Cart alerts
    setupCartAlerts();
    // Add to cart buttons handler (checks login)
    setupAddToCartButtons();
    // Favorite button clicks
    setupFavoriteButtons();
}

// Smooth scroll to section
function smoothScroll(e) {
    const href = this.getAttribute('href');
    if (href && href.startsWith('#') && href.length > 1) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
}

// Validate quantity input
function validateQuantity(e) {
    const input = e.target;
    if (input.value < 1) {
        input.value = 1;
        showNotification('Minimum quantity is 1', 'warning');
    }
    if (input.value > 100) {
        input.value = 100;
        showNotification('Maximum quantity is 100', 'warning');
    }
}

// Initialize Bootstrap tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Setup navigation active state
function setupNavigation() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes(currentPage)) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Setup cart-related alerts
function setupCartAlerts() {
    const addToCartButtons = document.querySelectorAll('button[name="add_to_cart"]');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const quantity = this.closest('form').querySelector('[name="quantity"]').value;
            if (quantity && parseInt(quantity) > 0) {
                showNotification(`Product added to cart (Qty: ${quantity})!`, 'success');
            }
        });
    });
}

// Show notification toast
function showNotification(message, type = 'info', duration = 3000) {
    const toastContainer = getOrCreateToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto-remove after duration
    setTimeout(() => {
        toast.remove();
    }, duration);
}

// Get or create toast container
function getOrCreateToastContainer() {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }
    return container;
}

// Format currency
function formatCurrency(value) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
}

// Setup add-to-cart button listeners to enforce login
function setupAddToCartButtons() {
    const cartButtons = document.querySelectorAll('.add-to-cart-btn');
    cartButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const pid = this.dataset.productId;
            // try to find nearby quantity input
            let qty = 1;
            const qtyInput = this.closest('form') ? this.closest('form').querySelector('[name="quantity"]') : null;
            if (qtyInput && qtyInput.value) {
                qty = parseInt(qtyInput.value) || 1;
            }
            addToCartHelper(pid, qty);
        });
    });
}

// Handle favorite button clicks
function setupFavoriteButtons() {
    const favButtons = document.querySelectorAll('.favorite-btn');
    favButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // require login
            if (typeof isLoggedIn !== 'undefined' && !isLoggedIn) {
                window.location.href = 'login.php';
                return;
            }

            const pid = this.dataset.productId;
            const act = this.dataset.action;
            fetch('favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${pid}&action=${act}`
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    if (act === 'add') {
                        this.dataset.action = 'remove';
                        this.querySelector('i').classList.remove('far');
                        this.querySelector('i').classList.add('fas');
                    } else {
                        this.dataset.action = 'add';
                        this.querySelector('i').classList.remove('fas');
                        this.querySelector('i').classList.add('far');
                    }
                } else if (data.message) {
                    showNotification(data.message, 'warning');
                }
            }).catch(err => {
                showNotification('Unable to update favorites', 'danger');
            });
        });
    });
}

// Calculate cart totals (for dynamic cart operations)
function updateCartTotals() {
    const rows = document.querySelectorAll('.cart-items table tbody tr');
    let subtotal = 0;
    
    rows.forEach(row => {
        const totalCell = row.querySelector('td:nth-child(4)');
        if (totalCell) {
            const total = parseFloat(totalCell.textContent.replace('$', ''));
            subtotal += total;
        }
    });
    
    const shipping = subtotal > 50 ? 0 : 10;
    const tax = subtotal * 0.1;
    const total = subtotal + shipping + tax;
    
    // Update summary if exists
    const subtotalEl = document.querySelector('.subtotal-price');
    const shippingEl = document.querySelector('.shipping-price');
    const taxEl = document.querySelector('.tax-price');
    const totalEl = document.querySelector('.total-price');
    
    if (subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
    if (shippingEl) shippingEl.textContent = shipping === 0 ? 'FREE' : formatCurrency(shipping);
    if (taxEl) taxEl.textContent = formatCurrency(tax);
    if (totalEl) totalEl.textContent = formatCurrency(total);
}

// Filter products
function filterProducts(category) {
    if (category === 'all') {
        window.location.href = 'products.php';
    } else {
        window.location.href = `products.php?category=${encodeURIComponent(category)}`;
    }
}

// Search products
function searchProducts(query) {
    if (query.trim() === '') {
        showNotification('Please enter a search term', 'warning');
        return;
    }
    window.location.href = `products.php?search=${encodeURIComponent(query)}`;
}

// Validate email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validate phone
function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]{10,}$/;
    return re.test(phone);
}

// Form validation for checkout
function validateCheckoutForm() {
    const form = document.querySelector('.checkout-form');
    if (!form) return true;
    
    const name = form.querySelector('[name="name"]').value.trim();
    const email = form.querySelector('[name="email"]').value.trim();
    const phone = form.querySelector('[name="phone"]').value.trim();
    const address = form.querySelector('[name="address"]').value.trim();
    const city = form.querySelector('[name="city"]').value.trim();
    const state = form.querySelector('[name="state"]').value.trim();
    const zip = form.querySelector('[name="zip"]').value.trim();
    
    if (!name || !email || !phone || !address || !city || !state || !zip) {
        showNotification('Please fill all required fields', 'danger');
        return false;
    }
    
    if (!validateEmail(email)) {
        showNotification('Please enter a valid email address', 'danger');
        return false;
    }
    
    if (!validatePhone(phone)) {
        showNotification('Please enter a valid phone number', 'danger');
        return false;
    }
    
    return true;
}

// Toggle wishlist
function toggleWishlist(productId) {
    const wishlist = getWishlist();
    const index = wishlist.indexOf(productId);
    
    if (index > -1) {
        wishlist.splice(index, 1);
        showNotification('Removed from wishlist', 'info');
    } else {
        wishlist.push(productId);
        showNotification('Added to wishlist', 'success');
    }
    
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateWishlistUI();
}

// Get wishlist from localStorage
function getWishlist() {
    const wishlist = localStorage.getItem('wishlist');
    return wishlist ? JSON.parse(wishlist) : [];
}

// Update wishlist UI
function updateWishlistUI() {
    const wishlist = getWishlist();
    const wishlistButtons = document.querySelectorAll('.btn-wishlist');
    
    wishlistButtons.forEach(btn => {
        const productId = btn.dataset.productId;
        if (wishlist.includes(parseInt(productId))) {
            btn.classList.add('active');
            btn.innerHTML = '<i class="fas fa-heart"></i>';
        } else {
            btn.classList.remove('active');
            btn.innerHTML = '<i class="far fa-heart"></i>';
        }
    });
}

// Lazy load images
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Track page analytics
function trackPageView(pageName) {
    console.log(`Page viewed: ${pageName}`);
    // Add your analytics code here
}

// Initialize page-specific functionality
function initializeProductDetail() {
    const tabButtons = document.querySelectorAll('.nav-link');
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

// Add to cart helper
function addToCartHelper(productId, quantity = 1) {
    if (!isLoggedIn) {
        // prompt login before cart and carry product info
        const redirect = window.location.pathname;
        window.location.href = `login.php?redirect=${encodeURIComponent(redirect)}&add_to_cart=${productId}&qty=${quantity}`;
        return;
    }
    if (productId && quantity > 0) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="product_id" value="${productId}">
            <input type="hidden" name="quantity" value="${quantity}">
            <input type="hidden" name="add_to_cart" value="1">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Handle quantity change with recalculation
function handleQuantityChange(input) {
    const quantity = parseInt(input.value);
    if (quantity < 1) {
        input.value = 1;
        return;
    }
    if (quantity > 100) {
        input.value = 100;
        return;
    }
    updateCartTotals();
}

// Social share
function shareProduct(platform, productName, productUrl) {
    let url;
    const text = `Check out ${productName} at Pearl & Petal`;
    
    switch(platform) {
        case 'facebook':
            url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(productUrl)}`;
            break;
        case 'twitter':
            url = `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(productUrl)}`;
            break;
        case 'pinterest':
            url = `https://pinterest.com/pin/create/button/?url=${encodeURIComponent(productUrl)}`;
            break;
        case 'whatsapp':
            url = `https://wa.me/?text=${encodeURIComponent(text + ' ' + productUrl)}`;
            break;
        default:
            return;
    }
    
    window.open(url, '_blank', 'width=600,height=400');
}

// Export functions for use in HTML
window.filterProducts = filterProducts;
window.searchProducts = searchProducts;
window.toggleWishlist = toggleWishlist;
window.addToCartHelper = addToCartHelper;
window.handleQuantityChange = handleQuantityChange;
window.shareProduct = shareProduct;
