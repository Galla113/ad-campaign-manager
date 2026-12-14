<script setup>
import { ref, watch, onMounted } from "vue";
import { apiGet } from "../api";

const screens = ref([]);
const loading = ref(true);
const error = ref("");
const filters = ref({ type: "", country: "", city: "", resolution: "" });
const options = ref({ countries: [], cities: [], resolutions: [] });

async function loadScreens() {
	loading.value = true;
	error.value = "";

	try {
		const result = await apiGet("/screens", filters.value);
		screens.value = result.data;
	} catch (e) {
		error.value = e.message;
	} finally {
		loading.value = false;
	}
}

function buildOptions(list) {
	const unique = (values) => [...new Set(values)].sort();

	options.value = {
		countries: unique(list.map((s) => s.country)),
		cities: unique(list.map((s) => s.city)),
		resolutions: unique(list.map((s) => s.resolution)),
	};
}

function clearFilters() {
	filters.value = { type: "", country: "", city: "", resolution: "" };
}

onMounted(async () => {
	await loadScreens();
	buildOptions(screens.value);
});

watch(filters, loadScreens, { deep: true });
</script>

<template>
	<section>
		<h1>Inventario de medios</h1>

		<div class="filters">
			<select v-model="filters.type">
				<option value="">Tipo: todos</option>
				<option value="megaled">Megaled</option>
				<option value="mupi">Mupi</option>
			</select>

			<select v-model="filters.country">
				<option value="">País: todos</option>
				<option
					v-for="country in options.countries"
					:key="country"
					:value="country"
				>
					{{ country }}
				</option>
			</select>

			<select v-model="filters.city">
				<option value="">Ciudad: todas</option>
				<option v-for="city in options.cities" :key="city" :value="city">
					{{ city }}
				</option>
			</select>

			<select v-model="filters.resolution">
				<option value="">Resolución: todas</option>
				<option
					v-for="resolution in options.resolutions"
					:key="resolution"
					:value="resolution"
				>
					{{ resolution }}
				</option>
			</select>

			<button class="btn secondary" @click="clearFilters">
				Limpiar filtros
			</button>
		</div>

		<p v-if="loading" class="state">Cargando medios...</p>
		<p v-else-if="error" class="state error">{{ error }}</p>
		<p v-else-if="screens.length === 0" class="state">
			No hay medios con esos filtros.
		</p>

		<div v-else class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th>Medio</th>
						<th>Tipo</th>
						<th>País</th>
						<th>Ciudad</th>
						<th>Resolución</th>
						<th class="right">Slots</th>
						<th class="right">USD por slot/día</th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="screen in screens" :key="screen.id">
						<td>{{ screen.name }}</td>
						<td class="capitalize">{{ screen.type }}</td>
						<td>{{ screen.country }}</td>
						<td>{{ screen.city }}</td>
						<td>{{ screen.resolution }}</td>
						<td class="right">{{ screen.slots }}</td>
						<td class="right">{{ screen.daily_price.toFixed(2) }}</td>
					</tr>
				</tbody>
			</table>
		</div>
	</section>
</template>
