<template>
  <p v-if="chargement" style="padding: 20px;">Chargement...</p>
  <Connexion v-else-if="!utilisateur" @connecte="utilisateur = $event" />
  <Bibliotheque v-else @deconnexion="utilisateur = null" />
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Connexion from './Connexion.vue';
import Bibliotheque from './Bibliotheque.vue';

const utilisateur = ref(null);
const chargement = ref(true);

onMounted(async () => {
  try {
    const reponse = await axios.get('/api/utilisateur');
    utilisateur.value = reponse.data || null;
  } catch (e) {
    utilisateur.value = null;
  }
  chargement.value = false;
});
</script>