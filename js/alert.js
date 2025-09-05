document.getElementById('addToCartBtn').addEventListener('click', function () {
    // Custom alert message
    showCustomAlert("🎉 Item added to your cart successfully!");
});

function showCustomAlert(message) {
    // Create the alert box
    const alertBox = document.createElement('div');
    alertBox.textContent = message;
    
    // Style it
    alertBox.style.position = 'fixed';
    alertBox.style.bottom = '20px';
    alertBox.style.right = '20px';
    alertBox.style.padding = '15px 20px';
    alertBox.style.backgroundColor = '#28a745';
    alertBox.style.color = '#fff';
    alertBox.style.fontSize = '16px';
    alertBox.style.borderRadius = '5px';
    alertBox.style.boxShadow = '0 4px 6px rgba(0,0,0,0.1)';
    alertBox.style.zIndex = '1000';
    alertBox.style.transition = 'opacity 0.5s ease';
    alertBox.style.opacity = '1';

    document.body.appendChild(alertBox);

    // Auto dismiss after 3 seconds
    setTimeout(() => {
        alertBox.style.opacity = '0';
        setTimeout(() => document.body.removeChild(alertBox), 500);
    }, 3000);
}