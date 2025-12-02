// js/include-footer.js
function includeFooter() {
    fetch('footer.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('footer-container').innerHTML = data;
        })
        .catch(error => console.error('Error loading footer:', error));
}

// Load footer when page is ready
document.addEventListener('DOMContentLoaded', includeFooter);