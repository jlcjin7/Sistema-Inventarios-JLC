@extends('layouts.app')

@section('title', ($global_config['site_name'] ?? 'LabInventory') . ' - Sistema de Inventarios para Laboratorios')

@section('content')
    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="container">
            <div class="hero-content">

                <h1>Control total de los <span class="text-gradient">equipos</span> de tu laboratorio</h1>
                <p>Gestiona, monitorea y optimiza todos los equipos de computación de tu laboratorio desde una sola plataforma moderna, rápida y segura.</p>
                
                <div class="hero-btns">
                    <a href="#contacto" class="btn-primary-cta">Comenzar ahora <i class="fas fa-arrow-right"></i></a>
                    <a href="#caracteristicas" class="btn-secondary-cta">Saber más</a>
                </div>

                <div class="hero-features">
                    <div class="h-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Seguro</span>
                        <p>Protección de tus datos</p>
                    </div>
                    <div class="h-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Confiable</span>
                        <p>Información siempre disponible</p>
                    </div>
                    <div class="h-feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Fácil de usar</span>
                        <p>Interfaz intuitiva y eficiente</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('assets/img/hero.png') }}" alt="LabInventory Dashboard Mockup">
            </div>
        </div>
    </section>

    <!-- Dark Features Grid -->
    <section id="caracteristicas" class="features-grid">
        <div class="container">
            <x-feature-card icon="fa-tv" title="Inventario centralizado">
                Ten todos tus equipos registrados y organizados en un solo lugar.
            </x-feature-card>
            
            <x-feature-card icon="fa-shield-alt" title="Control y seguridad">
                Gestiona accesos, estados y mantenimientos para asegurar la vida útil de tus equipos.
            </x-feature-card>

            <x-feature-card icon="fa-chart-line" title="Reportes inteligentes">
                Genera reportes detallados y toma decisiones basadas en datos reales.
            </x-feature-card>

            <x-feature-card icon="fa-network-wired" title="Acceso desde tu red local">
                Diseñado para funcionar de forma rápida y segura dentro de tu laboratorio.
            </x-feature-card>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="beneficios" class="benefits">
        <div class="container">
            <div class="section-header">
                <span class="subtitle">¿Por qué elegirnos?</span>
                <h2>Beneficios que transforman tu laboratorio</h2>
                <p>Optimiza recursos y mejora la experiencia de gestión con herramientas diseñadas específicamente para entornos educativos y técnicos.</p>
            </div>
            
            <div class="benefits-grid">
                <x-benefit-card icon="fa-bolt" title="Eficiencia operativa">
                    Reduce el tiempo dedicado a auditorías manuales y búsqueda de equipos en un 60%.
                </x-benefit-card>

                <x-benefit-card icon="fa-shield-alt" title="Seguridad garantizada">
                    Mantén un registro histórico de quién usa cada equipo y en qué estado se encuentra.
                </x-benefit-card>

                <x-benefit-card icon="fa-hand-holding-usd" title="Ahorro de costos">
                    Evita compras innecesarias identificando equipos subutilizados o en stock.
                </x-benefit-card>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="contact">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info-side">
                    <div class="section-header">
                        <span class="subtitle">Contacto</span>
                        <h2>¿Tienes alguna duda?</h2>
                        <p>Estamos aquí para ayudarte a implementar la mejor solución para tu centro de cómputo.</p>
                    </div>
                    
                    <div class="info-items">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Ubicación</h4>
                                <p>Av. Principal #123, Ciudad Universitaria</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <h4>Teléfono</h4>
                                <p>+52 123 456 7890</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p>{{ $global_config['contact_email'] ?? 'soporte@labinventory.com' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form-side">
                    @if(session('success'))
                        <div id="contacto-success-alert" style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; transition: opacity 0.6s ease, transform 0.6s ease;">
                            <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('contacto.store') }}" method="POST" class="contact-form">
                        @csrf
                        <div class="form-group">
                            <label for="name">Nombre completo</label>
                            <input type="text" id="name" name="name" placeholder="Tu nombre..." required>
                        </div>
                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="tu@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Mensaje</label>
                            <textarea id="message" name="message" rows="5" placeholder="¿Cómo podemos ayudarte?" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Enviar mensaje <i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('contacto-success-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.remove();
                }, 600);
            }, 5000);
        }
    });
</script>
@endpush
