import express from "express";
import { firestore } from "../firebase.js";

const router = express.Router();


router.post("/", async (req, res) => {
  const { action, data } = req.body;

  if (!action || !data || !data.id) {
    return res.status(400).json({ error: "Payload invalide" });
  }

  const ref = firestore
    .collection("tarif_intervention")
    .doc(data.id.toString());

  try {
    if (action === "create") {
      await ref.set({
        ...data,
        created_at: new Date().toISOString(),
      });
    }

    if (action === "update") {
      await ref.update({
        ...data,
        updated_at: new Date().toISOString(),
      });
    }

    if (action === "delete") {
      await ref.delete();
    }

    return res.json({ status: "ok" });

  } catch (e) {
    console.error("Firestore error:", e);
    return res.status(500).json({ error: e.message });
  }
});

export default router;
