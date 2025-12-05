<template>
    <Head title="Candidates" />

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">2026 Election Candidates</h1>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Interactive Map -->
            <div class="mb-8 rounded-lg bg-white p-6 shadow">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Select a State</h2>
                    <button
                        @click="showMap = !showMap"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                    >
                        {{ showMap ? 'Hide Map' : 'Show Map' }}
                    </button>
                </div>

                <div v-show="showMap">
                    <InteractiveUSMap
                        :selected-state="form.state"
                        @state-selected="handleStateSelected"
                    />
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="mb-8 rounded-lg bg-white p-6 shadow">
                <form @submit.prevent="search" class="space-y-4">
                    <!-- Search Input -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700">Search by name</label>
                        <input
                            id="search"
                            v-model="form.search"
                            type="text"
                            placeholder="Enter candidate name..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        />
                    </div>

                    <!-- Filters Grid -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <!-- State Filter -->
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                            <select
                                id="state"
                                v-model="form.state"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">All States</option>
                                <option v-for="state in states" :key="state.code" :value="state.code">
                                    {{ state.name }}
                                </option>
                            </select>
                        </div>

                        <!-- Party Filter -->
                        <div>
                            <label for="party" class="block text-sm font-medium text-gray-700">Party</label>
                            <select
                                id="party"
                                v-model="form.party"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">All Parties</option>
                                <option v-for="party in parties" :key="party" :value="party">
                                    {{ party }}
                                </option>
                            </select>
                        </div>

                        <!-- Office Filter -->
                        <div>
                            <label for="office" class="block text-sm font-medium text-gray-700">Office</label>
                            <select
                                id="office"
                                v-model="form.office"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">All Offices</option>
                                <option value="U.S. House of Representatives">U.S. House</option>
                                <option value="U.S. Senate">U.S. Senate</option>
                            </select>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="flex gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        >
                            Apply Filters
                        </button>
                        <button
                            type="button"
                            @click="clearFilters"
                            class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                        >
                            Clear
                        </button>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="mb-4 text-sm text-gray-600">
                Showing {{ candidates.data.length }} of {{ candidates.total }} candidates
            </div>

            <!-- Candidates List -->
            <div class="space-y-4">
                <div
                    v-for="candidate in candidates.data"
                    :key="candidate.id"
                    class="rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <Link
                                    :href="route('candidates.show', candidate.id)"
                                    class="text-xl font-semibold text-gray-900 hover:text-indigo-600"
                                >
                                    {{ candidate.name }}
                                </Link>
                                <span
                                    v-if="candidate.incumbent"
                                    class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800"
                                >
                                    Incumbent
                                </span>
                            </div>

                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-sm text-gray-600">
                                <div class="flex items-center gap-1">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ candidate.election.office.name }}</span>
                                </div>

                                <div class="flex items-center gap-1">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                    </svg>
                                    <span>{{ candidate.election.state.name }}</span>
                                    <span v-if="candidate.election.district">- District {{ candidate.election.district }}</span>
                                </div>

                                <div class="flex items-center gap-1">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span>{{ candidate.party }}</span>
                                </div>
                            </div>
                        </div>

                        <Link
                            :href="route('candidates.show', candidate.id)"
                            class="ml-4 rounded-md bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"
                        >
                            View Details
                        </Link>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="candidates.data.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No candidates found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filters.</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="candidates.data.length > 0" class="mt-8 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 rounded-lg shadow">
                <div class="flex flex-1 justify-between sm:hidden">
                    <Link
                        v-if="candidates.prev_page_url"
                        :href="candidates.prev_page_url"
                        class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Previous
                    </Link>
                    <Link
                        v-if="candidates.next_page_url"
                        :href="candidates.next_page_url"
                        class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Next
                    </Link>
                </div>
                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing
                            <span class="font-medium">{{ candidates.from }}</span>
                            to
                            <span class="font-medium">{{ candidates.to }}</span>
                            of
                            <span class="font-medium">{{ candidates.total }}</span>
                            results
                        </p>
                    </div>
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            <Link
                                v-if="candidates.prev_page_url"
                                :href="candidates.prev_page_url"
                                class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20"
                            >
                                <span class="sr-only">Previous</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                                </svg>
                            </Link>
                            <Link
                                v-if="candidates.next_page_url"
                                :href="candidates.next_page_url"
                                class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20"
                            >
                                <span class="sr-only">Next</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                </svg>
                            </Link>
                        </nav>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import InteractiveUSMap from '@/Components/InteractiveUSMap.vue';

const props = defineProps({
    candidates: Object,
    states: Array,
    parties: Array,
    filters: Object,
});

const showMap = ref(true);

const form = reactive({
    search: props.filters.search || '',
    state: props.filters.state || '',
    party: props.filters.party || '',
    office: props.filters.office || '',
});

function search() {
    router.get(route('candidates.index'), form, {
        preserveState: true,
        preserveScroll: true,
    });
}

function clearFilters() {
    form.search = '';
    form.state = '';
    form.party = '';
    form.office = '';
    search();
}

function handleStateSelected(stateCode) {
    form.state = stateCode || '';
    search();
}
</script>
