// ============================================
// SIDEBAR TOGGLE
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            
            // Save state to localStorage
            if(sidebar.classList.contains('active')) {
                localStorage.setItem('sidebarState', 'active');
            } else {
                localStorage.removeItem('sidebarState');
            }
        });
    }
    
    // Restore sidebar state on mobile
    if(window.innerWidth < 992) {
        const sidebarState = localStorage.getItem('sidebarState');
        if(sidebarState === 'active') {
            sidebar.classList.add('active');
        }
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if(window.innerWidth < 992) {
            if(!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
});

// ============================================
// AUTO-HIDE ALERTS
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});

// ============================================
// CONFIRM DELETE
// ============================================
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        if(!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });
});

// ============================================
// TABLE ROW CLICK (Make entire row clickable)
// ============================================
document.querySelectorAll('tr[data-href]').forEach(row => {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function(e) {
        if(!e.target.closest('a') && !e.target.closest('button')) {
            window.location.href = this.dataset.href;
        }
    });
});

// ============================================
// FILE UPLOAD PREVIEW
// ============================================
function setupFileUpload() {
    const fileInput = document.querySelector('input[type="file"]');
    const fileUploadArea = document.querySelector('.file-upload-area');
    
    if(fileInput && fileUploadArea) {
        // Click to upload
        fileUploadArea.addEventListener('click', function() {
            fileInput.click();
        });
        
        // File selected
        fileInput.addEventListener('change', function() {
            if(this.files.length > 0) {
                const fileName = this.files[0].name;
                const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
                
                fileUploadArea.innerHTML = `
                    <i class="fas fa-file-check fa-3x text-success mb-3"></i>
                    <p class="mb-1"><strong>${fileName}</strong></p>
                    <p class="text-muted small">${fileSize} MB</p>
                `;
            }
        });
        
        // Drag and drop
        fileUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        fileUploadArea.addEventListener('dragleave', function() {
            this.classList.remove('dragover');
        });
        
        fileUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            if(e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                
                const fileName = e.dataTransfer.files[0].name;
                const fileSize = (e.dataTransfer.files[0].size / 1024 / 1024).toFixed(2);
                
                this.innerHTML = `
                    <i class="fas fa-file-check fa-3x text-success mb-3"></i>
                    <p class="mb-1"><strong>${fileName}</strong></p>
                    <p class="text-muted small">${fileSize} MB</p>
                `;
            }
        });
    }
}

setupFileUpload();

// ============================================
// FORM VALIDATION
// ============================================
(function() {
    'use strict';
    
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });
})();

// ============================================
// CHARACTER COUNTER FOR TEXTAREAS
// ============================================
document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
    const maxLength = textarea.getAttribute('maxlength');
    const counter = document.createElement('div');
    counter.className = 'text-muted small text-end mt-1';
    counter.innerHTML = `<span class="current">0</span> / ${maxLength} characters`;
    
    textarea.parentNode.appendChild(counter);
    
    textarea.addEventListener('input', function() {
        const current = this.value.length;
        counter.querySelector('.current').textContent = current;
        
        if(current > maxLength * 0.9) {
            counter.classList.add('text-warning');
        } else {
            counter.classList.remove('text-warning');
        }
    });
});

// ============================================
// DATATABLES INITIALIZATION (If using DataTables)
// ============================================
/*
if(typeof $.fn.DataTable !== 'undefined') {
    $('.data-table').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });
}
*/

// ============================================
// TOOLTIPS INITIALIZATION
// ============================================
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// ============================================
// COPY TO CLIPBOARD
// ============================================
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 m-3 alert alert-success';
        toast.innerHTML = '<i class="fas fa-check-circle me-2"></i>Copied to clipboard!';
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 2000);
    });
}

// ============================================
// PRINT FUNCTION
// ============================================
function printPage() {
    window.print();
}

// ============================================
// EXPORT TO CSV (Simple version)
// ============================================
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        cols.forEach(col => {
            csvRow.push(col.innerText);
        });
        csv.push(csvRow.join(','));
    });
    
    const csvString = csv.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename + '.csv';
    a.click();
}

console.log('Admin Panel JS Loaded ✅');