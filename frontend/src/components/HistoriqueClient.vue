<script setup>
import { ref, watch } from "vue";
import axios from "axios";

const props = defineProps({
  client: { type: Object, required: true }
});

const reparations = ref([]);
const loading = ref(true);
const error = ref(null);

const formatDate = (d) =>
  d ? new Date(d).toLocaleDateString("fr-FR") : "—";

const loadHistorique = async () => {
  try {
    loading.value = true;
    const response = await axios.get(
      `http://localhost:8001/api/public/clients/${props.client.client_id}/reparations`
    );
    reparations.value = response.data.reparations;
  } catch {
    error.value = "Impossible de charger l'historique";
  } finally {
    loading.value = false;
  }
};

watch(() => props.client, loadHistorique, { immediate: true });
</script>

<template>
  <div class="historique-page">
    <button @click="$emit('back')">← Retour</button>

    <h2>Historique – {{ client.login }}</h2>

    <div v-if="loading">Chargement...</div>
    <div v-else-if="error">{{ error }}</div>

    <table v-else>
      <thead>
        <tr>
          <th>Véhicule</th>
          <th>Début</th>
          <th>Fin</th>
          <th>Montant</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="r in reparations" :key="r.id">
          <td>{{ r.immatriculation }}</td>
          <td>{{ formatDate(r.date_debut) }}</td>
          <td>{{ formatDate(r.date_fin) }}</td>
          <td>{{ r.montant ? r.montant + ' Ar' : '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
