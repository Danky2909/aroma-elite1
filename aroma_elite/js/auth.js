class AuthManager {
    constructor() {
        this.currentUser = APP_CONFIG.user || null;
        this.init();
    }

    init() {
        this.createAuthModals();
        this.setupEventListeners();
        this.updateUI();
    }

    createAuthModals() {
        const modalHTML = `
            <div class="auth-modal" id="authModal">
                <div class="auth-container" id="authContainer"></div>
            </div>
        `;
        if (!document.getElementById('authModal')) {
            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }
    }

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#authTrigger')) {
                e.preventDefault();
                this.showLoginForm();
            }

            if (e.target.classList.contains('auth-modal')) {
                this.hideModal();
            }

            if (e.target.closest('.auth-close')) {
                this.hideModal();
            }

            if (e.target.closest('#switchToRegister')) {
                e.preventDefault();
                this.showRegisterForm();
            }

            if (e.target.closest('#switchToLogin')) {
                e.preventDefault();
                this.showLoginForm();
            }

            if (e.target.closest('#logoutBtn')) {
                e.preventDefault();
                this.logout();
            }
        });

        document.addEventListener('submit', (e) => {
            if (e.target.id === 'loginForm') {
                e.preventDefault();
                this.handleLogin(e.target);
            }
            if (e.target.id === 'registerForm') {
                e.preventDefault();
                this.handleRegister(e.target);
            }
        });
    }

    showLoginForm() {
        const container = document.getElementById('authContainer');
        container.innerHTML = `
            <div class="auth-header">
                <button class="auth-close">&times;</button>
                <h2>Вход</h2>
                <p>Добро пожаловать в Aroma Elite</p>
            </div>
            <div class="auth-form">
                <div class="auth-message" id="authMessage"></div>
                <form id="loginForm">
                    <div class="form-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="loginEmail" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="loginPassword" placeholder="Пароль" required>
                    </div>
                    <button type="submit" class="auth-btn">Войти</button>
                </form>
                <div class="auth-footer">
                    <p>Нет аккаунта? <a class="auth-link" id="switchToRegister">Зарегистрироваться</a></p>
                </div>
            </div>
        `;
        document.getElementById('authModal').classList.add('active');
    }

    showRegisterForm() {
        const container = document.getElementById('authContainer');
        container.innerHTML = `
            <div class="auth-header">
                <button class="auth-close">&times;</button>
                <h2>Регистрация</h2>
                <p>Создайте аккаунт в Aroma Elite</p>
            </div>
            <div class="auth-form">
                <div class="auth-message" id="authMessage"></div>
                <form id="registerForm">
                    <div class="form-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="regName" placeholder="Ваше имя" required minlength="2">
                    </div>
                    <div class="form-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="regEmail" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="regPhone" placeholder="Телефон (опционально)">
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="regPassword" placeholder="Пароль" required minlength="6">
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="regConfirmPassword" placeholder="Подтвердите пароль" required>
                    </div>
                    <button type="submit" class="auth-btn">Зарегистрироваться</button>
                </form>
                <div class="auth-footer">
                    <p>Уже есть аккаунт? <a class="auth-link" id="switchToLogin">Войти</a></p>
                </div>
            </div>
        `;
        document.getElementById('authModal').classList.add('active');
    }

    hideModal() {
        const modal = document.getElementById('authModal');
        if (modal) {
            modal.classList.remove('active');
        }
    }

    async handleLogin(form) {
        const email = form.querySelector('#loginEmail').value.trim();
        const password = form.querySelector('#loginPassword').value;

        if (!email || !password) {
            this.showMessage('Заполните все поля', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'login');
        formData.append('email', email);
        formData.append('password', password);

        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            
            if (data.success) {
                this.currentUser = data.user;
                this.updateUI();
                this.hideModal();
                this.showGlobalMessage(data.message, 'success');
            } else {
                this.showMessage(data.message, 'error');
            }
        } catch (error) {
            this.showMessage('Ошибка соединения с сервером', 'error');
        }
    }

    async handleRegister(form) {
        const name = form.querySelector('#regName').value.trim();
        const email = form.querySelector('#regEmail').value.trim();
        const phone = form.querySelector('#regPhone').value.trim();
        const password = form.querySelector('#regPassword').value;
        const confirmPassword = form.querySelector('#regConfirmPassword').value;

        if (!name || !email || !password) {
            this.showMessage('Заполните обязательные поля', 'error');
            return;
        }

        if (password !== confirmPassword) {
            this.showMessage('Пароли не совпадают', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'register');
        formData.append('name', name);
        formData.append('email', email);
        formData.append('phone', phone);
        formData.append('password', password);

        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            
            if (data.success) {
                this.currentUser = data.user;
                this.updateUI();
                this.hideModal();
                this.showGlobalMessage(data.message, 'success');
            } else {
                this.showMessage(data.message, 'error');
            }
        } catch (error) {
            this.showMessage('Ошибка соединения с сервером', 'error');
        }
    }

    async logout() {
        try {
            await fetch('api/auth.php?action=logout');
            this.currentUser = null;
            this.updateUI();
            this.showGlobalMessage('Вы вышли из системы', 'info');
            // Если мы на странице профиля, кидаем на главную
            if (window.location.pathname.includes('profile.php')) {
                window.location.href = 'index.php';
            }
        } catch (error) {
            console.error('Logout error:', error);
        }
    }

    updateUI() {
        const userIconContainer = document.getElementById('userIconContainer');
        if (userIconContainer) {
            if (this.currentUser) {
                userIconContainer.innerHTML = `
                    <a href="profile.php" title="Личный кабинет">
                        <i class="fas fa-user-circle"></i>
                    </a>
                `;
            } else {
                userIconContainer.innerHTML = `
                    <a href="#" id="authTrigger" title="Войти">
                        <i class="fas fa-user"></i>
                    </a>
                `;
            }
        }
    }

    showMessage(message, type = 'error') {
        const messageEl = document.getElementById('authMessage');
        if (messageEl) {
            messageEl.textContent = message;
            messageEl.className = `auth-message ${type}`;
        }
    }

    // Единная функция уведомлений для всего сайта (использует классы из style.css)
    showGlobalMessage(message, type = 'info') {
        const oldMessage = document.querySelector('.global-message');
        if (oldMessage) oldMessage.remove();

        const messageEl = document.createElement('div');
        messageEl.className = `global-message global-message-${type}`;
        messageEl.textContent = message;
        document.body.appendChild(messageEl);

        setTimeout(() => {
            messageEl.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => messageEl.remove(), 300);
        }, 3000);
    }

    isAuthenticated() {
        return !!this.currentUser;
    }

    getUser() {
        return this.currentUser;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.authManager = new AuthManager();
});