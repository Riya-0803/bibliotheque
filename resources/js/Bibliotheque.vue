<template>
  <div class="layout">
    <aside class="sidebar">
      <div class="logo">📚 Biblio<span>Gest</span></div>
      <nav>
        <button :class="{ actif: page === 'accueil' }" @click="page = 'accueil'">Tableau de bord</button>
        <button :class="{ actif: page === 'livres' }" @click="page = 'livres'">Livres</button>
        <button :class="{ actif: page === 'adherents' }" @click="page = 'adherents'">Adhérents</button>
        <button :class="{ actif: page === 'emprunts' }" @click="page = 'emprunts'">Emprunts</button>
      </nav>
      <button class="deconnexion" @click="deconnecter">Se déconnecter</button>
    </aside>

    <main class="contenu">
      <div v-if="erreur" class="alerte">{{ erreur }}</div>

      <!-- TABLEAU DE BORD -->
      <section v-if="page === 'accueil'">
        <h1>Tableau de bord</h1>
        <div class="stats">
          <div class="stat">
            <p>Livres</p>
            <strong>{{ livres.length }}</strong>
          </div>
          <div class="stat">
            <p>Adhérents</p>
            <strong>{{ adherents.length }}</strong>
          </div>
          <div class="stat">
            <p>Emprunts en cours</p>
            <strong>{{ empruntsEnCours }}</strong>
          </div>
        </div>

        <div class="carte">
          <h2>Derniers emprunts</h2>
          <table>
            <thead>
              <tr><th>Livre</th><th>Adhérent</th><th>Retour prévu</th><th>Statut</th></tr>
            </thead>
            <tbody>
              <tr v-for="emprunt in derniersEmprunts" :key="emprunt.id">
                <td>{{ emprunt.livre.titre }}</td>
                <td>{{ emprunt.adherent.nom }} {{ emprunt.adherent.prenom }}</td>
                <td>{{ emprunt.date_retour_prevue }}</td>
                <td>
                  <span v-if="emprunt.retour" class="badge vert">Retourné</span>
                  <span v-else class="badge orange">En cours</span>
                </td>
              </tr>
              <tr v-if="emprunts.length === 0">
                <td colspan="4" class="vide">Aucun emprunt pour le moment.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- LIVRES -->
      <section v-if="page === 'livres'">
        <h1>Livres</h1>
        <div class="carte">
          <h2>{{ livreEnModification ? 'Modifier le livre' : 'Ajouter un livre' }}</h2>
          <div class="formulaire">
            <input v-model="titre" placeholder="Titre" />
            <input v-model="auteur" placeholder="Auteur" />
            <input v-model="quantite" type="number" min="0" placeholder="Quantité" />
            <button class="bouton" @click="enregistrerLivre">
              {{ livreEnModification ? 'Enregistrer' : 'Ajouter' }}
            </button>
            <button v-if="livreEnModification" class="bouton gris" @click="annulerLivre">Annuler</button>
          </div>
        </div>
        <div class="carte">
          <h2>Liste des livres</h2>
          <input v-model="recherche" class="recherche" placeholder="🔍 Rechercher un livre ou un auteur..." />
          <table>
            <thead>
              <tr><th>Titre</th><th>Auteur</th><th>Disponibles</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr v-for="livre in livresFiltres" :key="livre.id">
                <td>{{ livre.titre }}</td>
                <td>{{ livre.auteur }}</td>
                <td>
                  <span :class="livre.quantite > 0 ? 'badge vert' : 'badge rouge'">
                    {{ livre.quantite }}
                  </span>
                </td>
                <td>
                  <div class="actions">
                    <button class="bouton petit" @click="modifierLivre(livre)">Modifier</button>
                    <button class="bouton petit rouge" @click="supprimerLivre(livre.id)">Supprimer</button>
                  </div>
                </td>
              </tr>
              <tr v-if="livresFiltres.length === 0">
                <td colspan="4" class="vide">Aucun livre trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- ADHERENTS -->
      <section v-if="page === 'adherents'">
        <h1>Adhérents</h1>
        <div class="carte">
          <h2>{{ adherentEnModification ? 'Modifier l\'adhérent' : 'Ajouter un adhérent' }}</h2>
          <div class="formulaire">
            <input v-model="nom" placeholder="Nom" />
            <input v-model="prenom" placeholder="Prénom" />
            <input v-model="telephone" placeholder="Téléphone" />
            <button class="bouton" @click="enregistrerAdherent">
              {{ adherentEnModification ? 'Enregistrer' : 'Ajouter' }}
            </button>
            <button v-if="adherentEnModification" class="bouton gris" @click="annulerAdherent">Annuler</button>
          </div>
        </div>
        <div class="carte">
          <h2>Liste des adhérents</h2>
          <input v-model="recherche" class="recherche" placeholder="🔍 Rechercher un nom, un prénom ou un téléphone..." />
          <table>
            <thead>
              <tr><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr v-for="adherent in adherentsFiltres" :key="adherent.id">
                <td>{{ adherent.nom }}</td>
                <td>{{ adherent.prenom }}</td>
                <td>{{ adherent.telephone }}</td>
                <td>
                  <div class="actions">
                    <button class="bouton petit" @click="modifierAdherent(adherent)">Modifier</button>
                    <button class="bouton petit rouge" @click="supprimerAdherent(adherent.id)">Supprimer</button>
                  </div>
                </td>
              </tr>
              <tr v-if="adherentsFiltres.length === 0">
                <td colspan="4" class="vide">Aucun adhérent trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- EMPRUNTS -->
      <section v-if="page === 'emprunts'">
        <h1>Emprunts et retours</h1>
        <div class="carte">
          <h2>Enregistrer un emprunt</h2>
          <div class="formulaire">
            <select v-model="livreId">
              <option value="">Choisir un livre</option>
              <option v-for="livre in livres" :key="livre.id" :value="livre.id">
                {{ livre.titre }}
              </option>
            </select>
            <select v-model="adherentId">
              <option value="">Choisir un adhérent</option>
              <option v-for="adherent in adherents" :key="adherent.id" :value="adherent.id">
                {{ adherent.nom }} {{ adherent.prenom }}
              </option>
            </select>
            <label>Date d'emprunt <input v-model="dateEmprunt" type="date" /></label>
            <label>Retour prévu <input v-model="dateRetourPrevue" type="date" /></label>
            <button class="bouton" @click="ajouterEmprunt">Emprunter</button>
          </div>
        </div>
        <div class="carte">
          <h2>Liste des emprunts</h2>
          <input v-model="recherche" class="recherche" placeholder="🔍 Rechercher un livre ou un adhérent..." />
          <table>
            <thead>
              <tr>
                <th>Livre</th><th>Adhérent</th><th>Emprunté le</th>
                <th>Retour prévu</th><th>Statut</th><th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="emprunt in empruntsFiltres" :key="emprunt.id">
                <td>{{ emprunt.livre.titre }}</td>
                <td>{{ emprunt.adherent.nom }} {{ emprunt.adherent.prenom }}</td>
                <td>{{ emprunt.date_emprunt }}</td>
                <td>{{ emprunt.date_retour_prevue }}</td>
                <td>
                  <span v-if="emprunt.retour" class="badge vert">
                    Retourné le {{ emprunt.retour.date_retour }}
                  </span>
                  <span v-else class="badge orange">En cours</span>
                </td>
                <td>
                  <button v-if="!emprunt.retour" class="bouton petit" @click="retourner(emprunt.id)">
                    Retourner
                  </button>
                </td>
              </tr>
              <tr v-if="empruntsFiltres.length === 0">
                <td colspan="6" class="vide">Aucun emprunt trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import axios from 'axios';

