<template>
    <div class="landing-page">
   
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h1>Autocraft</h1>
                </div>
                <div class="nav-menu">
                    <a href="#" @click.prevent="goToClients" class="nav-link">
                        <i class="fas fa-users"></i> Liste des Clients
                    </a>
                    <a href="#" @click.prevent="goToAdmin" class="nav-link admin-link">
                        <i class="fas fa-lock"></i> Administration
                    </a>
                </div>
            </div>
        </nav>

  
        <section class="hero">
            <div class="hero-content">
                <h2 class="hero-title">Gestion de Réparations Automobiles</h2>
                <p class="hero-subtitle">
                    Système de gestion complet pour votre garage automobile
                </p>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000"
                    alt="Garage automobile">
            </div>
        </section>

        >
        <section class="features">
            <h3 class="section-title">Fonctionnalités</h3>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h4>Gestion des Clients</h4>
                    <p>Consultez la liste complète de vos clients et leur historique de réparations</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4>Suivi des Réparations</h4>
                    <p>Suivez l'état des réparations en temps réel</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Tableau de Bord</h4>
                    <p>Statistiques et analyses complètes pour votre activité</p>
                </div>
            </div>
        </section>


        <footer class="footer">
            <p>© 2026 Autocraft - Tous droits réservés</p>
            <p class="footer-contact">
                <i class="fas fa-phone"></i> 01 23 45 67 89 |
                <i class="fas fa-envelope"></i> contact@garageautopro.com
            </p>
        </footer>
    </div>
</template>

<script setup>
const emit = defineEmits(['navigate-to-clients', 'navigate-to-admin']);

const goToClients = () => {
    console.log('Navigation vers clients');
    emit('navigate-to-clients');
};

const goToAdmin = () => {
    console.log('Navigation vers admin');
    emit('navigate-to-admin');
};
</script>

<style scoped>
.landing-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    font-family: 'Poppins', sans-serif;
}


@keyframes slideUpFade {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }

    100% {
        opacity: 1;
        transform: translateY(0);
    }
}


.navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    animation: slideUpFade 0.6s ease forwards;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-logo h1 {
    margin: 0;
    color: #0f3884;
    font-size: 1.8rem;
    animation: slideUpFade 0.6s ease forwards;
}

.nav-menu {
    display: flex;
    gap: 2rem;
}

.nav-link {
    text-decoration: none;
    color: #0f3884;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    animation: slideUpFade 0.6s ease forwards;
}

.nav-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.admin-link {
    color: #0f3884 !important;
}


.hero {
    max-width: 1200px;
    margin: 0 auto;
    padding: 4rem 2rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    animation: slideUpFade 0.8s ease forwards;
}

.hero-content {
    padding-right: 2rem;
    animation: slideUpFade 0.8s ease forwards;
}

.hero-title {
    font-size: 3rem;
    color: #0f3884;
    margin-bottom: 1rem;
    line-height: 1.2;
    animation: slideUpFade 1s ease forwards;
}

.hero-subtitle {
    font-size: 1.2rem;
    color: #203c71;
    margin-bottom: 2rem;
    animation: slideUpFade 1s ease forwards;
}

.hero-image {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    animation: slideUpFade 1s ease forwards;
}

.hero-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.hero-image:hover img {
    transform: scale(1.05);
}


.features {
    max-width: 1200px;
    margin: 0 auto;
    padding: 4rem 2rem;
    background: white;
    border-radius: 20px;
    margin-top: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    animation: slideUpFade 1s ease forwards;
}

.section-title {
    text-align: center;
    font-size: 2.5rem;
    color: #0f3884;
    margin-bottom: 3rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    border-radius: 10px;
    background: #f8fafc;
    transition: all 0.3s ease;
    animation: slideUpFade 1s ease forwards;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    background: white;
}

.feature-icon {
    font-size: 3rem;
    color: #0f3884;
    margin-bottom: 1rem;
}

.feature-card h4 {
    color: #0f3884;
    margin-bottom: 1rem;
}

.feature-card p {
    color: #718096;
    line-height: 1.6;
}


.footer {
    text-align: center;
    padding: 2rem;
    background: #0f3884;
    color: white;
    margin-top: 4rem;
    animation: slideUpFade 1s ease forwards;
}

.footer-contact {
    margin-top: 0.5rem;
    color: #cbd5e0;
}

.footer-contact i {
    margin: 0 0.5rem;
}


@media (max-width: 768px) {
    .hero {
        grid-template-columns: 1fr;
        text-align: center;
        padding: 2rem 1rem;
    }

    .hero-content {
        padding-right: 0;
    }

    .hero-title {
        font-size: 2rem;
    }

    .hero-buttons {
        flex-direction: column;
    }

    .nav-menu {
        gap: 1rem;
    }

    .nav-container {
        flex-direction: column;
        gap: 1rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }
}
</style>