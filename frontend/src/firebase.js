import { initializeApp } from "firebase/app";
import { getFirestore } from "firebase/firestore";

const firebaseConfig = {
  apiKey: "AIzaSyDJFv_DjSCJ1xRwbPWSLvRILXg4DG-GDxo",
  authDomain: "jeu-garage.firebaseapp.com",
  projectId: "jeu-garage",
  storageBucket: "jeu-garage.firebasestorage.app",
  messagingSenderId: "525295725796",
  appId: "1:525295725796:web:38c8ac5a0f2509ff1e50f1",
  measurementId: "G-E3H0KDL4F4"
};

const app = initializeApp(firebaseConfig);
export const db = getFirestore(app);



