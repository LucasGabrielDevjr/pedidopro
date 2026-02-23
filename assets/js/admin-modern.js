/**
 * PEDIDO PRO - PAINEL ADMIN MODERNO
 * JavaScript Principal
 * Versão: 2.0
 */

(function() {
    'use strict';

    // ==========================================
    // CONFIGURAÇÕES
    // ==========================================
    
    const Config = {
        animationSpeed: 300,
        chartColors: {
            primary: '#EA1D2C',
            success: '#00CC66',
            warning: '#FFA500',
            info: '#2196F3'
        }
    };

    // ==========================================
    // INICIALIZAÇÃO
    // ==========================================
    
    document.addEventListener('DOMContentLoaded', function() {
        initSidebar();
        initMobileMenu();
        initTooltips();
        initAnimations();
        initDashboard();
        console.log('✅ Pedido Pro - Painel Admin Moderno carregado');
    });

    // ==========================================
    // SIDEBAR
    // ==========================================
    
    function initSidebar() {
        const sidebar = document.querySelector('.sidebar, .slim-sidebar');
        const menuItems = document.querySelectorAll('.sidebar ul li a, .sidebar-menu li a');
        
        if (!sidebar) return;

        // Marcar item ativo baseado na URL
        const currentPage = window.location.pathname;
        menuItems.forEach(item => {
            const href = item.getAttribute('href');
            if (href && currentPage.includes(href)) {
                item.classList.add('active');
                item.closest('li')?.classList.add('active');
            }
        });

        // Hover effect suave
        menuItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
    }

    // ==========================================
    // MOBILE MENU
    // ==========================================
    
    function initMobileMenu() {
        // Criar botão de menu mobile se não existir
        if (window.innerWidth <= 768) {
            const header = document.querySelector('.header, .slim-header');
            if (header && !document.querySelector('.mobile-menu-toggle')) {
                const toggleBtn = document.createElement('button');
                toggleBtn.className = 'mobile-menu-toggle';
                toggleBtn.innerHTML = '<i class="fa fa-bars"></i>';
                toggleBtn.style.cssText = `
                    background: var(--primary-color);
                    border: none;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 18px;
                `;
                
                header.insertBefore(toggleBtn, header.firstChild);

                toggleBtn.addEventListener('click', function() {
                    const sidebar = document.querySelector('.sidebar, .slim-sidebar');
                    sidebar?.classList.toggle('active');
                });
            }
        }

        // Fechar sidebar ao clicar fora (mobile)
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                const sidebar = document.querySelector('.sidebar, .slim-sidebar');
                const toggle = document.querySelector('.mobile-menu-toggle');
                
                if (sidebar && !sidebar.contains(e.target) && !toggle?.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }

    // ==========================================
    // TOOLTIPS
    // ==========================================
    
    function initTooltips() {
        const elementsWithTooltip = document.querySelectorAll('[data-tooltip]');
        
        elementsWithTooltip.forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltipText = this.getAttribute('data-tooltip');
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip-modern';
                tooltip.textContent = tooltipText;
                tooltip.style.cssText = `
                    position: absolute;
                    background: #333;
                    color: white;
                    padding: 6px 12px;
                    border-radius: 4px;
                    font-size: 12px;
                    white-space: nowrap;
                    z-index: 10000;
                    pointer-events: none;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                tooltip.style.left = (rect.left + (rect.width - tooltip.offsetWidth) / 2) + 'px';
                
                this.tooltipElement = tooltip;
            });

            element.addEventListener('mouseleave', function() {
                if (this.tooltipElement) {
                    this.tooltipElement.remove();
                    this.tooltipElement = null;
                }
            });
        });
    }

    // ==========================================
    // ANIMAÇÕES
    // ==========================================
    
    function initAnimations() {
        // Fade in ao rolar
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.card, .dashboard-card, .stat-card').forEach(el => {
            observer.observe(el);
        });

        // Animação de números contadores
        animateCounters();
    }

    function animateCounters() {
        const counters = document.querySelectorAll('.stat-card-value, .metric-value, .card-value');
        
        counters.forEach(counter => {
            const target = parseInt(counter.textContent.replace(/[^0-9]/g, ''));
            if (isNaN(target)) return;

            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target.toLocaleString('pt-BR');
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current).toLocaleString('pt-BR');
                }
            }, 20);
        });
    }

    // ==========================================
    // DASHBOARD
    // ==========================================
    
    function initDashboard() {
        // Atualizar cards automaticamente
        setInterval(updateDashboardCards, 30000); // A cada 30 segundos

        // Inicializar gráficos se houver
        if (typeof Chart !== 'undefined') {
            initCharts();
        }
    }

    function updateDashboardCards() {
        // Esta função será usada para atualizar cards via AJAX
        // Por enquanto, só adiciona um efeito visual
        const cards = document.querySelectorAll('.stat-card, .dashboard-card');
        cards.forEach(card => {
            card.style.opacity = '0.7';
            setTimeout(() => {
                card.style.opacity = '1';
            }, 200);
        });
    }

    function initCharts() {
        // Exemplo de gráfico - adapte conforme necessário
        const chartElement = document.getElementById('salesChart');
        if (!chartElement) return;

        new Chart(chartElement, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Vendas',
                    data: [120, 190, 300, 250, 420, 380],
                    borderColor: Config.chartColors.primary,
                    backgroundColor: 'rgba(234, 29, 44, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // ==========================================
    // UTILITÁRIOS
    // ==========================================
    
    // Mostrar notificação
    window.showNotification = function(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `alert-modern alert-${type}-modern`;
        notification.innerHTML = `
            <i class="fa fa-${type === 'success' ? 'check' : type === 'danger' ? 'times' : 'info'}-circle"></i>
            <div>${message}</div>
        `;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            animation: slideInRight 0.3s ease;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    };

    // Loading overlay
    window.showLoading = function() {
        if (document.querySelector('.loading-overlay')) return;
        
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="spinner spinner-lg"></div>';
        document.body.appendChild(overlay);
    };

    window.hideLoading = function() {
        const overlay = document.querySelector('.loading-overlay');
        if (overlay) overlay.remove();
    };

    // Confirmar ação
    window.confirmAction = function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    };

    // ==========================================
    // ANIMAÇÕES CSS
    // ==========================================
    
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        .mobile-menu-toggle {
            display: none;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block !important;
            }
        }
    `;
    document.head.appendChild(style);

})();
