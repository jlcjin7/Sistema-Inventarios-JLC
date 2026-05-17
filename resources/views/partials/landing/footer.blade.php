<footer>
    <div class="container">
        <div class="footer-top">
            <div class="footer-info">
                <a href="#inicio" class="logo">
                    <i class="fas fa-desktop"></i>
                    <span>{{ $global_config['site_name'] ?? 'LabInventory' }}</span>
                </a>
                <p>{{ $global_config['site_description'] ?? 'Sistema de inventarios de equipos de computación para laboratorios de informática.' }}</p>
            </div>
            
            <div class="footer-links">
                <h4>Enlaces</h4>
                <ul>
                    <li><a href="#caracteristicas">Características</a></li>
                    <li><a href="#beneficios">Beneficios</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Soporte</h4>
                <ul>
                    <li><a href="#">Centro de ayuda</a></li>
                </ul>
            </div>
            
            <div class="footer-contact">
                <h4>Contacto</h4>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $global_config['contact_email'] ?? 'hola@labinventory.com' }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-building"></i>
                    <span>{{ $global_config['institution_name'] ?? 'Laboratorio de Ingeniería' }}</span>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $global_config['site_name'] ?? 'LabInventory' }}. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
