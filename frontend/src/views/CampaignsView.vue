<script setup>
import { ref, onMounted } from "vue";
import { apiGet, apiPost, apiUrl } from "../api";
import { formatDate } from "../format";

const fields = [
	{ key: "client", label: "Cliente", type: "text" },
	{ key: "name", label: "Nombre de la campaña", type: "text" },
	{ key: "start_date", label: "Fecha de inicio", type: "date" },
	{ key: "end_date", label: "Fecha final", type: "date" },
];

const campaigns = ref([]);
const loading = ref(true);
const loadError = ref("");

const form = ref({ client: "", name: "", start_date: "", end_date: "" });
const saving = ref(false);
const formError = ref("");
const fieldErrors = ref({});

async function loadCampaigns() {
	loading.value = true;
	loadError.value = "";

	try {
		const result = await apiGet("/campaigns");
		campaigns.value = result.data;
	} catch (e) {
		loadError.value = e.message;
	} finally {
		loading.value = false;
	}
}

async function createCampaign() {
	saving.value = true;
	formError.value = "";
	fieldErrors.value = {};

	try {
		await apiPost("/campaigns", form.value);
		form.value = { client: "", name: "", start_date: "", end_date: "" };
		await loadCampaigns();
	} catch (e) {
		formError.value = e.message;
		fieldErrors.value = e.fields || {};
	} finally {
		saving.value = false;
	}
}

onMounted(loadCampaigns);
</script>

<template>
	<section>
		<h1>Campañas</h1>

		<form class="card" @submit.prevent="createCampaign">
			<h2>Nueva campaña</h2>
			<p v-if="formError" class="alert error">{{ formError }}</p>

			<div class="form-grid">
				<div v-for="field in fields" :key="field.key" class="field">
					<label :for="field.key">{{ field.label }}</label>
					<input :id="field.key" v-model="form[field.key]" :type="field.type" />
					<small v-if="fieldErrors[field.key]" class="field-error">
						{{ fieldErrors[field.key][0] }}
					</small>
				</div>
			</div>

			<button class="btn" type="submit" :disabled="saving">
				{{ saving ? "Guardando..." : "Crear campaña" }}
			</button>
		</form>

		<h2>Campañas creadas</h2>

		<p v-if="loading" class="state">Cargando campañas...</p>
		<p v-else-if="loadError" class="state error">{{ loadError }}</p>
		<p v-else-if="campaigns.length === 0" class="state">
			Aún no hay campañas. Crea la primera arriba.
		</p>

		<div v-else class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th>Cliente</th>
						<th>Campaña</th>
						<th>Inicio</th>
						<th>Fin</th>
						<th class="right">Días</th>
						<th>Reporte</th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="campaign in campaigns" :key="campaign.id">
						<td>{{ campaign.client }}</td>
						<td>
							<RouterLink class="link" :to="`/campaigns/${campaign.id}`">{{
								campaign.name
							}}</RouterLink>
						</td>
						<td>{{ formatDate(campaign.start_date) }}</td>
						<td>{{ formatDate(campaign.end_date) }}</td>
						<td class="right">{{ campaign.days }}</td>
						<td>
							<a
								class="link"
								:href="apiUrl(`/campaigns/${campaign.id}/report`)"
								target="_blank"
							>
								Descargar PDF
							</a>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</section>
</template>
