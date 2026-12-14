const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

export function apiUrl(path) {
	return API_URL + path;
}

export async function apiGet(path, params = {}) {
	const query = new URLSearchParams();

	for (const [key, value] of Object.entries(params)) {
		if (value) query.append(key, value);
	}

	const url = apiUrl(path) + (query.toString() ? `?${query}` : "");
	const response = await fetch(url, {
		headers: { Accept: "application/json" },
	});

	if (!response.ok) {
		throw new Error(
			"No se pudo cargar la información (código " + response.status + ")",
		);
	}

	return response.json();
}

export async function apiPost(path, body) {
	const isFile = body instanceof FormData;

	const response = await fetch(apiUrl(path), {
		method: "POST",
		headers: isFile
			? { Accept: "application/json" }
			: { Accept: "application/json", "Content-Type": "application/json" },
		body: isFile ? body : JSON.stringify(body),
	});

	const data = await response.json().catch(() => ({}));

	if (!response.ok) {
		const error = new Error(data.message || "No se pudo completar la acción.");
		error.fields = data.errors || {};
		throw error;
	}

	return data;
}
