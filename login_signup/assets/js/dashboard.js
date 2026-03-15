/**
 * =====================================================
 * DASHBOARD MODULE
 * 
 * Handles dashboard functionality
 * ===================================================== */

class DashboardManager {
    constructor() {
        this.userGreeting = document.getElementById('userGreeting');
        this.signOutBtn = document.getElementById('signOutBtn');
        this.displayName = document.getElementById('displayName');
        this.displayEmail = document.getElementById('displayEmail');
        this.displayDate = document.getElementById('displayDate');
        this.loadingSpinner = document.getElementById('loadingSpinner');

        this.initializeEventListeners();
        this.loadUserData();
    }

    /**
     * Initialize event listeners
     */
    initializeEventListeners() {
        this.signOutBtn.addEventListener('click', () => this.handleSignOut());
    }

    /**
     * Load user data from session
     */
    async loadUserData() {
        this.showSpinner();

        try {
            const response = await fetch('backend/controllers/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'current-user'
                })
            });

            const data = await response.json();

            if (data.success && data.data) {
                this.displayUserData(data.data);
            } else {
                this.redirectToLogin();
            }
        } catch (error) {
            console.error('Error loading user data:', error);
            this.redirectToLogin();
        } finally {
            this.hideSpinner();
        }
    }

    /**
     * Display user data
     */
    displayUserData(user) {
        const greeting = `Welcome back, ${user.full_name}!`;
        this.userGreeting.textContent = greeting;
        this.displayName.textContent = user.full_name;
        this.displayEmail.textContent = user.email;
        this.displayDate.textContent = this.formatDate(user.created_at);
    }

    /**
     * Format date
     */
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    /**
     * Handle sign out
     */
    async handleSignOut() {
        if (!confirm('Are you sure you want to sign out?')) {
            return;
        }

        this.showSpinner();

        try {
            const response = await fetch('backend/controllers/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'signout'
                })
            });

            const data = await response.json();

            if (data.success) {
                // Redirect to login page
                window.location.href = 'index.html';
            }
        } catch (error) {
            console.error('Sign out error:', error);
            alert('An error occurred during sign out. Please try again.');
            this.hideSpinner();
        }
    }

    /**
     * Redirect to login
     */
    redirectToLogin() {
        window.location.href = 'index.html';
    }

    /**
     * Show loading spinner
     */
    showSpinner() {
        this.loadingSpinner.classList.add('active');
    }

    /**
     * Hide loading spinner
     */
    hideSpinner() {
        this.loadingSpinner.classList.remove('active');
    }
}

/**
 * Initialize Dashboard Manager when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
    const dashboardManager = new DashboardManager();
});
