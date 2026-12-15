<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { apiGet, apiPost, apiUrl } from "../api";
import { formatDate } from "../format";

const route = useRoute();
const campaignId = route.params.id;

const campaign = ref(null);
const available = ref([]);
const loading = ref(true);
const loadError = ref("");

const selectedScreen = ref("");
const file = ref(null);
const fileInput = ref(null);
const saving = ref(false);
const formError = ref("");
const fieldErrors = ref({});

const bookedScreenIds = computed(() =>
	campaign.value
		? campaign.value.bookings.map((booking) => booking.screen.id)
		: [],
);

const screenOptions = computed(() =>
	available.value.filter(
		(screen) => !bookedScreenIds.value.includes(screen.id),
	),
);

async function load() {
	loadError.value = "";

	try {
		const [campaignResult, screensResult] = await Promise.all([
			apiGet(`/campaigns/${campaignId}`),
			apiGet(`/campaigns/${campaignId}/available-screens`),
		]);
		campaign.value = campaignResult.data;
		available.value = screensResult.data;
	} catch (e) {
		loadError.value = e.message;
	} finally {
		loading.value = false;
	}
}

function onFile(event) {
	file.value = event.target.files[0] || null;
}

async function addBooking() {
	formError.value = "";
	fieldErrors.value = {};

	const data = new FormData();
	data.append("screen_id", selectedScreen.value);
	if (file.value) data.append("art", file.value);

	saving.value = true;

	try {
		await apiPost(`/campaigns/${campaignId}/bookings`, data);
		selectedScreen.value = "";
		file.value = null;
		fileInput.value.value = "";
		await load();
	} catch (e) {
		formError.value = e.message;
		fieldErrors.value = e.fields || {};
	} finally {
		saving.value = false;
	}
}

onMounted(load);
</script>

<template>
	<section>
		<RouterLink class="link" to="/campaigns">← Volver a campañas</RouterLink>

		<p v-if="loading" class="state">Cargando campaña...</p>
		<p v-else-if="loadError" class="state error">{{ loadError }}</p>

		<template v-else>
			<div class="toolbar">
				<div>
					<h1>{{ campaign.name }}</h1>
					<p class="muted">Cliente: {{ campaign.client }}</p>
					<p class="muted">
						Del {{ formatDate(campaign.start_date) }} al
						{{ formatDate(campaign.end_date) }} ({{ campaign.days }} días)
					</p>
				</div>
				<a
					class="btn"
					:href="apiUrl(`/campaigns/${campaign.id}/report`)"
					target="_blank"
				>
					Descargar PDF
				</a>
			</div>

			<form class="card" @submit.prevent="addBooking">
				<h2>Agregar un medio</h2>
				<p v-if="formError" class="alert error">{{ formError }}</p>

				<div class="form-grid">
					<div class="field">
						<label for="screen">Medio</label>
						<select id="screen" v-model="selectedScreen">
							<option value="">Elige un medio</option>
							<option
								v-for="screen in screenOptions"
								:key="screen.id"
								:value="screen.id"
								:disabled="screen.free_slots < 1"
							>
								{{ screen.name }} · {{ screen.resolution }} ·
								{{ screen.city }} ({{ screen.free_slots }} de
								{{ screen.slots }} libres)
							</option>
						</select>
						<small v-if="fieldErrors.screen_id" class="field-error">
							{{ fieldErrors.screen_id[0] }}
						</small>
					</div>

					<div class="field">
						<label for="art">Arte (JPG o PNG)</label>
						<input
							id="art"
							ref="fileInput"
							type="file"
							accept="image/png,image/jpeg"
							@change="onFile"
						/>
						<small v-if="fieldErrors.art" class="field-error">{{
							fieldErrors.art[0]
						}}</small>
					</div>
				</div>

				<p v-if="screenOptions.length === 0" class="muted">
					Esta campaña ya tiene reservas en todos los medios.
				</p>

				<button
					class="btn"
					type="submit"
					:disabled="saving || screenOptions.length === 0"
				>
					{{ saving ? "Validando y guardando..." : "Agregar a la campaña" }}
				</button>
			</form>

			<h2>Reservas de la campaña</h2>

			<p v-if="campaign.bookings.length === 0" class="state">
				Esta campaña aún no tiene reservas. Agrega el primer medio arriba.
			</p>

			<div v-else class="table-wrap">
				<table class="table">
					<thead>
						<tr>
							<th>Medio</th>
							<th>Ubicación</th>
							<th>Resolución</th>
							<th>Arte</th>
							<th class="right">USD por día</th>
							<th class="right">Días</th>
							<th class="right">Total (USD)</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="booking in campaign.bookings" :key="booking.id">
							<td>
								{{ booking.screen.name }}
								<span class="capitalize muted"
									>({{ booking.screen.type }})</span
								>
							</td>
							<td>{{ booking.screen.city }}, {{ booking.screen.country }}</td>
							<td>{{ booking.screen.resolution }}</td>
							<td>
								<img
									class="thumb"
									:src="booking.art_url"
									alt="Arte de la reserva"
								/>
								<div class="muted">
									{{ booking.art_width }}x{{ booking.art_height }}
								</div>
							</td>
							<td class="right">{{ booking.daily_price.toFixed(2) }}</td>
							<td class="right">{{ booking.days }}</td>
							<td class="right">{{ booking.total_price.toFixed(2) }}</td>
						</tr>
					</tbody>
				</table>
				<p class="total">
					Total de la campaña: USD {{ campaign.total_price.toFixed(2) }}
				</p>
			</div>
		</template>
	</section>
</template>
