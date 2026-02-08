/**
 * ========================================
 * CUSTOM JAVASCRIPT - KASIR TOKO AMANAH
 * Vibrant & Interactive Experience
 * ========================================
 */

(function() {
    'use strict';

    // ========================================
    // DOM READY
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        
        // Initialize all features
        initAnimations();
        initTooltips();
        initConfirmations();
        initNumberFormatting();
        initSearchHighlight();
        initAutoHideAlerts();
        initSmoothScroll();
        initBackToTop();
        initFormValidation();
        initLoadingStates();
        
        console.log('🚀 Kasir Toko Amanah - Script Loaded!');
    });

    // ========================================
    // ANIMATIONS ON SCROLL
    // ========================================
    function initAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.card').forEach(card => {
            observer.observe(card);
        });
    }

    // ========================================
    // BOOTSTRAP TOOLTIPS
    // ========================================
    function initTooltips() {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => 
            new bootstrap.Tooltip(tooltipTriggerEl)
        );
    }

    // ========================================
    // CONFIRMATION DIALOGS
    // ========================================
    function initConfirmations() {
        // Delete confirmations
        document.querySelectorAll('[data-confirm-delete]').forEach(button => {
            button.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm-delete');
                if (!confirm(message || 'Apakah Anda yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                    return false;
                }
            });
        });

        // General confirmations
        document.querySelectorAll('[data-confirm]').forEach(button => {
            button.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm');
                if (!confirm(message || 'Apakah Anda yakin?')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    }

    // ========================================
    // NUMBER FORMATTING (Rupiah)
    // ========================================
    function initNumberFormatting() {
        // Format input currency
        document.querySelectorAll('.format-rupiah').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = this.value.replace(/[^,\d]/g, '');
                let split = value.split(',');
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                this.value = rupiah;
            });
        });

        // Format number only input
        document.querySelectorAll('.number-only').forEach(input => {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    }

    // ========================================
    // SEARCH HIGHLIGHT
    // ========================================
    function initSearchHighlight() {
        document.querySelectorAll('.search-input').forEach(input => {
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const targetTable = document.querySelector(this.getAttribute('data-target'));
                
                if (!targetTable) return;

                const rows = targetTable.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                        row.classList.add('slide-in-right');
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    }

    // ========================================
    // AUTO HIDE ALERTS
    // ========================================
    function initAutoHideAlerts() {
        // Skip alert dengan class .alert-permanent
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        
        alerts.forEach(alert => {
            // Auto hide after 5 seconds
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    }

    // ========================================
    // SMOOTH SCROLL
    // ========================================
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                e.preventDefault();
                const target = document.querySelector(href);
                
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // ========================================
    // BACK TO TOP BUTTON
    // ========================================
    function initBackToTop() {
        // Create back to top button
        const backToTopBtn = document.createElement('button');
        backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        backToTopBtn.className = 'btn btn-primary back-to-top';
        backToTopBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: none;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: all 0.3s;
        `;
        
        document.body.appendChild(backToTopBtn);

        // Show/hide based on scroll
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'block';
                backToTopBtn.classList.add('fade-in');
            } else {
                backToTopBtn.style.display = 'none';
            }
        });

        // Scroll to top on click
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========================================
    // FORM VALIDATION ENHANCEMENT
    // ========================================
    function initFormValidation() {
        const forms = document.querySelectorAll('.needs-validation');
        
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Focus first invalid field
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
                
                form.classList.add('was-validated');
            }, false);
        });

        // Real-time validation
        document.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });

            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') || this.classList.contains('is-valid')) {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                }
            });
        });
    }

    // ========================================
    // LOADING STATES
    // ========================================
    function initLoadingStates() {
        // Add loading state to forms on submit
        document.querySelectorAll('form').forEach(form => {
            // Skip form penjualan (transaksi) karena punya logic sendiri
            if (form.id === 'formPenjualan' || form.id === 'formTambahPelangganPenjualan') {
                return;
            }
            
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('[type="submit"]');
                
                if (submitBtn && this.checkValidity()) {
                    // Jangan disable jika tombol sudah punya onclick handler khusus
                    if (submitBtn.hasAttribute('data-custom-handler')) {
                        return;
                    }
                    
                    submitBtn.disabled = true;
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                    
                    // Re-enable after 5 seconds (safety)
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }, 5000);
                }
            });
        });

        // Store original button text
        document.querySelectorAll('[type="submit"]').forEach(btn => {
            if (!btn.hasAttribute('data-original-text')) {
                btn.setAttribute('data-original-text', btn.innerHTML);
            }
        });
    }

    // ========================================
    // UTILITY FUNCTIONS
    // ========================================

    // Format number to Rupiah
    window.formatRupiah = function(angka, prefix = 'Rp ') {
        const numberString = angka.toString().replace(/[^,\d]/g, '');
        const split = numberString.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix + rupiah;
    };

    // Show toast notification
    window.showToast = function(message, type = 'success') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show toast-notification`;
        toast.style.cssText = 'margin-bottom: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        toastContainer.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(toast);
            bsAlert.close();
        }, 5000);
    };

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(container);
        return container;
    }

    // Copy to clipboard
    window.copyToClipboard = function(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Berhasil disalin ke clipboard!', 'success');
        }).catch(() => {
            showToast('Gagal menyalin ke clipboard!', 'danger');
        });
    };

    // Print element
    window.printElement = function(elementId) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
        printWindow.document.write('</head><body>');
        printWindow.document.write(element.innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 250);
    };

    // Show loading overlay
    window.showLoading = function(message = 'Loading...') {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        `;
        overlay.innerHTML = `
            <div class="text-center text-white">
                <div class="spinner-border mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h4>${message}</h4>
            </div>
        `;
        document.body.appendChild(overlay);
    };

    // Hide loading overlay
    window.hideLoading = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    };

    // Debounce function
    window.debounce = function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    };

    // Helper function untuk force enable button (debugging)
    window.forceEnableButton = function(buttonId) {
        const btn = document.getElementById(buttonId);
        if (btn) {
            btn.disabled = false;
            btn.removeAttribute('disabled');
            console.log('✅ Button enabled:', buttonId);
            return true;
        }
        console.log('❌ Button not found:', buttonId);
        return false;
    };

    // Helper untuk check keranjang transaksi
    window.checkKeranjang = function() {
        const tbody = document.getElementById('keranjang_body');
        if (!tbody) {
            console.log('⚠️ Keranjang tidak ditemukan');
            return;
        }
        
        const rows = tbody.querySelectorAll('tr:not(#empty_row)');
        console.log('🛒 Jumlah item di keranjang:', rows.length);
        
        const btn = document.getElementById('btn_submit');
        if (btn) {
            console.log('🔘 Status tombol disabled:', btn.disabled);
            console.log('🔘 Attribute disabled:', btn.hasAttribute('disabled'));
        }
    };

    /* ========================================
   DATATABLES CUSTOMIZATION
   ======================================== */
    if (typeof $.fn.DataTable !== 'undefined') {
        // DataTables default settings
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
            responsive: true,
            autoWidth: false
        });
    }

    // ========================================
    // KEYBOARD SHORTCUTS
    // ========================================
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K = Focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('.dataTables_filter input, .search-input');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }

        // ESC = Close modals
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            });
        }
    });

    // ========================================
    // PERFORMANCE OPTIMIZATION
    // ========================================
    
    // Lazy load images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img.lazy').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // ========================================
    // CONSOLE MESSAGE
    // ========================================
    console.log('%c🏪 Kasir Toko Amanah', 'color: #667eea; font-size: 24px; font-weight: bold;');
    console.log('%c✨ Vibrant Gradient Theme Active', 'color: #764ba2; font-size: 14px;');
    console.log('%cMade with 💜 by Claude AI', 'color: #11998e; font-size: 12px;');

})();