const emit = defineEmits(['deconnexion']);

const page = ref('accueil');
const erreur = ref('');

// ----- Déconnexion -----
async function deconnecter() {
  await axios.post('/api/deconnexion');
  emit('deconnexion');
}

// ----- Livres -----
const livres = ref([]);
const titre = ref('');
const auteur = ref('');
const quantite = ref(1);
const livreEnModification = ref(null);

// ----- Adhérents -----
const adherents = ref([]);
const nom = ref('');
const prenom = ref('');
const telephone = ref('');
const adherentEnModification = ref(null);

// ----- Emprunts -----
const aujourdhui = new Date().toISOString().slice(0, 10);
const emprunts = ref([]);
const livreId = ref('');
const adherentId = ref('');
const dateEmprunt = ref(aujourdhui);
const dateRetourPrevue = ref('');

const empruntsEnCours = computed(() => emprunts.value.filter((e) => !e.retour).length);
const derniersEmprunts = computed(() => emprunts.value.slice(-5).reverse());

// ----- Recherche -----
const recherche = ref('');
watch(page, () => {
  recherche.value = '';
  erreur.value = '';
});

function contient(texte) {
  return String(texte).toLowerCase().includes(recherche.value.toLowerCase());
}

const livresFiltres = computed(() =>
  livres.value.filter((l) => contient(l.titre) || contient(l.auteur))
);

