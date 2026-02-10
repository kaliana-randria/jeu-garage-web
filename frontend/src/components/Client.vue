<template>
  <div class="client-page">
    <h2>Clients & réparations</h2>

    <div v-if="loading" class="loading">
      Chargement des données...
    </div>

    <div v-else-if="error" class="error">
      {{ error }}
    </div>

    <table v-else>
      <thead>
        <tr>
          <th>Client</th>
          <th>Email</th>
          <th>Véhicule</th>
          <th>Statut réparation</th>
          <th>Progression</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="(c, index) in clientsWithReparations" :key="index">
          <td>
        
            <a href="#" @click.prevent="$emit('show-historique', {
              client_id: c.client_id,
              login: c.login
            })">
              {{ c.login }}
            </a>
          </td>


          <td>{{ c.email }}</td>
          <td>{{ c.immatriculation || 'N/A' }}</td>
          <td>
            <span :class="statusClass(c.statut)">
              {{ getStatusText(c.statut) }}
            </span>
          </td>
          <td>
            <div v-if="c.reparation_id" class="progress-container">
              <div class="progress-bar">
                <div class="progress" :style="progressStyle(c.statut)">
                  {{ progressValue(c.statut) }}%
                </div>
              </div>
              <div class="progress-details">
                <small v-if="c.date_debut">
                  Début: {{ formatDate(c.date_debut) }}
                </small>
                <small v-if="c.date_fin">
                  Fin: {{ formatDate(c.date_fin) }}
                </small>
              </div>
            </div>
            <div v-else class="no-reparation">
              Aucune réparation
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import axios from "axios";

const clients = ref([]);
const loading = ref(true);
const error = ref(null);

onMounted(async () => {
  try {
    loading.value = true;
    const response = await axios.get("http://localhost:8001/api/clients-reparations", {
      headers: {
        Authorization: `Bearer ${localStorage.getItem("token")}`,
      },
    });

    if (response.data && response.data.success) {
      clients.value = Array.isArray(response.data.clients) ? response.data.clients : [];
    } else {
      error.value = response.data?.message || "Erreur lors de la récupération des données";
    }
  } catch (err) {
    console.error("Erreur lors du chargement des clients", err);
    error.value = "Impossible de charger les données. Veuillez réessayer.";

    if (err.response) {
      console.error("Response data:", err.response.data);
      console.error("Response status:", err.response.status);
    }
  } finally {
    loading.value = false;
  }
});

// Filtrer pour ne montrer que les clients avec réparations
const clientsWithReparations = computed(() => {
  return clients.value.filter(client => client.reparation_id !== null);
});

const progressValue = (statut) => {
  if (statut === 1) return 50;
  if (statut === 2) return 100;
  return 0;
};

const progressStyle = (statut) => {
  const width = progressValue(statut) + '%';
  let backgroundColor = '#e74c3c';

  if (statut === 1) {
    backgroundColor = '#f1c40f';
  } else if (statut === 2) {
    backgroundColor = '#2ecc71'; 
  }

  return {
    width: width,
    backgroundColor: backgroundColor
  };
};

const getStatusText = (statut) => {
  switch (statut) {
    case 0: return 'En attente';
    case 1: return 'En cours';
    case 2: return 'Terminée';
    default: return 'Non définie';
  }
};

const statusClass = (statut) => {
  switch (statut) {
    case 0: return 'status-pending';
    case 1: return 'status-in-progress';
    case 2: return 'status-completed';
    default: return 'status-unknown';
  }
};

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
};

const historique = ref([]);
const showHistorique = async (clientId, clientLogin) => {
  try {
    loading.value = true;
    const response = await axios.get(
      `http://localhost:8001/api/clients/${clientId}/reparations`,
      {
        headers: { Authorization: `Bearer ${localStorage.getItem("token")}` },
      }
    );

    if (response.data && response.data.success) {
      historique.value = response.data.reparations;
      alert(`Historique des réparations pour ${clientLogin} :\n` +
        historique.value.map(r =>
          `Date début: ${formatDate(r.date_debut)}, Montant: ${r.montant || 'N/A'}`
        ).join("\n")
      );
    } else {
      alert(response.data?.message || "Erreur lors du chargement de l'historique");
    }
  } catch (err) {
    console.error(err);
    alert("Impossible de récupérer l'historique du client");
  } finally {
    loading.value = false;
  }
};

</script>

<style scoped>
.client-page {
    background: #f2f2f2;
    font-family: 'Poppins', sans-serif;
    padding: 40px;
    color: #2d3436;
}

.client-page h2 {
    font-size: 28px;
    font-weight: 600;
    color: #0f3884;
    margin-bottom: 20px;
}


.container {
    max-width: 1200px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);


    opacity: 0;
    animation: slideUpFade 0.6s forwards;
}


.loading,
.error {
    text-align: center;
    padding: 40px;
    font-size: 16px;
}

.error {
    color: #e74c3c;
}


table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #f5f5f5;
    font-weight: 600;
}

.progress-container {
    min-width: 200px;
}

.progress-bar {
    width: 100%;
    height: 24px;
    background-color: #ecf0f1;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 5px;
}

.progress {
    height: 100%;
    color: white;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    line-height: 24px;
    transition: width 0.6s ease;
    border-radius: 12px;
}

.progress-details {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #7f8c8d;
    margin-top: 5px;
}

.no-reparation {
    color: #95a5a6;
    font-style: italic;
    font-size: 14px;
}


.status-pending {
    display: inline-block;
    padding: 4px 8px;
    background-color: #f8d7da;
    color: #721c24;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.status-in-progress {
    display: inline-block;
    padding: 4px 8px;
    background-color: #fff3cd;
    color: #856404;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.status-completed {
    display: inline-block;
    padding: 4px 8px;
    background-color: #d4edda;
    color: #155724;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.status-unknown {
    display: inline-block;
    padding: 4px 8px;
    background-color: #e2e3e5;
    color: #383d41;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

/* Animation */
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

</style>