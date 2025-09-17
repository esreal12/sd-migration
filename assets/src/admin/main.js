/**
 * WordPress Site Migration - Admin JavaScript
 * 
 * @package WSM
 * @since 1.0.0
 */

import Alpine from 'alpinejs';
import { gsap } from 'gsap';

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Admin functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeAdmin();
});

/**
 * Initialize admin functionality
 */
function initializeAdmin() {
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize animations
    initializeAnimations();
    
    // Initialize form validation
    initializeFormValidation();
    
    // Initialize real-time updates
    initializeRealTimeUpdates();
}

/**
 * Initialize tooltips
 */
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

/**
 * Show tooltip
 * @param {Event} event 
 */
function showTooltip(event) {
    const element = event.target;
    const tooltipText = element.getAttribute('data-tooltip');
    
    if (!tooltipText) return;
    
    const tooltip = document.createElement('div');
    tooltip.className = 'wsm-tooltip';
    tooltip.textContent = tooltipText;
    
    document.body.appendChild(tooltip);
    
    // Position tooltip
    const rect = element.getBoundingClientRect();
    tooltip.style.position = 'absolute';
    tooltip.style.top = `${rect.top - tooltip.offsetHeight - 8}px`;
    tooltip.style.left = `${rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)}px`;
    tooltip.style.zIndex = '9999';
    
    // Animate in
    gsap.fromTo(tooltip, 
        { opacity: 0, y: 10 },
        { opacity: 1, y: 0, duration: 0.2 }
    );
    
    element._tooltip = tooltip;
}

/**
 * Hide tooltip
 * @param {Event} event 
 */
function hideTooltip(event) {
    const element = event.target;
    const tooltip = element._tooltip;
    
    if (tooltip) {
        gsap.to(tooltip, {
            opacity: 0,
            y: 10,
            duration: 0.2,
            onComplete: () => {
                if (tooltip.parentNode) {
                    tooltip.parentNode.removeChild(tooltip);
                }
            }
        });
        
        delete element._tooltip;
    }
}

/**
 * Initialize animations
 */
function initializeAnimations() {
    // Animate progress bars
    const progressBars = document.querySelectorAll('.wsm-progress-fill');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        
        gsap.to(bar, {
            width: width,
            duration: 1,
            ease: 'power2.out'
        });
    });
    
    // Animate step transitions
    const steps = document.querySelectorAll('.wsm-step');
    steps.forEach((step, index) => {
        gsap.fromTo(step,
            { opacity: 0, y: 20 },
            { opacity: 1, y: 0, duration: 0.5, delay: index * 0.1 }
        );
    });
}

/**
 * Initialize form validation
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('.wsm-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', handleFormSubmit);
        
        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', validateField);
            input.addEventListener('input', clearFieldError);
        });
    });
}

/**
 * Handle form submission
 * @param {Event} event 
 */
function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validate form
    if (!validateForm(form)) {
        return;
    }
    
    // Show loading state
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    submitButton.textContent = 'Processing...';
    submitButton.disabled = true;
    
    // Submit form
    submitForm(data)
        .then(response => {
            if (response.success) {
                showNotification('Form submitted successfully!', 'success');
                form.reset();
            } else {
                showNotification(response.message || 'An error occurred', 'error');
            }
        })
        .catch(error => {
            console.error('Form submission error:', error);
            showNotification('An error occurred while submitting the form', 'error');
        })
        .finally(() => {
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        });
}

/**
 * Validate form
 * @param {HTMLFormElement} form 
 * @returns {boolean}
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
        if (!validateField({ target: input })) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Validate field
 * @param {Event} event 
 * @returns {boolean}
 */
function validateField(event) {
    const field = event.target;
    const value = field.value.trim();
    const type = field.type;
    const required = field.hasAttribute('required');
    
    clearFieldError(event);
    
    let isValid = true;
    let errorMessage = '';
    
    // Required validation
    if (required && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    }
    
    // Type-specific validation
    if (value && type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }
    
    if (value && type === 'url') {
        try {
            new URL(value);
        } catch {
            isValid = false;
            errorMessage = 'Please enter a valid URL';
        }
    }
    
    if (value && type === 'password' && value.length < 8) {
        isValid = false;
        errorMessage = 'Password must be at least 8 characters long';
    }
    
    // Show error if invalid
    if (!isValid) {
        showFieldError(field, errorMessage);
    }
    
    return isValid;
}

/**
 * Show field error
 * @param {HTMLElement} field 
 * @param {string} message 
 */
