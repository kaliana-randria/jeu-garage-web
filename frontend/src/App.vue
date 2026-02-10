<template>
  <div>
    <!-- Landing Page -->
    <LandingPage v-if="currentView === 'landing'" 
                 @navigate-to-clients="goToClients" 
                 @navigate-to-admin="goToAdmin" />
    
    <!-- Vue Clients (mode public) -->
    <div v-else-if="currentView === 'clients'" class="app-container">
      <PublicMenu @go-to-landing="goToLanding" @go-to-admin="goToAdmin" />
      <div class="main-content">
        <Client @show-historique="handleShowHistorique" />
        <HistoriqueClient v-if="showHistoriquePublic && selectedClient" 
                          :client="selectedClient" 
                          @back="showHistoriquePublic = false" />
      </div>
    </div>
    
    <!-- Vue Login Admin -->
    <Login v-else-if="currentView === 'admin-login'" 
           @login-success="handleLoginSuccess" 
           @go-back="goToLanding" />
    
    <!-- Vue Admin (après login) -->
    <div v-else-if="currentView === 'admin' && isLogged" class="app-container">
      <Menu :view="adminView" 
            @change-view="adminView = $event" 
            @logout="logout" 
            @go-to-public="goToLanding" />
      <div class="main-content">
        <Dashboard v-if="adminView === 'interventions'" />
        <ClientDashboard v-if="adminView === 'clients-dashboard'" />
        <GestionIntervention v-if="adminView === 'elements'" />
        <Client v-if="adminView === 'clients-admin'" 
                @show-historique="handleShowHistoriqueAdmin" />
        <HistoriqueClient v-if="adminView === 'historique-client' && selectedClient" 
                          :client="selectedClient" 
                          @back="adminView = 'clients-admin'" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import LandingPage from "./components/LandingPage.vue";
import PublicMenu from "./components/PublicMenu.vue";
import Client from "./components/Client.vue";
import HistoriqueClient from "./components/HistoriqueClient.vue";
import Login from "./components/Login.vue";
import Menu from "./components/Menu.vue";
import Dashboard from "./components/Dashboard.vue";
import ClientDashboard from "./components/ClientDashboard.vue";
import GestionIntervention from "./components/GestionIntervention.vue";

import "./assets/dashboard.css";
import "./assets/menu.css";
import "./assets/gestion.css";

// États principaux
const currentView = ref("landing"); // 'landing', 'clients', 'admin-login', 'admin'
const adminView = ref("interventions");
const selectedClient = ref(null);
const showHistoriquePublic = ref(false);
const isLogged = ref(!!localStorage.getItem("token"));

onMounted(() => {
  currentView.value = "landing";
});

// Navigation
const goToLanding = () => {
  currentView.value = "landing";
  selectedClient.value = null;
  showHistoriquePublic.value = false;
  adminView.value = "interventions";
};

const goToClients = () => {
  currentView.value = "clients";
  showHistoriquePublic.value = false;
};

const goToAdmin = () => {
  if (isLogged.value) {
    currentView.value = "admin";
    adminView.value = "interventions";
  } else {
    currentView.value = "admin-login";
  }
};

const handleLoginSuccess = () => {
  isLogged.value = true;
  currentView.value = "admin";
  adminView.value = "interventions";
};

const logout = () => {
  localStorage.removeItem("token");
  isLogged.value = false;
  currentView.value = "landing";
  adminView.value = "interventions";
};

// Gestion historique
const handleShowHistorique = (client) => {
  console.log("Historique public pour:", client);
  if (client && client.client_id) {
    selectedClient.value = client;
    showHistoriquePublic.value = true;
  }
};

const handleShowHistoriqueAdmin = (client) => {
  console.log("Historique admin pour:", client);
  if (client && client.client_id) {
    selectedClient.value = client;
    adminView.value = "historique-client";
  }
};
</script>

<style scoped>
.app-container {
  display: flex;
  min-height: 100vh;
}

.main-content {
  flex: 1;
  padding: 20px;
  background: #f5f7fa;
  overflow-y: auto;
}
</style>