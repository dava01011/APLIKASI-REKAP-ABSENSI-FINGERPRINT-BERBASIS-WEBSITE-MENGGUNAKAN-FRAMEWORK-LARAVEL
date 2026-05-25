// JavaScript untuk Ganti Tema
document.addEventListener('DOMContentLoaded', function() {
    console.log('Theme system loaded');

    // Theme configuration
    const themes = {
        light: {
            '--primary': '#4361ee',
            '--secondary': '#3f37c9',
            '--accent': '#f72585',
            '--success': '#4cc9f0',
            '--warning': '#f9c74f',
            '--danger': '#f94144',
            '--dark': '#2b2d42',
            '--light': '#f8f9fa',
            '--sidebar-bg': '#ffffff',
            '--sidebar-color': '#4a4a6a',
            '--sidebar-hover': '#f0f2f5',
            '--sidebar-active': '#4361ee',
            '--bg-color': '#f5f7fb',
            '--text-color': '#4a4a6a',
            '--card-bg': '#ffffff',
            '--card-shadow': '0 10px 20px rgba(0, 0, 0, 0.05)',
            '--border-color': 'rgba(0, 0, 0, 0.03)'
        },
        dark: {
            '--primary': '#6366f1',
            '--secondary': '#4f46e5',
            '--accent': '#ec4899',
            '--success': '#06d6a0',
            '--warning': '#fbbf24',
            '--danger': '#ef4444',
            '--dark': '#f8fafc',
            '--light': '#1e293b',
            '--sidebar-bg': '#1e293b',
            '--sidebar-color': '#cbd5e1',
            '--sidebar-hover': '#334155',
            '--sidebar-active': '#6366f1',
            '--bg-color': '#0f172a',
            '--text-color': '#e2e8f0',
            '--card-bg': '#1e293b',
            '--card-shadow': '0 10px 20px rgba(0, 0, 0, 0.3)',
            '--border-color': 'rgba(255, 255, 255, 0.1)'
        },
        blue: {
            '--primary': '#3b82f6',
            '--secondary': '#1d4ed8',
            '--accent': '#06b6d4',
            '--success': '#10b981',
            '--warning': '#f59e0b',
            '--danger': '#ef4444',
            '--dark': '#1e3a8a',
            '--light': '#dbeafe',
            '--sidebar-bg': '#1e40af',
            '--sidebar-color': '#dbeafe',
            '--sidebar-hover': '#3730a3',
            '--sidebar-active': '#60a5fa',
            '--bg-color': '#eff6ff',
            '--text-color': '#1e3a8a',
            '--card-bg': '#ffffff',
            '--card-shadow': '0 10px 20px rgba(59, 130, 246, 0.1)',
            '--border-color': 'rgba(59, 130, 246, 0.1)'
        },
        green: {
            '--primary': '#10b981',
            '--secondary': '#059669',
            '--accent': '#06d6a0',
            '--success': '#10b981',
            '--warning': '#f59e0b',
            '--danger': '#ef4444',
            '--dark': '#065f46',
            '--light': '#ecfdf5',
            '--sidebar-bg': '#065f46',
            '--sidebar-color': '#d1fae5',
            '--sidebar-hover': '#047857',
            '--sidebar-active': '#34d399',
            '--bg-color': '#f0fdf4',
            '--text-color': '#065f46',
            '--card-bg': '#ffffff',
            '--card-shadow': '0 10px 20px rgba(16, 185, 129, 0.1)',
            '--border-color': 'rgba(16, 185, 129, 0.1)'
        }
    };

    // Theme management class
    class ThemeManager {
        constructor() {
            this.currentTheme = this.getSavedTheme() || 'light';
            this.init();
        }

        init() {
            this.applyTheme(this.currentTheme);
            this.createThemeSelector();
            this.addThemeToggleButton();
        }

        getSavedTheme() {
            return localStorage.getItem('app-theme');
        }

        saveTheme(theme) {
            localStorage.setItem('app-theme', theme);
        }

        applyTheme(themeName) {
            const theme = themes[themeName];
            if (!theme) return;

            const root = document.documentElement;
            Object.entries(theme).forEach(([property, value]) => {
                root.style.setProperty(property, value);
            });

            this.currentTheme = themeName;
            this.saveTheme(themeName);
            this.updateActiveThemeIndicator(themeName);
            this.updateThemeToggleButton(themeName);

            // Dispatch theme change event
            document.dispatchEvent(new CustomEvent('themeChanged', {
                detail: { theme: themeName }
            }));
        }

        createThemeSelector() {
            // Create theme selector dropdown
            const themeSelector = document.createElement('div');
            themeSelector.className = 'theme-selector';
            themeSelector.innerHTML = `
                <div class="theme-selector-dropdown">
                    <button class="theme-toggle-btn" id="themeToggle">
                        <i class="fas fa-palette"></i>
                        <span>Tema</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="theme-options">
                        <div class="theme-option" data-theme="light">
                            <div class="theme-preview light-theme"></div>
                            <span>Light</span>
                        </div>
                        <div class="theme-option" data-theme="dark">
                            <div class="theme-preview dark-theme"></div>
                            <span>Dark</span>
                        </div>
                        <div class="theme-option" data-theme="blue">
                            <div class="theme-preview blue-theme"></div>
                            <span>Blue</span>
                        </div>
                        <div class="theme-option" data-theme="green">
                            <div class="theme-preview green-theme"></div>
                            <span>Green</span>
                        </div>
                    </div>
                </div>
            `;

            // Add to header actions
            const headerActions = document.querySelector('.header-actions');
            if (headerActions) {
                headerActions.appendChild(themeSelector);
            }

            // Add event listeners
            this.setupThemeSelectorEvents();
        }

        setupThemeSelectorEvents() {
            const themeToggle = document.getElementById('themeToggle');
            const themeOptions = document.querySelector('.theme-options');
            const themeOptionElements = document.querySelectorAll('.theme-option');

            if (themeToggle) {
                themeToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    themeOptions.classList.toggle('show');
                });
            }

            themeOptionElements.forEach(option => {
                option.addEventListener('click', () => {
                    const theme = option.getAttribute('data-theme');
                    this.applyTheme(theme);
                    themeOptions.classList.remove('show');
                });
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', () => {
                themeOptions?.classList.remove('show');
            });
        }

        addThemeToggleButton() {
            // Add quick theme toggle button (light/dark only)
            const themeToggleBtn = document.createElement('button');
            themeToggleBtn.className = 'theme-switcher-btn';
            themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
            themeToggleBtn.title = 'Toggle theme';

            themeToggleBtn.addEventListener('click', () => {
                const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
                this.applyTheme(newTheme);
            });

            // Add to header
            const headerActions = document.querySelector('.header-actions');
            if (headerActions) {
                headerActions.appendChild(themeToggleBtn);
            }
        }

        updateActiveThemeIndicator(themeName) {
            document.querySelectorAll('.theme-option').forEach(option => {
                option.classList.remove('active');
                if (option.getAttribute('data-theme') === themeName) {
                    option.classList.add('active');
                }
            });
        }

        updateThemeToggleButton(themeName) {
            const themeToggleBtn = document.querySelector('.theme-switcher-btn');
            if (themeToggleBtn) {
                const icon = themeToggleBtn.querySelector('i');
                if (themeName === 'dark') {
                    icon.className = 'fas fa-sun';
                    themeToggleBtn.title = 'Switch to light theme';
                } else {
                    icon.className = 'fas fa-moon';
                    themeToggleBtn.title = 'Switch to dark theme';
                }
            }
        }

        // Method to get current theme
        getCurrentTheme() {
            return this.currentTheme;
        }

        // Method to cycle through themes
        cycleThemes() {
            const themeNames = Object.keys(themes);
            const currentIndex = themeNames.indexOf(this.currentTheme);
            const nextIndex = (currentIndex + 1) % themeNames.length;
            this.applyTheme(themeNames[nextIndex]);
        }
    }

    // Initialize theme manager
    const themeManager = new ThemeManager();

    // Make theme manager globally available
    window.themeManager = themeManager;

    // Listen for theme changes
    document.addEventListener('themeChanged', (event) => {
        console.log('Theme changed to:', event.detail.theme);

        // Update charts or other theme-dependent components
        updateChartsOnThemeChange(event.detail.theme);
    });

    // Function to update charts based on theme
    function updateChartsOnThemeChange(theme) {
        // This would update your Chart.js instances
        const charts = document.querySelectorAll('canvas');
        charts.forEach(chart => {
            const chartInstance = Chart.getChart(chart);
            if (chartInstance) {
                // Update chart colors based on theme
                chartInstance.update();
            }
        });
    }

    // Keyboard shortcut for theme cycling (Alt + T)
    document.addEventListener('keydown', (e) => {
        if (e.altKey && e.key === 't') {
            e.preventDefault();
            themeManager.cycleThemes();
        }
    });

    // Add CSS for theme selector
    const style = document.createElement('style');
    style.textContent = `
        .theme-selector {
            position: relative;
        }

        .theme-toggle-btn {
            background: var(--sidebar-hover);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: var(--transition);
        }

        .theme-toggle-btn:hover {
            background: var(--primary);
            color: white;
        }

        .theme-options {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 8px;
            min-width: 150px;
            box-shadow: var(--card-shadow);
            display: none;
            z-index: 1000;
            margin-top: 5px;
        }

        .theme-options.show {
            display: block;
        }

        .theme-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            color: var(--text-color);
        }

        .theme-option:hover {
            background: var(--sidebar-hover);
        }

        .theme-option.active {
            background: var(--primary);
            color: white;
        }

        .theme-preview {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 2px solid var(--border-color);
        }

        .light-theme {
            background: linear-gradient(135deg, #4361ee 0%, #f72585 100%);
        }

        .dark-theme {
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
        }

        .blue-theme {
            background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
        }

        .green-theme {
            background: linear-gradient(135deg, #10b981 0%, #06d6a0 100%);
        }

        .theme-switcher-btn {
            background: var(--sidebar-hover);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 16px;
        }

        .theme-switcher-btn:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .theme-toggle-btn span {
                display: none;
            }

            .theme-toggle-btn {
                padding: 8px;
            }
        }
    `;
    document.head.appendChild(style);
});

// Export theme manager for global use
window.ThemeManager = class ThemeManager {
    static getThemes() {
        return ['light', 'dark', 'blue', 'green'];
    }

    static setTheme(themeName) {
        if (window.themeManager) {
            window.themeManager.applyTheme(themeName);
        }
    }

    static getCurrentTheme() {
        return window.themeManager?.getCurrentTheme() || 'light';
    }
};
