<template>
  <div class="dashboard-page">
    <div class="dashboard-wrapper">

 
      <div class="dashboard-left">
        <h2 class="dashboard-title">Statistiques interventions</h2>

        <div class="kpi-container-box">

          <div class="kpi-card">
            <div class="kpi-visual total-revenue">
              <i class="fas fa-euro-sign"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Montant Total</div>
              <div class="kpi-value">{{ totalMontant.toLocaleString() }} €</div>
              <div class="kpi-footer">
                <span class="kpi-subtext">Interventions</span>

              </div>
            </div>
          </div>

          <div class="kpi-card">
            <div class="kpi-visual total-count">
              <i class="fas fa-list"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Nombres total d'Interventions</div>
              <div class="kpi-value">{{ totalInterventions.toLocaleString() }}</div>
              <div class="kpi-footer">
                <span class="kpi-subtext">Total</span>

              </div>
            </div>
          </div>
        </div>

    
        <div class="calendar-right">
          <div class="filter">
            <label>Filtrer par mois :</label>
            <input type="month" v-model="mois" @change="loadStats" />
          </div>
          <div class="filter">
            <label>Filtrer par jour :</label>
            <input type="date" v-model="jour" @change="loadStats" />
          </div>
        </div>
      </div>

  
      <div class="graph-section">
        <div class="chart-container">
          <canvas ref="chart"></canvas>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick } from "vue";
import axios from "axios";
import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

const chart = ref(null);
let chartInstance = null;

const totalMontant = ref(0);
const totalInterventions = ref(0);
const mois = ref("");
const jour = ref("");

const chartData = ref([]);

const loadStats = async () => {
  try {
    const token = localStorage.getItem("token");

    const { data } = await axios.get(
      "http://localhost:8001/api/stats/interventions",
      {
        params: { mois: mois.value || null, jour: jour.value || null },
        headers: { Authorization: `Bearer ${token}` }
      }
    );

   
    totalMontant.value = data.total_montant;
    totalInterventions.value = data.total_interventions;


    const labels = data.par_type.map(i => i.intervention);
    const barValues = data.par_type.map(i => i.total);

    chartData.value = data.par_type.map(i => ({
      label: i.intervention,
      value: i.total
    }));

    await nextTick();
    if (chartInstance) chartInstance.destroy();

    chartInstance = new Chart(chart.value, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          {
            label: 'Montant (€)',
            data: barValues,
            backgroundColor: '#0f3884',
            borderRadius: 20,
            borderSkipped: false,
            barThickness: 'flex',
            hoverBackgroundColor: '#5a6fc0'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true }
        },
        scales: {
          x: {
            grid: { display: false },
            border: { display: false },
            ticks: {
              color: '#999',
              font: { family: 'sans-serif', size: 13 },
              maxRotation: 0,
              minRotation: 0
            }
          },
          y: {
            grid: { display: false },
            border: { display: false },
            ticks: {
              color: '#999',
              callback: value => value >= 1000 ? value / 1000 + 'K' : value
            },
            beginAtZero: true
          }
        }
      }
    });

  } catch (err) {
    console.error("Erreur lors du chargement des stats :", err);
  }
};

onMounted(loadStats);
watch([mois, jour], loadStats);
</script>
