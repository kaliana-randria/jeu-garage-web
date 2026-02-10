<template>
  <div class="dashboard-page">
    <div class="dashboard-wrapper">
      <div class="dashboard-left">
        <h2 class="dashboard-title">Statistiques Clients</h2>
        <div class="calendar-right">
          <div class="filter">
            <label>Mois :</label>
            <select v-model="mois">
              <option value="">Tous les mois</option>
              <option v-for="m in moisDisponibles" :key="m" :value="m">{{ m }}</option>
            </select>
          </div>

          <div class="filter">
            <label>Intervention :</label>
            <select v-model="intervention">
              <option value="">Toutes les interventions</option>
              <option v-for="i in interventions" :key="i.id" :value="i.id">{{ i.nom }}</option>
            </select>
          </div>
        </div>
      </div>
      <div class="graph-section">
        <div class="chart-container">
          <canvas ref="chart"></canvas>
        </div>
        <table v-if="clients.length">
          <thead>
            <tr>
              <th>Client</th>
              <th>Email</th>
              <th>Nombre d'interventions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="c in clients" :key="c.email">
              <td>{{ c.login }}</td>
              <td>{{ c.email }}</td>
              <td>{{ c.nombre_interventions }}</td>
            </tr>
          </tbody>
        </table>

        <p v-else class="empty">
          Aucun client trouvé pour ces filtres.
        </p>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick } from "vue";
import axios from "axios";
import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

const mois = ref("");
const intervention = ref("");
const moisDisponibles = ref(["2026-01", "2026-02", "2026-03"]);
const interventions = ref([]);

const clients = ref([]);
const totalClients = ref(0);

const chart = ref(null);
let chartInstance = null;

const loadStats = async () => {
  try {
    const token = localStorage.getItem("token");
    const { data } = await axios.get("http://localhost:8001/api/stats/clients", {
      params: {
        mois: mois.value || null,
        intervention: intervention.value || null
      },
      headers: { Authorization: `Bearer ${token}` }
    });

    clients.value = data.clients;
    totalClients.value = data.total_clients;

    const labels = clients.value.map(c => c.login);
    const values = clients.value.map(c => c.nombre_interventions);

    await nextTick();
    if (chartInstance) chartInstance.destroy();

    chartInstance = new Chart(chart.value, {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label: "Nombre d'interventions",
          data: values,
          backgroundColor: '#0f3884',
          borderRadius: 20,
          borderSkipped: false,
          barThickness: 'flex',
          hoverBackgroundColor: '#5a6fc0'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { enabled: true } },
        scales: {
          x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: '#999', font: { family: 'sans-serif', size: 13 }, maxRotation: 0, minRotation: 0 }
          },
          y: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: '#999', beginAtZero: true, callback: value => value >= 1000 ? value / 1000 + 'K' : value }
          }
        }
      }
    });

  } catch (error) {
    console.error("Erreur chargement stats clients :", error);
  }
};


const loadInterventions = async () => {
  try {
    const token = localStorage.getItem("token");
    const { data } = await axios.get("http://localhost:8001/api/type-interventions", {
      headers: { Authorization: `Bearer ${token}` }
    });
    interventions.value = data;
  } catch (error) {
    console.error("Erreur chargement types d'intervention :", error);
  }
};

onMounted(() => { loadStats(); loadInterventions(); });
watch([mois, intervention], loadStats);
</script>

<style scoped>
body {
  background: #f2f2f2;
  font-family: 'Poppins', sans-serif;
  margin: 0;
  padding: 40px;
  color: #2d3436;
}

.dashboard-page {
  max-width: 1200px;
  margin: 0 auto;
}

.dashboard-wrapper {
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
}

.dashboard-left {
  flex: 1;
  min-width: 300px;
}

.dashboard-title {
  font-size: 28px;
  font-weight: 600;
  color: #0f3884;
  margin-bottom: 20px;
}

.kpi-container-box {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
  background: #fff;
  padding: 20px;
  border-radius: 20px;
}

.kpi-card {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 15px;
}

.kpi-visual {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

.kpi-visual.total-revenue {
  background: #e8f7f0;
  color: #38b2ac;
}

.kpi-visual.total-count {
  background: #eef2ff;
  color: #6366f1;
}

.kpi-data .kpi-label {
  font-size: 13px;
  color: #8e94a9;
  font-weight: 500;
}

.kpi-data .kpi-value {
  font-size: 24px;
  font-weight: 700;
  color: #1a1f36;
}

.calendar-right {
  display: flex;
  gap: 20px;
  background: #ffffff;
  border-radius: 20px;
  padding: 20px;
  margin-bottom: 20px;
}

.calendar-right .filter {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.calendar-right label {
  font-size: 14px;
  font-weight: 500;
  color: #95a5a6;
}

select {
  padding: 12px 15px;
  border-radius: 15px;
  border: 1px solid #e0e0e0;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  font-weight: 500;
  color: #2d3436;
  background-color: #f9f9f9;
  transition: all 0.3s ease;
}

select:focus {
  outline: none;
  border-color: #0f3884;
  background-color: #ffffff;
}

.graph-section {
  flex: 2;
  min-width: 500px;
}

.chart-container {
  width: 100%;
  height: 400px;
  background: #ffffff;
  border-radius: 25px;
  padding: 20px;
  margin-bottom: 30px;
}

table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

th,
td {
  border: 1px solid #f0f0f0;
  padding: 12px 15px;
  text-align: center;
}

th {
  background-color: #f5f5f5;
  font-weight: 600;
  color: #333;
}

.empty {
  margin-top: 20px;
  text-align: center;
  color: #777;
  font-size: 16px;
}
</style>
