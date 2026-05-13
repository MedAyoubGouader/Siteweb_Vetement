// public/assets/js/app.js
console.log("Shop JS loaded.");

// Simple validation logic or interactions can go here
document.addEventListener("DOMContentLoaded", () => {
    // Auto-hide alert messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});
