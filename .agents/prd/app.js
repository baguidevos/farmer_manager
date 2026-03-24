/**
 * FarmManager - JavaScript Interactions
 * Version: 1.0
 * Mars 2026
 */

(function() {
  'use strict';

  // ============================================
  // MODAL MANAGEMENT
  // ============================================

  /**
   * Opens a modal by ID
   * @param {string} modalId - The ID of the modal to open
   */
  function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';

      // Focus first input if exists
      const firstInput = modal.querySelector('input:not([type="checkbox"]):not([type="radio"]), select, textarea');
      if (firstInput) {
        setTimeout(() => firstInput.focus(), 100);
      }
    }
  }

  /**
   * Closes a modal by ID
   * @param {string} modalId - The ID of the modal to close
   */
  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  /**
   * Closes all active modals
   */
  function closeAllModals() {
    const modals = document.querySelectorAll('.modal-overlay.active');
    modals.forEach(modal => {
      modal.classList.remove('active');
    });
    document.body.style.overflow = '';
  }

  // Make openModal and closeModal global
  window.openModal = openModal;
  window.closeModal = closeModal;

  // ============================================
  // TAB MANAGEMENT
  // ============================================

  /**
   * Initializes tab functionality
   */
  function initTabs() {
    const tabContainers = document.querySelectorAll('.tabs');

    tabContainers.forEach(container => {
      const tabs = container.querySelectorAll('.tab');

      tabs.forEach(tab => {
        tab.addEventListener('click', function() {
          // Remove active class from all tabs
          tabs.forEach(t => t.classList.remove('active'));
          // Add active class to clicked tab
          this.classList.add('active');

          // Get the tab panel ID
          const tabId = this.getAttribute('data-tab');

          // Find parent and deactivate all tab contents
          const parent = container.parentElement;
          const tabContents = parent.querySelectorAll('.tab-content');
          tabContents.forEach(content => {
            content.classList.remove('active');
          });

          // Activate the corresponding tab content
          const targetContent = parent.querySelector(`#${tabId}`);
          if (targetContent) {
            targetContent.classList.add('active');
          }
        });
      });
    });
  }

  // ============================================
  // FORM VALIDATION
  // ============================================

  /**
   * Validates a form and returns validation results
   * @param {HTMLFormElement} form - The form to validate
   * @returns {boolean} - Whether the form is valid
   */
  function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(field => {
      const value = field.value.trim();
      const isEmpty = value === '';

      if (isEmpty) {
        isValid = false;
        field.classList.add('error');
        field.classList.remove('valid');
      } else {
        field.classList.remove('error');
        field.classList.add('valid');
      }
    });

    return isValid;
  }

  /**
   * Initializes form validation on submit
   */
  function initFormValidation() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
      form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (validateForm(form)) {
          // Form is valid - would normally submit
          console.log('Form validated successfully');
        } else {
          console.log('Form validation failed');
          // Scroll to first error
          const firstError = form.querySelector('.error');
          if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
          }
        }
      });

      // Real-time validation on blur
      const inputs = form.querySelectorAll('input, select, textarea');
      inputs.forEach(input => {
        input.addEventListener('blur', function() {
          if (this.hasAttribute('required') && !this.value.trim()) {
            this.classList.add('error');
          } else {
            this.classList.remove('error');
          }
        });

        input.addEventListener('input', function() {
          if (this.classList.contains('error') && this.value.trim()) {
            this.classList.remove('error');
          }
        });
      });
    });
  }

  // ============================================
  // SEARCH & FILTER
  // ============================================

  /**
   * Initializes search functionality
   */
  function initSearch() {
    const searchInputs = document.querySelectorAll('.search-box input, .search-input input');

    searchInputs.forEach(input => {
      input.addEventListener('input', debounce(function() {
        const query = this.value.toLowerCase().trim();
        filterTable(query);
      }, 300));
    });
  }

  /**
   * Filters table rows based on search query
   * @param {string} query - The search query
   */
  function filterTable(query) {
    const tables = document.querySelectorAll('.table tbody');

    tables.forEach(tbody => {
      const rows = tbody.querySelectorAll('tr');

      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(query)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  }

  // ============================================
  // CHECKBOX SELECTION
  // ============================================

  /**
   * Initializes checkbox selection functionality
   */
  function initCheckboxSelection() {
    // Select all checkbox
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
      selectAllCheckbox.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.animal-checkbox');
        checkboxes.forEach(cb => {
          cb.checked = this.checked;
        });
        updateBulkActions();
      });
    }

    // Individual checkboxes
    const checkboxes = document.querySelectorAll('.animal-checkbox');
    checkboxes.forEach(cb => {
      cb.addEventListener('change', function() {
        updateBulkActions();
        updateSelectAll();
      });
    });
  }

  /**
   * Updates select all checkbox state
   */
  function updateSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.animal-checkbox');

    if (selectAllCheckbox && checkboxes.length > 0) {
      const allChecked = Array.from(checkboxes).every(cb => cb.checked);
      const noneChecked = Array.from(checkboxes).every(cb => !cb.checked);

      selectAllCheckbox.checked = allChecked;
      selectAllCheckbox.indeterminate = !allChecked && !noneChecked;
    }
  }

  /**
   * Updates bulk actions visibility based on selection
   */
  function updateBulkActions() {
    const selectedCount = document.querySelectorAll('.animal-checkbox:checked').length;
    const resultsCount = document.querySelector('.results-count');

    if (resultsCount) {
      resultsCount.textContent = `${selectedCount} sélectionné(s)`;
    }
  }

  // ============================================
  // UTILITY FUNCTIONS
  // ============================================

  /**
   * Debounce function
   * @param {Function} func - The function to debounce
   * @param {number} wait - The wait time in milliseconds
   * @returns {Function} - The debounced function
   */
  function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  }

  /**
   * Format date to French format
   * @param {Date|string} date - The date to format
   * @returns {string} - Formatted date
   */
  function formatDate(date) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
  }

  /**
   * Format number to French locale
   * @param {number} number - The number to format
   * @returns {string} - Formatted number
   */
  function formatNumber(number) {
    return new Intl.NumberFormat('fr-FR').format(number);
  }

  /**
   * Format currency to French locale
   * @param {number} amount - The amount to format
   * @returns {string} - Formatted currency
   */
  function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-FR', {
      style: 'currency',
      currency: 'EUR'
    }).format(amount);
  }

  // ============================================
  // NAVIGATION
  // ============================================

  /**
   * Initialize navigation active state
   */
  function initNavigation() {
    const currentPath = window.location.pathname;
    const navItems = document.querySelectorAll('.nav-item');

    navItems.forEach(item => {
      const href = item.getAttribute('href');
      if (href && currentPath.endsWith(href)) {
        item.classList.add('active');
      }
    });
  }

  // ============================================
  // BUTTON ACTIONS
  // ============================================

  /**
   * Initialize button click handlers
   */
  function initButtons() {
    // Close modal on backdrop click
    const modalOverlays = document.querySelectorAll('.modal-overlay');
    modalOverlays.forEach(overlay => {
      overlay.addEventListener('click', function(e) {
        if (e.target === this) {
          this.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeAllModals();
      }
    });

    // Modal close buttons
    const closeButtons = document.querySelectorAll('.modal-close');
    closeButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        const modal = this.closest('.modal-overlay');
        if (modal) {
          modal.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
    });
  }

  // ============================================
  // PAGINATION
  // ============================================

  /**
   * Initialize pagination functionality
   */
  function initPagination() {
    const paginationButtons = document.querySelectorAll('.pagination-btn');

    paginationButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        if (this.disabled || this.querySelector('svg')) return;

        paginationButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
      });
    });
  }

  // ============================================
  // TOOLTIPS
  // ============================================

  /**
   * Initialize tooltip functionality
   */
  function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');

    tooltipElements.forEach(el => {
      el.addEventListener('mouseenter', function() {
        // Tooltip is handled by CSS :after pseudo-element
      });
    });
  }

  // ============================================
  // ANIMALS DATA (Mock Data)
  // ============================================

  const animalsData = [
    {
      id: 'BOV-2025-0142',
      name: 'Rebelle',
      species: 'bovin',
      race: 'Charolais',
      sex: 'M',
      birthDate: '2025-03-15',
      weight: 485,
      status: 'actif',
      lot: 'Lot Engraissement A'
    },
    {
      id: 'BOV-2024-0089',
      name: 'Etoile',
      species: 'bovin',
      race: 'Normande',
      sex: 'F',
      birthDate: '2024-05-20',
      weight: 520,
      status: 'gestant',
      lot: 'Lot Reproduction'
    },
    {
      id: 'CAP-2026-0089',
      name: 'Béatrice',
      species: 'caprin',
      race: 'Alpine',
      sex: 'F',
      birthDate: '2026-01-10',
      weight: 62,
      status: 'malade',
      lot: 'Lot Reproduction'
    },
    {
      id: 'CAP-2025-0156',
      name: 'Noisette',
      species: 'caprin',
      race: 'Saanen',
      sex: 'F',
      birthDate: '2025-04-15',
      weight: 58,
      status: 'actif',
      lot: 'Lot Reproduction'
    },
    {
      id: 'OVN-2025-0042',
      name: 'Nicole',
      species: 'ovin',
      race: 'Mouton Noir',
      sex: 'F',
      birthDate: '2025-02-28',
      weight: 75,
      status: 'actif',
      lot: 'Lot Vente Directe'
    },
    {
      id: 'VOL-2026-0008',
      name: 'Cocotte',
      species: 'volaille',
      race: 'Leghorn',
      sex: 'F',
      birthDate: '2026-01-05',
      weight: 2.1,
      status: 'actif',
      lot: 'Lot Reproduction'
    }
  ];

  // Make data available globally
  window.animalsData = animalsData;

  // ============================================
  // INITIALIZATION
  // ============================================

  /**
   * Initialize all functionality when DOM is ready
   */
  function init() {
    initTabs();
    initFormValidation();
    initSearch();
    initCheckboxSelection();
    initNavigation();
    initButtons();
    initPagination();
    initTooltips();

    console.log('FarmManager initialized successfully');
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();