function showFieldError(field, message) {
    const errorElement = document.createElement('div');
    errorElement.className = 'wsm-field-error';
    errorElement.textContent = message;
    
    field.classList.add('wsm-field-error');
    field.parentNode.appendChild(errorElement);
    
    // Animate error
    gsap.fromTo(errorElement,
        { opacity: 0, y: -10 },
        { opacity: 1, y: 0, duration: 0.3 }
    );
}

/**
 * Clear field error
 * @param {Event} event 
 */
function clearFieldError(event) {
    const field = event.target;
    const errorElement = field.parentNode.querySelector('.wsm-field-error');
    
    if (errorElement) {
        gsap.to(errorElement, {
            opacity: 0,
            y: -10,
            duration: 0.3,
            onComplete: () => {
                if (errorElement.parentNode) {
                    errorElement.parentNode.removeChild(errorElement);
                }
            }
        });
    }
    
    field.classList.remove('wsm-field-error');
}

/**
 * Submit form data
 * @param {Object} data 
 * @returns {Promise}
 */
async function submitForm(data) {
    const response = await fetch(wsmAdmin.ajaxUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'wsm_submit_form',
            nonce: wsmAdmin.nonce,
            ...data
        })
    });
    
    return await response.json();
}

/**
 * Initialize real-time updates
 */
function initializeRealTimeUpdates() {
    // Update migration status every 5 seconds
    setInterval(updateMigrationStatus, 5000);
    
    // Update system status every 30 seconds
    setInterval(updateSystemStatus, 30000);
}

/**
 * Update migration status
 */
async function updateMigrationStatus() {
    const activeMigrations = document.querySelectorAll('[data-migration-id]');
    
    for (const element of activeMigrations) {
        const migrationId = element.getAttribute('data-migration-id');
        
        try {
            const response = await fetch(`${wsmAdmin.restUrl}migration/${migrationId}`, {
                headers: {
                    'X-WP-Nonce': wsmAdmin.nonce
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                updateMigrationElement(element, data.data);
            }
        } catch (error) {
            console.error('Failed to update migration status:', error);
        }
    }
}

/**
 * Update migration element
 * @param {HTMLElement} element 
 * @param {Object} migration 
 */
function updateMigrationElement(element, migration) {
    const statusElement = element.querySelector('.wsm-migration-status');
    const progressElement = element.querySelector('.wsm-progress-fill');
    
    if (statusElement) {
        statusElement.textContent = migration.status;
        statusElement.className = `wsm-migration-status wsm-status-${migration.status}`;
    }
    
    if (progressElement) {
        progressElement.style.width = `${migration.progress}%`;
    }
    
    // If migration is complete, stop updating
    if (['completed', 'failed', 'cancelled'].includes(migration.status)) {
        element.removeAttribute('data-migration-id');
    }
}

/**
 * Update system status
 */
async function updateSystemStatus() {
    try {
        const response = await fetch(`${wsmAdmin.restUrl}system-status`, {
            headers: {
                'X-WP-Nonce': wsmAdmin.nonce
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            updateSystemStatusElements(data.data);
        }
    } catch (error) {
        console.error('Failed to update system status:', error);
    }
}

/**
 * Update system status elements
 * @param {Object} status 
 */
function updateSystemStatusElements(status) {
    const elements = {
        'memory-usage': status.memory_usage,
        'disk-space': status.disk_space,
        'active-migrations': status.active_migrations
    };
    
    Object.entries(elements).forEach(([key, value]) => {
        const element = document.querySelector(`[data-status="${key}"]`);
        if (element) {
            element.textContent = value;
        }
    });
}

/**
 * Show notification
 * @param {string} message 
 * @param {string} type 
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `wsm-notification wsm-notification-${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Position notification
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.padding = '12px 20px';
    notification.style.borderRadius = '6px';
    notification.style.color = 'white';
    notification.style.fontWeight = '500';
    notification.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
    
    // Set background color based on type
    const colors = {
        success: '#28a745',
        error: '#dc3545',
        warning: '#ffc107',
        info: '#17a2b8'
    };
    
    notification.style.backgroundColor = colors[type] || colors.info;
    
    // Animate in
    gsap.fromTo(notification,
        { opacity: 0, x: 100 },
        { opacity: 1, x: 0, duration: 0.3 }
    );
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        gsap.to(notification, {
            opacity: 0,
            x: 100,
            duration: 0.3,
            onComplete: () => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }
        });
    }, 5000);
}

// Export functions for global use
window.WSMAdmin = {
    showNotification,
    validateForm,
    updateMigrationStatus
};
