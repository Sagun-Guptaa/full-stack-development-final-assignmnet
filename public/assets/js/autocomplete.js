/**
 * Autocomplete Search JavaScript (public copy)
 * Student Record Management System
 */

document.addEventListener('DOMContentLoaded', function() {
    const autocompleteInput = document.getElementById('autocomplete');
    const resultsContainer = document.getElementById('autocomplete-results');
    
    if (!autocompleteInput) return;
    
    function debounce(func, delay) {
        let timeoutId;
        return function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(func.bind(this), delay);
        };
    }
    
    autocompleteInput.addEventListener('keyup', debounce(function() {
        const query = this.value.trim();
        
        if (query.length < 1) {
            resultsContainer.innerHTML = '';
            resultsContainer.classList.remove('active');
            return;
        }
        
        // Fetch results from AJAX endpoint (use public index router)
        fetch('/index.php?page=ajax-search&q=' + encodeURIComponent(query))
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                displayResults(data);
                resultsContainer.classList.add('active');
            })
            .catch(error => {
                console.error('Error:', error);
                resultsContainer.innerHTML = '<div class="error">Error fetching results</div>';
                resultsContainer.classList.add('active');
            });
    }, 300));
    
    document.addEventListener('click', function(event) {
        if (event.target !== autocompleteInput) {
            resultsContainer.innerHTML = '';
            resultsContainer.classList.remove('active');
        }
    });
    
    function displayResults(results) {
        resultsContainer.innerHTML = '';
        
        if (!results || results.length === 0) {
            resultsContainer.innerHTML = '<div class="result-item">No results found</div>';
            return;
        }
        
        results.forEach(function(student) {
            const div = document.createElement('div');
            div.className = 'result-item';
            div.innerHTML = '<strong>' + escapeHtml(student.name) + '</strong> (ID: ' + student.id + ')';
            div.onclick = function() {
                window.location.href = '/index.php?page=edit&id=' + encodeURIComponent(student.id);
            };
            resultsContainer.appendChild(div);
        });
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