const adherentsFiltres = computed(() =>
  adherents.value.filter(
    (a) => contient(a.nom) || contient(a.prenom) || contient(a.telephone)
  )
);

const empruntsFiltres = computed(() =>
  emprunts.value.filter(
    (e) =>
      contient(e.livre.titre) ||
      contient(e.adherent.nom) ||
      contient(e.adherent.prenom)
  )
);

// ----- Fonctions livres -----
async function chargerLivres() {
  const reponse = await axios.get('/api/livres');
  livres.value = reponse.data;
}

function viderFormulaireLivre() {
  titre.value = '';
  auteur.value = '';
  quantite.value = 1;
  livreEnModification.value = null;
}

async function enregistrerLivre() {
  erreur.value = '';
  const donnees = {
    titre: titre.value,
    auteur: auteur.value,
    quantite: quantite.value,
  };
  try {
    if (livreEnModification.value) {
      await axios.put('/api/livres/' + livreEnModification.value, donnees);
    } else {
      await axios.post('/api/livres', donnees);
    }
    viderFormulaireLivre();
    chargerLivres();
  } catch (e) {
    erreur.value = 'Veuillez remplir correctement tous les champs du livre.';
  }
}

function modifierLivre(livre) {
  livreEnModification.value = livre.id;
  titre.value = livre.titre;
  auteur.value = livre.auteur;
  quantite.value = livre.quantite;
  window.scrollTo(0, 0);
}

function annulerLivre() {
  viderFormulaireLivre();
}

async function supprimerLivre(id) {
  erreur.value = '';
  if (!confirm('Voulez-vous vraiment supprimer ce livre ?')) {
    return;
  }
  try {
    await axios.delete('/api/livres/' + id);
    chargerLivres();
  } catch (e) {
    erreur.value = e.response?.data?.message || 'Erreur lors de la suppression.';
  }
}

// ----- Fonctions adhérents -----
async function chargerAdherents() {
  const reponse = await axios.get('/api/adherents');
  adherents.value = reponse.data;
}

function viderFormulaireAdherent() {
  nom.value = '';
  prenom.value = '';
  telephone.value = '';
  adherentEnModification.value = null;
}

async function enregistrerAdherent() {
  erreur.value = '';
  const donnees = {
    nom: nom.value,
    prenom: prenom.value,
    telephone: telephone.value,
  };
  try {
    if (adherentEnModification.value) {
      await axios.put('/api/adherents/' + adherentEnModification.value, donnees);
    } else {
      await axios.post('/api/adherents', donnees);
    }
    viderFormulaireAdherent();
    chargerAdherents();
  } catch (e) {
    erreur.value = 'Veuillez remplir correctement tous les champs de l\'adhérent.';
  }
}

function modifierAdherent(adherent) {
  adherentEnModification.value = adherent.id;
  nom.value = adherent.nom;
  prenom.value = adherent.prenom;
  telephone.value = adherent.telephone;
  window.scrollTo(0, 0);
}

function annulerAdherent() {
  viderFormulaireAdherent();
}

async function supprimerAdherent(id) {
  erreur.value = '';
  if (!confirm('Voulez-vous vraiment supprimer cet adhérent ?')) {
    return;
  }
  try {
    await axios.delete('/api/adherents/' + id);
    chargerAdherents();
  } catch (e) {
    erreur.value = e.response?.data?.message || 'Erreur lors de la suppression.';
  }
}

// ----- Fonctions emprunts -----
async function chargerEmprunts() {
  const reponse = await axios.get('/api/emprunts');
  emprunts.value = reponse.data;
}

