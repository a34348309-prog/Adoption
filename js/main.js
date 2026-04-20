// Main Javascript for Pet Haven
document.addEventListener("DOMContentLoaded", () => {
    console.log("Pet Haven initialized.");
    
    // Example: Auto-hide flash messages after 5 seconds
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.display = 'none';
        }, 5000);
    });
});