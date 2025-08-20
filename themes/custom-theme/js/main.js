// Custom Theme JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('Custom theme loaded successfully!');
    
    // モバイルメニュートグルの例
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-navigation');
    
    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', function() {
            navigation.classList.toggle('mobile-open');
        });
    }
});
