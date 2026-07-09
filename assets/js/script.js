/**
 * Car Rental Application - JavaScript Utilities
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('[data-confirm]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // Initialize pagination
    initPagination();

    // Dark Mode Toggle Logic
    const themeToggleBtns = document.querySelectorAll('.theme-toggle');
    const themeIcons = document.querySelectorAll('.theme-toggle i');
    
    function updateThemeIcon(theme) {
        themeIcons.forEach(icon => {
            if (theme === 'dark') {
                icon.classList.remove('bi-moon-stars-fill');
                icon.classList.add('bi-sun-fill');
            } else {
                icon.classList.remove('bi-sun-fill');
                icon.classList.add('bi-moon-stars-fill');
            }
        });
    }

    // Set initial icon
    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateThemeIcon(currentTheme);

    themeToggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    });
});

/**
 * Calculate rental total price
 * @param {number} pricePerDay - Price per day
 * @param {string} startDate - Start date string
 * @param {string} endDate - End date string
 * @returns {object} - { days, total }
 */
function calculateRentalPrice(pricePerDay, startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    // Calculate difference in days
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // Minimum 1 day
    const days = Math.max(1, diffDays);
    const total = pricePerDay * days;
    
    return { days, total };
}

/**
 * Format currency in Indonesian Rupiah
 * @param {number} amount
 * @returns {string}
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
}

/**
 * Update rental price display on date change
 */
function updateRentalPrice() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const pricePerDay = parseFloat(document.getElementById('price_per_day')?.value || 0);
    const totalDisplay = document.getElementById('total_price_display');
    const totalInput = document.getElementById('total_price');
    const daysDisplay = document.getElementById('days_display');
    
    if (startDateInput && endDateInput && startDateInput.value && endDateInput.value) {
        const result = calculateRentalPrice(pricePerDay, startDateInput.value, endDateInput.value);
        
        if (totalDisplay) {
            totalDisplay.textContent = formatCurrency(result.total);
        }
        if (totalInput) {
            totalInput.value = result.total;
        }
        if (daysDisplay) {
            daysDisplay.textContent = result.days + ' day(s)';
        }
    }
}

/**
 * Set minimum date for date inputs (today)
 */
function setMinDate() {
    const today = new Date().toISOString().split('T')[0];
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    if (startDateInput) {
        startDateInput.setAttribute('min', today);
        startDateInput.addEventListener('change', function() {
            // Set end date minimum to start date
            if (endDateInput) {
                endDateInput.setAttribute('min', this.value);
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            }
            updateRentalPrice();
        });
    }
    
    if (endDateInput) {
        endDateInput.setAttribute('min', today);
        endDateInput.addEventListener('change', updateRentalPrice);
    }
}

/**
 * Preview image before upload
 * @param {HTMLInputElement} input
 * @param {string} previewId
 */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Search/filter table rows
 * @param {string} inputId - Search input ID
 * @param {string} tableId - Table ID
 */
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
            
            row.style.display = found ? '' : 'none';
        }
    });
}

/**
 * Print specific element
 * @param {string} elementId
 */
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { padding: 20px; }
                @media print {
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            ${element.innerHTML}
            <script>
                window.onload = function() { window.print(); window.close(); }
            </script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

/**
 * Client-side dynamic pagination for tables and grids
 */
function initPagination() {
    const paginatedElements = document.querySelectorAll('[data-paginate="true"]');
    
    paginatedElements.forEach(function(container) {
        const pageSize = parseInt(container.getAttribute('data-page-size') || '10', 10);
        let items = [];
        
        // Determine items to paginate based on tag type
        if (container.tagName === 'TABLE') {
            const tbody = container.querySelector('tbody');
            if (tbody) {
                items = Array.from(tbody.querySelectorAll('tr'));
            }
        } else {
            // For grids, select direct children
            items = Array.from(container.children);
        }
        
        if (items.length <= pageSize) {
            return; // No pagination needed
        }
        
        let currentPage = 1;
        const totalPages = Math.ceil(items.length / pageSize);
        
        // Create pagination nav element
        const nav = document.createElement('nav');
        nav.className = 'mt-4';
        nav.setAttribute('aria-label', 'Page navigation');
        
        const ul = document.createElement('ul');
        ul.className = 'pagination justify-content-center';
        nav.appendChild(ul);
        
        // Insert nav in DOM
        if (container.tagName === 'TABLE') {
            // Place after the responsive table wrapper if present
            const parent = container.parentElement;
            if (parent && parent.classList.contains('table-responsive')) {
                parent.after(nav);
            } else {
                container.after(nav);
            }
        } else {
            container.after(nav);
        }
        
        function showPage(page) {
            currentPage = page;
            const start = (page - 1) * pageSize;
            const end = start + pageSize;
            
            items.forEach(function(item, idx) {
                if (idx >= start && idx < end) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
            
            renderControls();
        }
        
        function renderControls() {
            ul.innerHTML = '';
            
            // Previous Button
            const prevLi = document.createElement('li');
            prevLi.className = 'page-item ' + (currentPage === 1 ? 'disabled' : '');
            const prevA = document.createElement('a');
            prevA.className = 'page-link';
            prevA.href = '#';
            prevA.innerHTML = '<i class="bi bi-chevron-left"></i>';
            prevA.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage > 1) {
                    showPage(currentPage - 1);
                }
            });
            prevLi.appendChild(prevA);
            ul.appendChild(prevLi);
            
            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = 'page-item ' + (currentPage === i ? 'active' : '');
                const a = document.createElement('a');
                a.className = 'page-link';
                a.href = '#';
                a.textContent = i;
                
                // Styling active state link to use theme color
                if (currentPage === i) {
                    a.style.backgroundColor = 'var(--primary-color, #f97316)';
                    a.style.borderColor = 'var(--primary-color, #f97316)';
                    a.style.color = '#ffffff';
                } else {
                    a.style.color = 'var(--primary-color, #f97316)';
                }
                
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    showPage(i);
                });
                li.appendChild(a);
                ul.appendChild(li);
            }
            
            // Next Button
            const nextLi = document.createElement('li');
            nextLi.className = 'page-item ' + (currentPage === totalPages ? 'disabled' : '');
            const nextA = document.createElement('a');
            nextA.className = 'page-link';
            nextA.href = '#';
            nextA.innerHTML = '<i class="bi bi-chevron-right"></i>';
            nextA.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage < totalPages) {
                    showPage(currentPage + 1);
                }
            });
            nextLi.appendChild(nextA);
            ul.appendChild(nextLi);
        }
        
        // Initialize first page view
        showPage(1);
    });
}
