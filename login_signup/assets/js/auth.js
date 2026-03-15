/**
 * =====================================================
 * AUTH MODULE
 * 
 * Handles authentication logic and form interactions
 * =====================================================
 */

class AuthManager {
    constructor() {
        this.signInForm = document.getElementById('signInForm');
        this.signUpForm = document.getElementById('signUpForm');
        this.signInFormContainer = document.querySelector('.sign-in-form');
        this.signUpFormContainer = document.querySelector('.sign-up-form');
        this.switchToSignUpBtn = document.getElementById('switchToSignUp');
        this.switchToSignInBtn = document.getElementById('switchToSignIn');
        this.loadingSpinner = document.getElementById('loadingSpinner');

        this.initializeEventListeners();
    }

    /**
     * Initialize all event listeners
     */
    initializeEventListeners() {
        // Form submissions
        this.signInForm.addEventListener('submit', (e) => this.handleSignIn(e));
        this.signUpForm.addEventListener('submit', (e) => this.handleSignUp(e));

        // Form switching
        this.switchToSignUpBtn.addEventListener('click', () => this.switchToSignUp());
        this.switchToSignInBtn.addEventListener('click', () => this.switchToSignIn());

        // Password visibility toggles
        this.attachPasswordToggleListeners();

        // Real-time validation
        this.attachRealTimeValidation();

        // Password strength checker
        this.attachPasswordStrengthChecker();
    }

