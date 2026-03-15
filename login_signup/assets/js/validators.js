/**
 * =====================================================
 * VALIDATORS MODULE
 * 
 * Provides validation functions for form inputs
 * =====================================================
 */

const Validators = {
    /**
     * Email validation using regex
     * @param {string} email - Email to validate
     * @returns {boolean}
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    /**
     * Validate password strength
     * @param {string} password - Password to validate
     * @returns {object} - { isValid: boolean, strength: 'weak'|'medium'|'strong' }
     */
    validatePassword(password) {
        let strength = 'weak';
        let isValid = false;

        // Minimum length requirement
        if (password.length < 8) {
            return { isValid: false, strength: 'weak' };
        }

        let strengthScore = 0;

        // Check for lowercase
        if (/[a-z]/.test(password)) strengthScore++;

        // Check for uppercase
        if (/[A-Z]/.test(password)) strengthScore++;

        // Check for numbers
        if (/\d/.test(password)) strengthScore++;

        // Check for special characters
        if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strengthScore++;

        if (strengthScore >= 2) isValid = true;

        if (strengthScore === 1) {
            strength = 'weak';
        } else if (strengthScore === 2 || strengthScore === 3) {
            strength = 'medium';
        } else if (strengthScore >= 4) {
            strength = 'strong';
        }

        return { isValid, strength };
    },

    /**
     * Validate full name
     * @param {string} fullName - Name to validate
     * @returns {boolean}
     */
    isValidFullName(fullName) {
        const nameRegex = /^[a-zA-Z\s'-]{2,}$/;
        return nameRegex.test(fullName.trim());
    },

    /**
     * Check if two passwords match
     * @param {string} password - First password
     * @param {string} confirmPassword - Confirm password
     * @returns {boolean}
     */
    passwordsMatch(password, confirmPassword) {
        return password === confirmPassword;
    },

    /**
     * Validate field is not empty
     * @param {string} value - Value to check
     * @returns {boolean}
     */
    isNotEmpty(value) {
        return value.trim().length > 0;
    },

    /**
     * Get password strength description
     * @param {string} strength - Strength level
     * @returns {string}
     */
    getStrengthText(strength) {
        const strengthMap = {
            weak: 'Weak - Add numbers, uppercase, or special characters',
            medium: 'Medium - Consider adding more special characters',
            strong: 'Strong - Excellent password!'
        };
        return strengthMap[strength] || '';
    }
};

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Validators;
}
