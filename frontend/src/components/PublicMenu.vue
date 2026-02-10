<template>
  <nav class="menu">
    <div class="menu-header">
      <h2>Autocraft</h2>
    </div>

    <ul class="menu-list">
      <li>
        <a
          href="#"
          @click.prevent="$emit('change-view', 'clients')"
          :class="{ active: view === 'clients' }"
        >
          <i class="fas fa-users"></i> Liste des Clients
        </a>
      </li>

      <li>
        <a href="#" @click.prevent="goToAdmin">
          <i class="fas fa-user-shield"></i> Administration
        </a>
      </li>
    </ul>
  </nav>
</template>

<script setup>
const emit = defineEmits(["change-view", "go-to-admin"]);

defineProps({
  view: {
    type: String,
    default: "clients",
  },
});

const goToAdmin = () => {
  emit("go-to-admin");
};
</script>

<style scoped>
.menu {
  background: white;
  color: #0f3884;
  padding: 1rem;
  min-height: 100vh;
  width: 250px;
  display: flex;
  flex-direction: column;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.menu-header {
  padding: 1rem;
  text-align: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  margin-bottom: 1rem;
}

.menu-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #0f3884;
}

.menu-list {
  list-style: none;
  padding: 0;
  margin: 0;
  flex: 1;
}

.menu-list li {
  margin: 0.5rem 0;
}

.menu-list a {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  color: #0f3884;
  text-decoration: none;
  border-radius: 5px;
  transition: all 0.3s ease;
  font-size: 0.95rem;
}

.menu-list a:hover {
  background-color: rgba(99, 179, 237, 0.1);
  transform: translateX(5px);
}

.menu-list a.active {
  background-color: rgba(99, 179, 237, 0.2);
  border-left: 3px solid #63b3ed;
  font-weight: 600;
}

.menu-list a i {
  width: 20px;
  text-align: center;
}
</style>
