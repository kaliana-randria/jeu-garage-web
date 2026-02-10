<template>
  <nav class="menu">
    <div class="menu-header">
      <h2>Autocraft</h2>
    </div>
    
    <ul class="menu-list">
        <li>
        <a href="#" @click.prevent="goToPublic" class="public-link">
          <i class="fas fa-home"></i> Page d'Accueil
        </a>
      </li>
      <li>
        <a href="#" @click.prevent="$emit('change-view', 'interventions')" 
           :class="{ active: view === 'interventions' }">
          <i class="fas fa-chart-line"></i> Tableau de bord
        </a>
      </li>
      <li>
        <a href="#" @click.prevent="$emit('change-view', 'clients-dashboard')" 
           :class="{ active: view === 'clients-dashboard' }">
          <i class="fas fa-tachometer-alt"></i> Dashboard Clients
        </a>
      </li>
      <li>
        <a href="#" @click.prevent="$emit('change-view', 'elements')" 
           :class="{ active: view === 'elements' }">
          <i class="fas fa-tools"></i> Gestion Interventions
        </a>
      </li>
      <li class="menu-divider"></li>
    
      <li>
        <a href="#" @click.prevent="$emit('logout')" class="logout-link">
          <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
      </li>
    </ul>
  </nav>
</template>

<script setup>
import { ref, onMounted } from "vue";

const props = defineProps({
  view: {
    type: String,
    default: 'interventions'
  }
});

const emit = defineEmits(['change-view', 'logout', 'go-to-public']);
const userEmail = ref('');

const goToPublic = () => {

  emit('go-to-public');
};


onMounted(() => {
  const token = localStorage.getItem("token");
  if (token) {
    try {
      const payload = JSON.parse(atob(token.split('.')[1]));
      userEmail.value = payload.email || 'Administrateur';
    } catch (e) {
      userEmail.value = 'Administrateur';
    }
  }
});
</script>

<style scoped>
.menu {
  background: white;
  color: #0f3884;
  padding: 1rem;
  min-height: 100vh;
  width: 250px;
  display: flex;
  flex-direction: column;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.menu-header {
  padding: 1rem;
  text-align: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  margin-bottom: 1rem;
}

.menu-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #0f3884;
}

.user-info {
  margin: 0.5rem 0 0;
  font-size: 0.85rem;
  opacity: 0.8;
}

.menu-list {
  list-style: none;
  padding: 0;
  margin: 0;
  flex: 1;
}

.menu-list li {
  margin: 0.5rem 0;
}

.menu-list a {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  color:#0f3884;
  text-decoration: none;
  border-radius: 5px;
  transition: all 0.3s ease;
  font-size: 0.95rem;
}

.menu-list a:hover {
  background-color: rgba(99, 179, 237, 0.1);
  color:#0f3884;
  transform: translateX(5px);
}

.menu-list a.active {
  background-color: rgba(99, 179, 237, 0.2);
  color:#0f3884;
  border-left: 3px solid #63b3ed;
  font-weight: 600;
}

.menu-list a i {
  width: 20px;
  text-align: center;
}

.menu-divider {
  height: 1px;
  background: rgba(255, 255, 255, 0.1);
  margin: 1rem 0;
}

.public-link {
  color: #0f3884 !important;
}



.logout-link {
  color:#0f3884 !important;
}

</style>