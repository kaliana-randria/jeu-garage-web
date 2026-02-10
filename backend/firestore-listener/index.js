const admin = require("firebase-admin");
const axios = require("axios");
const serviceAccount = require("./serviceAccountKey.json");

admin.initializeApp({
  credential: admin.credential.cert(serviceAccount),
});

const db = admin.firestore();
const LARAVEL_API_URL = "http://laravel_app:8001/api/firestore-sync";

//Ordre critique pour respecter les FK
const collections = [
  "client",               // FK parent de vehicule
  "type_vehicule",        // FK parent de vehicule
  "couleur",              // FK parent de vehicule
  "type_intervention",    // FK parent de tarif_intervention & intervention_reparation
  "slot_garage",          // FK parent de reparation
  "vehicule",             // FK parent de reparation
  "reparation",           // FK parent de intervention_reparation
  "intervention_reparation",
  "tarif_intervention",
  "facture"
];


function mapKeysToSQL(collection, data) {
  const mapped = { ...data };

  if (collection === "vehicule") {
    if (mapped.typeVehicule) { mapped.id_type_vehicule = mapped.typeVehicule; delete mapped.typeVehicule; }
    if (mapped.couleur) { mapped.id_couleur = mapped.couleur; delete mapped.couleur; }
    if (mapped.id_client) { mapped.id_client = mapped.id_client; } // FK varchar, garder
  }

  if (collection === "intervention_reparation") {
    if (mapped.typeIntervention) { mapped.id_type_intervention = mapped.typeIntervention; delete mapped.typeIntervention; }
    if (mapped.reparation) { mapped.id_reparation = mapped.reparation; delete mapped.reparation; }
  }

  if (collection === "tarif_intervention") {
    if (mapped.typeVehicule) { mapped.id_type_vehicule = mapped.typeVehicule; delete mapped.typeVehicule; }
    if (mapped.typeIntervention) { mapped.id_type_intervention = mapped.typeIntervention; delete mapped.typeIntervention; }
  }
  if (collection === "facture") {
    if (mapped.reparation) { mapped.id_reparation = mapped.reparation; delete mapped.reparation; }
    if (mapped.datePaiement) { mapped.date_paiement = mapped.datePaiement; delete mapped.datePaiement; }
  }

  return mapped;
}


async function syncCollectionSequential(collection) {
  console.log(`Initial sync ${collection}`);

  const snapshot = await db.collection(collection).get();

  for (const doc of snapshot.docs) {
    const id = doc.id; // string, pas Number()
    if (id.startsWith("_")) continue;

    let data = doc.data();

    // Conversion Firestore Timestamp → ISO string
    Object.keys(data).forEach((key) => {
      if (data[key]?.toDate) data[key] = data[key].toDate().toISOString();
    });

    // Champs obligatoires pour client
    if (collection === "client") {
      if (!data.mot_de_passe) data.mot_de_passe = "defaultpassword";
      if (!data.firebase_uid) data.firebase_uid = id;
    }

    // Mapping camelCase → snake_case
    data = mapKeysToSQL(collection, data);

    try {
      await axios.post(LARAVEL_API_URL, {
        table: collection,
        action: "create",
        data: { ...data, id },
      });
      console.log(`${collection} ${id} created`);
    } catch (err) {
      console.error(`${collection} ${id}`, err.response?.data || err.message);
    }
  }
}


async function syncCollectionRealtime(collection) {
  console.log(`Listening to ${collection}`);

  db.collection(collection).onSnapshot(async (snapshot) => {
    for (const change of snapshot.docChanges()) {
      const id = change.doc.id;
      if (id.startsWith("_")) continue;

      let data = change.doc.data();

      Object.keys(data).forEach((key) => {
        if (data[key]?.toDate) data[key] = data[key].toDate().toISOString();
      });

      if (collection === "client") {
        if (!data.mot_de_passe) data.mot_de_passe = "defaultpassword";
        if (!data.firebase_uid) data.firebase_uid = id;
      }

    
      data = mapKeysToSQL(collection, data);

      let action = null;
      if (change.type === "added") action = "create";
      if (change.type === "modified") action = "update";
      if (change.type === "removed") action = "delete";

      try {
        await axios.post(LARAVEL_API_URL, {
          table: collection,
          action,
          data: { ...data, id },
        });
        console.log(`✅ ${collection} ${id} ${action}`);
      } catch (err) {
        console.error(`❌ ${collection} ${id}`, err.response?.data || err.message);
      }
    }
  });
}


(async () => {
 
  for (const collection of collections) {
    await syncCollectionSequential(collection);
  }


  for (const collection of collections) {
    await syncCollectionRealtime(collection);
  }
})();