    /**
     * Attach password visibility toggle listeners
     */
    attachPasswordToggleListeners() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = button.dataset.target;
                const inputField = document.getElementById(targetId);
                this.togglePasswordVisibility(inputField, button);
            });
        });
    }

    /**
     * Toggle password visibility
     * @param {HTMLElement} inputField - Password input element
     * @param {HTMLElement} button - Toggle button
     */
    togglePasswordVisibility(inputField, button) {
        const isPassword = inputField.type === 'password';
        inputField.type = isPassword ? 'text' : 'password';
        button.textContent = isPassword ? '🙈' : '👁️';
    }

    /**
     * Attach real-time validation listeners
     */
    attachRealTimeValidation() {
        // Sign In Form
        const signInEmail = document.getElementById('signInEmail');
        const signInPassword = document.getElementById('signInPassword');

        signInEmail.addEventListener('blur', () => this.validateEmail('signIn'));
        signInEmail.addEventListener('input', () => this.clearError('signInEmailError'));
        signInPassword.addEventListener('input', () => this.clearError('signInPasswordError'));

        // Sign Up Form
        const signUpFullName = document.getElementById('signUpFullName');
        const signUpEmail = document.getElementById('signUpEmail');
        const signUpPassword = document.getElementById('signUpPassword');
        const signUpConfirmPassword = document.getElementById('signUpConfirmPassword');
        const signUpAgreeTerms = document.querySelector('input[name="agreeTerms"]');

        signUpFullName.addEventListener('blur', () => this.validateFullName());
        signUpFullName.addEventListener('input', () => this.clearError('signUpFullNameError'));
        
        signUpEmail.addEventListener('blur', () => this.validateEmail('signUp'));
        signUpEmail.addEventListener('input', () => this.clearError('signUpEmailError'));
        
        signUpPassword.addEventListener('input', () => this.clearError('signUpPasswordError'));
        signUpConfirmPassword.addEventListener('blur', () => this.validatePasswordMatch());
        signUpConfirmPassword.addEventListener('input', () => this.clearError('signUpConfirmPasswordError'));
        
        signUpAgreeTerms.addEventListener('change', () => this.clearError('signUpAgreeTermsError'));
    }

    /**
     * Attach password strength checker listener
     */
    attachPasswordStrengthChecker() {
        const passwordInput = document.getElementById('signUpPassword');
        const strengthDiv = document.getElementById('passwordStrength');

        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            if (password) {
                const { strength } = Validators.validatePassword(password);
                const strengthBar = document.createElement('div');
                strengthBar.className = `password-strength-bar ${strength}`;
                strengthDiv.innerHTML = '';
                strengthDiv.appendChild(strengthBar);
            } else {
                strengthDiv.innerHTML = '';
            }
        });
    }

    /**
     * Clear error message for a field
     * @param {string} errorElementId - Error element ID
     */
    clearError(errorElementId) {
        const errorElement = document.getElementById(errorElementId);
        if (errorElement) {
            errorElement.textContent = '';
        }
    }

    /**
     * Set error message for a field
     * @param {string} errorElementId - Error element ID
     * @param {string} message - Error message
     */
    setError(errorElementId, message) {
        const errorElement = document.getElementById(errorElementId);
        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    /**
     * Validate email
     * @param {string} formType - 'signIn' or 'signUp'
     * @returns {boolean}
     */
    validateEmail(formType) {
        const emailField = formType === 'signIn' 
            ? document.getElementById('signInEmail')
            : document.getElementById('signUpEmail');
        const errorId = `${formType}EmailError`;

        const email = emailField.value.trim();

        if (!Validators.isNotEmpty(email)) {
            this.setError(errorId, 'Email is required');
            return false;
        }

        if (!Validators.isValidEmail(email)) {
            this.setError(errorId, 'Please enter a valid email address');
            return false;
        }

        this.clearError(errorId);
        return true;
    }

    /**
     * Validate full name
     * @returns {boolean}
     */
    validateFullName() {
        const fullNameField = document.getElementById('signUpFullName');
        const errorId = 'signUpFullNameError';
        const fullName = fullNameField.value.trim();

        if (!Validators.isNotEmpty(fullName)) {
            this.setError(errorId, 'Full name is required');
            return false;
        }

        if (!Validators.isValidFullName(fullName)) {
            this.setError(errorId, 'Please enter a valid name (2+ characters, letters only)');
            return false;
        }

        this.clearError(errorId);
        return true;
    }

    /**
     * Validate password
     * @param {string} formType - 'signIn' or 'signUp'
     * @returns {boolean}
     */
    validatePassword(formType) {
        const passwordField = formType === 'signIn'
            ? document.getElementById('signInPassword')
            : document.getElementById('signUpPassword');
        const errorId = `${formType}PasswordError`;
        const password = passwordField.value;

        if (!Validators.isNotEmpty(password)) {
            this.setError(errorId, 'Password is required');
            return false;
        }

        if (formType === 'signIn') {
            this.clearError(errorId);
            return true;
        }

        // For sign up, check password strength
        const { isValid, strength } = Validators.validatePassword(password);
        if (!isValid) {
            this.setError(errorId, 'Password must be at least 8 characters');
            return false;
        }

        this.clearError(errorId);
        return true;
    }

    /**
     * Validate password match (Sign Up)
     * @returns {boolean}
     */
    validatePasswordMatch() {
        const passwordField = document.getElementById('signUpPassword');
        const confirmPasswordField = document.getElementById('signUpConfirmPassword');
        const errorId = 'signUpConfirmPasswordError';

        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;

        if (!Validators.isNotEmpty(confirmPassword)) {
            this.setError(errorId, 'Please confirm your password');
            return false;
        }

        if (!Validators.passwordsMatch(password, confirmPassword)) {
            this.setError(errorId, 'Passwords do not match');
            return false;
        }

        this.clearError(errorId);
        return true;
    }

    /**
     * Validate terms agreement
     * @returns {boolean}
     */
    validateTerms() {
        const termsCheckbox = document.querySelector('input[name="agreeTerms"]');
        const errorId = 'signUpAgreeTermsError';

        if (!termsCheckbox.checked) {
            this.setError(errorId, 'You must agree to the Terms & Conditions');
            return false;
        }

        this.clearError(errorId);
        return true;
    }

    /**
     * Validate entire Sign In form
     * @returns {boolean}
     */
    validateSignInForm() {
        const isEmailValid = this.validateEmail('signIn');
        const passwordField = document.getElementById('signInPassword');
        const isPasswordValid = Validators.isNotEmpty(passwordField.value);

        if (!isPasswordValid) {
            this.setError('signInPasswordError', 'Password is required');
        }

        return isEmailValid && isPasswordValid;
    }

    /**
     * Validate entire Sign Up form
     * @returns {boolean}
     */
    validateSignUpForm() {
        const isFullNameValid = this.validateFullName();
        const isEmailValid = this.validateEmail('signUp');
        const isPasswordValid = this.validatePassword('signUp');
        const isConfirmPasswordValid = this.validatePasswordMatch();
        const isTermsValid = this.validateTerms();

        return isFullNameValid && isEmailValid && isPasswordValid && 
               isConfirmPasswordValid && isTermsValid;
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

    /**
     * Show message in form
     * @param {string} formType - 'signIn' or 'signUp'
     * @param {string} message - Message to show
     * @param {string} type - 'success', 'error', 'info'
     */
    showFormMessage(formType, message, type = 'info') {
        const messageElement = document.getElementById(`${formType}Message`);
        messageElement.className = `form-message ${type}`;
        messageElement.textContent = message;
        
        // Auto-clear success message after 3 seconds
        if (type === 'success') {
            setTimeout(() => {
                messageElement.className = 'form-message';
                messageElement.textContent = '';
            }, 3000);
        }
    }

    /**
     * Handle Sign In form submission
     * @param {Event} e - Form submission event
     */
    async handleSignIn(e) {
        e.preventDefault();

        // Validate form
        if (!this.validateSignInForm()) {
            return;
        }

        // Get form data
        const email = document.getElementById('signInEmail').value.trim();
        const password = document.getElementById('signInPassword').value;
        const rememberMe = document.querySelector('input[name="rememberMe"]').checked;

        // Show loading
        this.showSpinner();

        try {
            // Send request to backend
            const response = await fetch('backend/controllers/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'signin',
                    email,
                    password,
                    rememberMe
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showFormMessage('signIn', 'Sign in successful! Redirecting...', 'success');
                // Redirect after 1.5 seconds
                setTimeout(() => {
                    window.location.href = 'dashboard.html';
                }, 1500);
            } else {
                this.showFormMessage('signIn', data.message || 'Sign in failed. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Sign in error:', error);
            this.showFormMessage('signIn', 'An error occurred. Please try again later.', 'error');
        } finally {
            this.hideSpinner();
        }
    }

    /**
     * Handle Sign Up form submission
     * @param {Event} e - Form submission event
     */
    async handleSignUp(e) {
        e.preventDefault();

        // Validate form
        if (!this.validateSignUpForm()) {
            return;
        }

        // Get form data
        const fullName = document.getElementById('signUpFullName').value.trim();
        const email = document.getElementById('signUpEmail').value.trim();
        const password = document.getElementById('signUpPassword').value;

        // Show loading
        this.showSpinner();

        try {
            // Send request to backend
            const response = await fetch('backend/controllers/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'signup',
                    fullName,
                    email,
                    password
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showFormMessage('signUp', 'Account created successfully! Redirecting...', 'success');
                // Clear form
                this.signUpForm.reset();
                // Redirect after 1.5 seconds
                setTimeout(() => {
                    window.location.href = 'dashboard.html';
                }, 1500);
            } else {
                this.showFormMessage('signUp', data.message || 'Sign up failed. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Sign up error:', error);
            this.showFormMessage('signUp', 'An error occurred. Please try again later.', 'error');
        } finally {
            this.hideSpinner();
        }
    }

    /**
     * Switch to Sign Up form
     */
    switchToSignUp() {
        this.signInFormContainer.classList.remove('active');
        this.signUpFormContainer.classList.add('active');
        this.signUpForm.reset();
        this.clearAllErrors();
    }

    /**
     * Switch to Sign In form
     */
    switchToSignIn() {
        this.signUpFormContainer.classList.remove('active');
        this.signInFormContainer.classList.add('active');
        this.signInForm.reset();
        this.clearAllErrors();
    }

    /**
     * Clear all error messages
     */
    clearAllErrors() {
        const errorElements = document.querySelectorAll('.error-message');
        errorElements.forEach(element => {
            element.textContent = '';
        });
    }
}

/**
 * Initialize Auth Manager when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
    const authManager = new AuthManager();
});