async function ajouterEmprunt() {
  erreur.value = '';
  try {
    await axios.post('/api/emprunts', {
      livre_id: livreId.value,
      adherent_id: adherentId.value,
      date_emprunt: dateEmprunt.value,
      date_retour_prevue: dateRetourPrevue.value,
    });
    livreId.value = '';
    adherentId.value = '';
    dateEmprunt.value = aujourdhui;
    dateRetourPrevue.value = '';
    chargerEmprunts();
    chargerLivres();
  } catch (e) {
    erreur.value = e.response?.data?.message || 'Veuillez remplir correctement tous les champs de l\'emprunt.';
  }
}

async function retourner(empruntId) {
  erreur.value = '';
  try {
    await axios.post('/api/retours', { emprunt_id: empruntId });
    chargerEmprunts();
    chargerLivres();
  } catch (e) {
    erreur.value = e.response?.data?.message || 'Erreur lors du retour.';
  }
}

onMounted(() => {
  chargerLivres();
  chargerAdherents();
  chargerEmprunts();
});
</script>

<style>
body {
  margin: 0;
  background: #f1f5f9;
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #1e293b;
}

.layout {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 230px;
  background: #0f172a;
  color: white;
  padding: 24px 16px;
  flex-shrink: 0;
}

.logo {
  font-size: 22px;
  font-weight: 700;
  margin-bottom: 32px;
  padding: 0 8px;
}

.logo span {
  color: #38bdf8;
}

.sidebar nav {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.sidebar nav button {
  background: transparent;
  border: none;
  color: #cbd5e1;
  text-align: left;
  padding: 12px 14px;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
}

.sidebar nav button:hover {
  background: #1e293b;
}

.sidebar nav button.actif {
  background: #2563eb;
  color: white;
}

.deconnexion {
  margin-top: 30px;
  width: 100%;
  background: #1e293b;
  color: #fca5a5;
  border: none;
  padding: 12px 14px;
  border-radius: 8px;
  font-size: 15px;
  text-align: left;
  cursor: pointer;
}

.deconnexion:hover {
  background: #334155;
}

.contenu {
  flex: 1;
  padding: 32px 40px;
  max-width: 1100px;
}

h1 {
  font-size: 28px;
  margin: 0 0 24px;
}

h2 {
  font-size: 18px;
  margin: 0 0 16px;
}

.carte {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 24px;
}

.stat {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  border-left: 5px solid #2563eb;
}

.stat p {
  margin: 0 0 8px;
  color: #64748b;
  font-size: 14px;
}

.stat strong {
  font-size: 34px;
}

.formulaire {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  align-items: center;
}

.formulaire label {
  display: flex;
  flex-direction: column;
  font-size: 13px;
  color: #64748b;
  gap: 4px;
}

input,
select {
  padding: 10px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 14px;
  background: white;
  min-width: 160px;
}

input:focus,
select:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.recherche {
  width: 100%;
  box-sizing: border-box;
  margin-bottom: 16px;
}

.bouton {
  background: #2563eb;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.bouton:hover {
  background: #1d4ed8;
}

.bouton.petit {
  padding: 6px 12px;
  font-size: 13px;
}

.bouton.gris {
  background: #e2e8f0;
  color: #334155;
}

.bouton.gris:hover {
  background: #cbd5e1;
}

.bouton.rouge {
  background: #dc2626;
}

.bouton.rouge:hover {
  background: #b91c1c;
}

.actions {
  display: flex;
  gap: 8px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  text-align: left;
  font-size: 13px;
  color: #64748b;
  text-transform: uppercase;
  padding: 10px 12px;
  border-bottom: 2px solid #e2e8f0;
}

td {
  padding: 12px;
  border-bottom: 1px solid #e2e8f0;
  font-size: 15px;
}

tbody tr:hover {
  background: #f8fafc;
}

.vide {
  text-align: center;
  color: #94a3b8;
  padding: 24px;
}

.badge {
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 600;
}

.badge.vert {
  background: #dcfce7;
  color: #166534;
}

.badge.orange {
  background: #ffedd5;
  color: #9a3412;
}

.badge.rouge {
  background: #fee2e2;
  color: #991b1b;
}

.alerte {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 20px;
}
</style>