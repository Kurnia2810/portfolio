// Admin Dashboard Interactive Features
// 3D Portfolio Web Application

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();
});

function initDashboard() {
    // Add animation to stat cards
    animateStatCards();
    
    // Add current time display
    updateClock();
    setInterval(updateClock, 1000);
    
    // Add welcome message animation
    animateWelcome();
    
    // Add tooltips
    initTooltips();
    
    // Add keyboard shortcuts
    initKeyboardShortcuts();
}

// Animate stat cards on load
function animateStatCards() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// Update clock in real-time
function updateClock() {
    const clockElement = document.getElementById('liveClock');
    if (!clockElement) return;
    
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    
    clockElement.textContent = now.toLocaleDateString('id-ID', options);
}

// Animate welcome message
function animateWelcome() {
    const welcome = document.querySelector('.dashboard-container h1');
    if (!welcome) return;
    
    welcome.style.animation = 'fadeInDown 0.8s ease';
}

// Initialize tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const text = e.target.getAttribute('data-tooltip');
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = text;
    tooltip.id = 'active-tooltip';
    
    document.body.appendChild(tooltip);
    
    const rect = e.target.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
    
    setTimeout(() => {
        tooltip.style.opacity = '1';
    }, 10);
}

function hideTooltip() {
    const tooltip = document.getElementById('active-tooltip');
    if (tooltip) {
        tooltip.style.opacity = '0';
        setTimeout(() => {
            tooltip.remove();
        }, 200);
    }
}

// Keyboard shortcuts
function initKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Alt + D = Dashboard
        if (e.altKey && e.key === 'd') {
            e.preventDefault();
            window.location.href = 'dashboard.php';
        }
        
        // Alt + P = Profile
        if (e.altKey && e.key === 'p') {
            e.preventDefault();
            window.location.href = 'edit_profile.php';
        }
        
        // Alt + J = Projects (J for proJects)
        if (e.altKey && e.key === 'j') {
            e.preventDefault();
            window.location.href = 'manage_projects.php';
        }
        
        // Alt + M = Messages
        if (e.altKey && e.key === 'm') {
            e.preventDefault();
            window.location.href = 'view_messages.php';
        }
        
        // Alt + L = Logout
        if (e.altKey && e.key === 'l') {
            e.preventDefault();
            if (confirm('Logout dari admin dashboard?')) {
                if (typeof logout === 'function') {
                    logout();
                } else {
                    window.location.href = '../php/logout_supabase.php';
                }
            }
        }
    });
}

// Notification system
class NotificationSystem {
    constructor() {
        this.container = this.createContainer();
    }
    
    createContainer() {
        let container = document.getElementById('notification-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notification-container';
            container.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 10000;
                display: flex;
                flex-direction: column;
                gap: 10px;
            `;
            document.body.appendChild(container);
        }
        return container;
    }
    
    show(message, type = 'info', duration = 3000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        
        const colors = {
            success: '#28a745',
            error: '#dc3545',
            warning: '#ffc107',
            info: '#17a2b8'
        };
        
        notification.style.cssText = `
            background: ${colors[type] || colors.info};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            max-width: 350px;
            animation: slideInRight 0.3s ease;
            cursor: pointer;
        `;
        
        notification.innerHTML = `
            <strong>${type.toUpperCase()}</strong><br>
            ${message}
        `;
        
        notification.onclick = () => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        };
        
        this.container.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, duration);
    }
}

// Create global notification instance
window.notify = new NotificationSystem();

// Progress bar for page loads
window.addEventListener('load', function() {
    const progressBar = document.createElement('div');
    progressBar.id = 'page-progress';
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        z-index: 99999;
        transition: width 0.3s ease;
    `;
    document.body.appendChild(progressBar);
    
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 30;
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            setTimeout(() => {
                progressBar.style.opacity = '0';
                setTimeout(() => progressBar.remove(), 300);
            }, 500);
        }
        progressBar.style.width = progress + '%';
    }, 100);
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .tooltip {
        position: fixed;
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        font-size: 0.875rem;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.2s ease;
        z-index: 10000;
    }
    
    .tooltip::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 5px solid rgba(0, 0, 0, 0.9);
    }
`;
document.head.appendChild(style);

// Smooth scroll to top button
function createScrollTopButton() {
    const button = document.createElement('button');
    button.id = 'scrollToTop';
    button.innerHTML = '↑';
    button.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 1000;
        display: none;
    `;
    
    button.onclick = () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    };
    
    document.body.appendChild(button);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            button.style.display = 'block';
            setTimeout(() => button.style.opacity = '1', 10);
        } else {
            button.style.opacity = '0';
            setTimeout(() => button.style.display = 'none', 300);
        }
    });
}

// Initialize scroll button
window.addEventListener('load', createScrollTopButton);

// Auto-save form drafts
class FormDraftManager {
    constructor(formId) {
        this.formId = formId;
        this.form = document.getElementById(formId);
        this.storageKey = `draft_${formId}`;
        
        if (this.form) {
            this.init();
        }
    }
    
    init() {
        this.loadDraft();
        this.form.addEventListener('input', () => this.saveDraft());
        this.form.addEventListener('submit', () => this.clearDraft());
    }
    
    saveDraft() {
        const formData = new FormData(this.form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            if (value && typeof value === 'string') {
                data[key] = value;
            }
        }
        
        localStorage.setItem(this.storageKey, JSON.stringify(data));
        console.log('Draft saved');
    }
    
    loadDraft() {
        const draft = localStorage.getItem(this.storageKey);
        
        if (draft) {
            const data = JSON.parse(draft);
            
            for (let key in data) {
                const input = this.form.querySelector(`[name="${key}"]`);
                if (input && input.type !== 'file') {
                    input.value = data[key];
                }
            }
            
            console.log('Draft loaded');
            
            if (window.notify) {
                notify.show('Draft loaded from previous session', 'info', 2000);
            }
        }
    }
    
    clearDraft() {
        localStorage.removeItem(this.storageKey);
        console.log('Draft cleared');
    }
}

// Export utilities
window.DashboardUtils = {
    NotificationSystem,
    FormDraftManager,
    animateStatCards,
    updateClock
};
