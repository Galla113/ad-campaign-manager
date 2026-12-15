import { createRouter, createWebHistory } from "vue-router";
import InventoryView from "../views/InventoryView.vue";
import CampaignsView from "../views/CampaignsView.vue";
import CampaignDetailView from '../views/CampaignDetailView.vue';

const router = createRouter({
	history: createWebHistory(import.meta.env.BASE_URL),
	routes: [
		{ path: "/", name: "inventory", component: InventoryView },
    { path: "/campaigns", name: "campaigns", component: CampaignsView },
    { path: '/campaigns/:id', name: 'campaign', component: CampaignDetailView },
	],
});

export default router;
