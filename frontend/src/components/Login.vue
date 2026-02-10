<template>
  <div class="login-page">
    <div class="login-container">
      <div class="login-header">
        <h1><i class="fas fa-lock"></i> Espace Administrateur</h1>
        <p>Veuillez vous connecter pour accéder au panel d'administration</p>
      </div>

      <form @submit.prevent="handleLogin" class="login-form">
        <div class="form-group">
          <label for="email">
            <i class="fas fa-envelope"></i> Email
          </label>
          <input v-model="email" type="email" id="email" required placeholder="admin@example.com" />
        </div>

        <div class="form-group">
          <label for="password">
            <i class="fas fa-key"></i> Mot de passe
          </label>
          <input v-model="password" type="password" id="password" required placeholder="••••••••" />
        </div>

        <button type="submit" class="login-btn" :disabled="loading">
          <i class="fas fa-sign-in-alt"></i>
          <span v-if="loading">Connexion...</span>
          <span v-else>Se connecter</span>
        </button>
      </form>

      <div v-if="error" class="error-message">
        <i class="fas fa-exclamation-circle"></i> {{ error }}
      </div>

      <div class="login-footer">
        <a href="#" @click.prevent="$emit('go-back')" class="back-link">
          <i class="fas fa-arrow-left"></i> Retour à l'accueil
        </a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

const emit = defineEmits(["login-success", "go-back"]);

const email = ref("");
const password = ref("");
const error = ref("");
const loading = ref(false);

const handleLogin = async () => {
  error.value = "";
  loading.value = true;

  try {
    const response = await axios.post("http://localhost:8001/api/login", {
      email: email.value,
      password: password.value,
    });

    localStorage.setItem("token", response.data.token);
    emit("login-success");
  } catch (err) {
    error.value = err.response?.data?.message || "Email ou mot de passe incorrect";
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
/* Animation générale */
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

.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  animation: slideUpFade 0.8s ease forwards;
}

.login-container {
  background: white;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  width: 100%;
  max-width: 400px;
  animation: slideUpFade 1s ease forwards;
}

/* Header animation */
.login-header {
  text-align: center;
  margin-bottom: 30px;
  animation: slideUpFade 1.2s ease forwards;
}

.login-header h1 {
  color: #0f3884;
  margin-bottom: 10px;
  font-size: 1.8rem;
}

.login-header p {
  color: #22365a;
  font-size: 0.95rem;
}

/* Form animation */
.login-form {
  margin-bottom: 20px;
  animation: slideUpFade 1.4s ease forwards;
}

.form-group {
  margin-bottom: 20px;
}

.form-group input {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.3s ease, transform 0.3s ease;
}

.form-group input:focus {
  outline: none;
  border-color: #0f3884;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  transform: translateY(-2px);
}

/* Bouton login */
.login-btn {
  width: 100%;
  padding: 14px;
  background: #0f3884;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  animation: slideUpFade 1.6s ease forwards;
}

.login-btn:hover:not(:disabled) {
  transform: translateY(-3px);
  box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
}

.login-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Message d'erreur */
.error-message {
  background: #fed7d7;
  color: #c53030;
  padding: 12px;
  border-radius: 8px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.9rem;
  animation: slideUpFade 1.8s ease forwards;
}

/* Footer / retour */
.login-footer {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid #e2e8f0;
  animation: slideUpFade 2s ease forwards;
}

.back-link {
  color:  #0f3884;
  text-decoration: none;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: color 0.3s, transform 0.3s ease;
}

.back-link:hover {
  color:  #0f3884;
  transform: translateY(-2px);
}
</style>