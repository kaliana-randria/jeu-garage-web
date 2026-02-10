<template>
  <div class="container">
    <div class="header">
      <h2>Gestion des Interventions</h2>
      <button class="add" @click="openModal()">Ajouter intervention</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>Véhicule</th>
          <th>Intervention</th>
          <th>Durée</th>
          <th>Prix Ar</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in tarifs" :key="item.id">
          <td>{{ item.marque }} {{ item.modele }}</td>
          <td>{{ item.intervention }}</td>
          <td>{{ item.duree }}</td>
          <td>{{ item.prix }}</td>
          <td class="actions">
            <button class="edit" @click="openModal(item)">
              <i class="fas fa-edit"></i>
            </button>
            <button class="delete" @click="supprimerIntervention(item)">
              <i class="fas fa-trash-alt"></i>
            </button>
          </td>
        </tr>
      </tbody>
    </table>

   
    <div v-if="modalVisible" class="modal-overlay">
      <div class="modal">
        <h3>{{ editingItem ? 'Modifier intervention' : 'Ajouter intervention' }}</h3>

        <label>Véhicule :</label>
        <select v-model="form.id_type_vehicule">
          <option value="" disabled>-- Sélectionner un véhicule --</option>
          <option v-for="veh in vehicules" :key="veh.id" :value="veh.id">
            {{ veh.marque }} {{ veh.modele }}
          </option>
        </select>

        <label>Intervention :</label>
        <select v-model="form.id_type_intervention">
          <option value="" disabled>-- Sélectionner une intervention --</option>
          <option v-for="ti in typeInterventions" :key="ti.id" :value="ti.id">
            {{ ti.nom }}
          </option>
        </select>

        <label>Prix Ar:</label>
        <input type="number" v-model.number="form.prix" min="0" step="0.01" />

        <div class="modal-actions">
          <button class="save" @click="enregistrerIntervention">Enregistrer</button>
          <button class="cancel" @click="closeModal">Annuler</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { db } from "@/firebase";
import { doc, deleteDoc, setDoc } from "firebase/firestore";

const tarifs = ref([]);
const vehicules = ref([]);
const typeInterventions = ref([]);

const modalVisible = ref(false);
const editingItem = ref(null);

const form = ref({
  id_type_vehicule: "",
  id_type_intervention: "",
  prix: null,
});

const token = localStorage.getItem("token");


const fetchTarifs = async () => {
  try {
    const res = await axios.get("http://localhost:8001/api/tarifs", {
      headers: { Authorization: `Bearer ${token}` },
    });
    tarifs.value = res.data;
  } catch (err) {
    console.error("Erreur fetchTarifs:", err);
  }
};

const fetchVehicules = async () => {
  try {
    const res = await axios.get("http://localhost:8001/api/type-vehicules", {
      headers: { Authorization: `Bearer ${token}` },
    });
    vehicules.value = res.data;
  } catch (err) {
    console.error("Erreur fetchVehicules:", err);
  }
};

const fetchTypeInterventions = async () => {
  try {
    const res = await axios.get("http://localhost:8001/api/type-interventions", {
      headers: { Authorization: `Bearer ${token}` },
    });
    typeInterventions.value = res.data;
  } catch (err) {
    console.error("Erreur fetchTypeInterventions:", err);
  }
};

onMounted(async () => {
  await fetchTarifs();
  await fetchVehicules();
  await fetchTypeInterventions();
});


const openModal = (item = null) => {
  editingItem.value = item;
  if (item) {
    form.value = {
      id_type_vehicule: String(item.id_type_vehicule),
      id_type_intervention: String(item.id_type_intervention),
      prix: item.prix,
    };
  } else {
    form.value = { id_type_vehicule: "", id_type_intervention: "", prix: null };
  }
  modalVisible.value = true;
};

const closeModal = () => {
  modalVisible.value = false;
  editingItem.value = null;
  form.value = { id_type_vehicule: "", id_type_intervention: "", prix: null };
};

const enregistrerIntervention = async () => {
  if (!form.value.id_type_vehicule || !form.value.id_type_intervention || form.value.prix === null) {
    alert("Veuillez remplir tous les champs !");
    return;
  }

  const payload = {
    ...form.value,
    id: editingItem.value?.id || Date.now().toString(),
    prix: Number(form.value.prix),
  };

  try {
    await setDoc(doc(db, "tarif_intervention", payload.id), payload);

    if (editingItem.value) {
      const index = tarifs.value.findIndex((t) => t.id === editingItem.value.id);
      if (index !== -1) {
        tarifs.value[index] = { ...tarifs.value[index], ...form.value };
      }
    } else {
      tarifs.value.push(payload);
    }

    closeModal();
  } catch (err) {
    console.error("Erreur enregistrerIntervention:", err);
    alert("Impossible de sauvegarder l'intervention !");
  }
};


const supprimerIntervention = async (item) => {
  if (!confirm("Supprimer ?")) return;

  try {
    await deleteDoc(doc(db, "tarif_intervention", item.id));
    tarifs.value = tarifs.value.filter((t) => t.id !== item.id);
  } catch (err) {
    console.error("Erreur supprimerIntervention:", err);
    alert("Impossible de supprimer !");
  }
};

</script>
