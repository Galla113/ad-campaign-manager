export function formatDate(value) {
	const [year, month, day] = value.split("-");
	return `${day}/${month}/${year}`;
}
