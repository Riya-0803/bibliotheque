<template>
  <div class="page-connexion">
    <div class="boite">
      <div class="titre">📚 Biblio<span>Gest</span></div>
      <p>Connectez-vous pour gérer la bibliothèque</p>

      <div v-if="erreur" class="alerte">{{ erreur }}</div>

      <input v-model="email" type="email" placeholder="Email" @keyup.enter="seConnecter" />
      <input v-model="motDePasse" type="password" placeholder="Mot de passe" @keyup.enter="seConnecter" />
      <button @click="seConnecter">Se connecter</button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const emit = defineEmits(['connecte']);

const email = ref('');
const motDePasse = ref('');
const erreur = ref('');

async function seConnecter() {
  erreur.value = '';
  try {
    const reponse = await axios.post('/api/connexion', {
      email: email.value,
      password: motDePasse.value,
    });
    emit('connecte', reponse.data);
  } catch (e) {
    erreur.value = e.response?.data?.message || 'Connexion impossible.';
  }
}
</script>

<style>
.page-connexion {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #0f172a;
  font-family: 'Segoe UI', Arial, sans-serif;
}

.boite {
  background: white;
  padding: 40px;
  border-radius: 14px;
  width: 340px;
  display: flex;
  flex-direction: column;
  gap: 14px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.boite .titre {
  font-size: 26px;
  font-weight: 700;
  text-align: center;
  color: #0f172a;
}

.boite .titre span {
  color: #2563eb;
}

.boite p {
  margin: 0 0 8px;
  text-align: center;
  color: #64748b;
  font-size: 14px;
}

.boite input {
  min-width: 0;
}

.boite button {
  background: #2563eb;
  color: white;
  border: none;
  padding: 12px;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
}

.boite button:hover {
  background: #1d4ed8;
}
</style>