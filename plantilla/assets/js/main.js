document.addEventListener('DOMContentLoaded', () => {
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const mobileNav = document.querySelector('.mobile-nav-overlay');
    const mobileLinks = document.querySelectorAll('.mobile-nav-links a');
    const landingHeader = document.querySelector('header:not(.top-header)');

    // Toggle Mobile Menu
    if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', () => {
            mobileBtn.classList.toggle('active');
            mobileNav.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
            
            // Change icon
            const icon = mobileBtn.querySelector('i');
            if (mobileBtn.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close menu on link click
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileBtn.classList.remove('active');
                mobileNav.classList.remove('active');
                document.body.classList.remove('no-scroll');
                const icon = mobileBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
    }

    // Header scroll effect
    if (landingHeader) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                landingHeader.classList.add('scrolled');
            } else {
                landingHeader.classList.remove('scrolled');
            }
        });
    }

    // Dashboard specific: Menu Toggle (if exists)
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => {
            // This is for mobile dashboard view
            if (window.innerWidth <= 768) {
                if (sidebar.style.width === '260px') {
                    sidebar.style.width = '0';
                } else {
                    sidebar.style.width = '260px';
                }
            }
        });
    }
});
