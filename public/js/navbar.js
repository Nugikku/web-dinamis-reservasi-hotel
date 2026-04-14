document.addEventListener('DOMContentLoaded', function() {
    
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
        // Jika scroll lebih dari 50px
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            // Jika kembali ke paling atas
            navbar.classList.remove('navbar-scrolled');
        }
    });

});