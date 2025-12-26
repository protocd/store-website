// Управление слайд-шоу
let currentSlideIndex = 0;
const slides = document.getElementsByClassName("slide");
const dots = document.getElementsByClassName("dot");

function showSlide(n) {
    if (n >= slides.length) {
        currentSlideIndex = 0;
    }
    if (n < 0) {
        currentSlideIndex = slides.length - 1;
    }
    
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
    }
    
    for (let i = 0; i < dots.length; i++) {
        dots[i].classList.remove("active");
    }
    
    if (slides[currentSlideIndex]) {
        slides[currentSlideIndex].classList.add("active");
    }
    if (dots[currentSlideIndex]) {
        dots[currentSlideIndex].classList.add("active");
    }
}

function changeSlide(n) {
    currentSlideIndex += n;
    showSlide(currentSlideIndex);
}

function currentSlide(n) {
    currentSlideIndex = n - 1;
    showSlide(currentSlideIndex);
}

// Автоматическая смена слайдов каждые 5 секунд
if (slides.length > 0) {
    setInterval(function() {
        currentSlideIndex++;
        showSlide(currentSlideIndex);
    }, 5000);
    
    // Инициализация первого слайда
    showSlide(currentSlideIndex);
}

// Управление модальными окнами
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = "block";
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = "none";
    }
}

// Закрытие модального окна при клике вне его
window.onclick = function(event) {
    const modals = document.getElementsByClassName("modal");
    for (let i = 0; i < modals.length; i++) {
        if (event.target === modals[i]) {
            modals[i].style.display = "none";
        }
    }
}

// Добавление товара в корзину через AJAX
function addToCart(productId) {
    if (!confirm('Добавить товар в корзину?')) {
        return;
    }
    
    // Создаем форму для отправки POST запроса
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'shopping_list.php';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'add_product';
    input.value = '1';
    
    const productInput = document.createElement('input');
    productInput.type = 'hidden';
    productInput.name = 'product_id';
    productInput.value = productId;
    
    form.appendChild(input);
    form.appendChild(productInput);
    document.body.appendChild(form);
    form.submit();
}

// Старая функция для совместимости
function addToShoppingList(productId) {
    addToCart(productId);
}

// Автозакрытие сообщений об успехе через 5 секунд
document.addEventListener('DOMContentLoaded', function() {
    const successMessages = document.querySelectorAll('.success-message');
    successMessages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';
            setTimeout(function() {
                message.style.display = 'none';
            }, 500);
        }, 5000);
    });
});

// Плавная прокрутка к якорям
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href.length > 1) {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});
