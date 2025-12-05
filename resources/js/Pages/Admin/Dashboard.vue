<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Admin Dashboard
                </h2>
                <Link
                    :href="route('candidates.index')"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                >
                    ← Back to Candidates
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-6 rounded-lg bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
                </div>
                <div v-if="$page.props.flash?.error" class="mb-6 rounded-lg bg-red-50 p-4">
                    <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
                </div>

                <!-- Stats Grid -->
                <div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-indigo-500 p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="truncate text-sm font-medium text-gray-500">Total Candidates</dt>
                                        <dd class="text-3xl font-semibold text-gray-900">{{ stats.total_candidates.toLocaleString() }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-green-500 p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="truncate text-sm font-medium text-gray-500">Total Articles</dt>
                                        <dd class="text-3xl font-semibold text-gray-900">{{ stats.total_articles.toLocaleString() }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-yellow-500 p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="truncate text-sm font-medium text-gray-500">Elections</dt>
                                        <dd class="text-3xl font-semibold text-gray-900">{{ stats.total_elections.toLocaleString() }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-purple-500 p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="truncate text-sm font-medium text-gray-500">Articles (24h)</dt>
                                        <dd class="text-3xl font-semibold text-gray-900">{{ stats.recent_articles.toLocaleString() }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Sync Controls -->
                <div class="mb-8 overflow-hidden rounded-lg bg-white shadow">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Data Sync Controls</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <!-- FEC Sync -->
                            <div class="rounded-lg border border-gray-200 p-4">
                                <h4 class="mb-2 font-semibold text-gray-900">FEC Candidate Sync</h4>
                                <p class="mb-4 text-sm text-gray-600">Import latest candidate data from FEC bulk files</p>
                                <form @submit.prevent="syncFec">
                                    <select
                                        v-model="syncForms.fec.cycle"
                                        class="mb-3 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                        <option value="">Current Cycle</option>
                                        <option value="2024">2024 Cycle</option>
                                        <option value="2026">2026 Cycle</option>
                                    </select>
                                    <button
                                        type="submit"
                                        :disabled="syncForms.fec.processing"
                                        class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50"
                                    >
                                        {{ syncForms.fec.processing ? 'Syncing...' : 'Sync FEC Data' }}
                                    </button>
                                </form>
                            </div>

                            <!-- Article Fetch -->
                            <div class="rounded-lg border border-gray-200 p-4">
                                <h4 class="mb-2 font-semibold text-gray-900">Fetch Articles</h4>
                                <p class="mb-4 text-sm text-gray-600">Fetch latest news articles for all candidates</p>
                                <button
                                    @click="fetchArticles"
                                    :disabled="syncForms.articles.processing"
                                    class="w-full rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 disabled:opacity-50"
                                >
                                    {{ syncForms.articles.processing ? 'Fetching...' : 'Fetch Articles' }}
                                </button>
                            </div>

                            <!-- Seed States -->
                            <div class="rounded-lg border border-gray-200 p-4">
                                <h4 class="mb-2 font-semibold text-gray-900">Seed States</h4>
                                <p class="mb-4 text-sm text-gray-600">Populate states table with all 50 states + DC</p>
                                <button
                                    @click="seedStates"
                                    :disabled="syncForms.states.processing"
                                    class="w-full rounded-md bg-yellow-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500 disabled:opacity-50"
                                >
                                    {{ syncForms.states.processing ? 'Seeding...' : 'Seed States' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Articles by Source -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Articles by Source Type</h3>
                        </div>
                        <div class="p-6">
                            <div v-for="source in stats.articles_by_source" :key="source.source_type" class="mb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700 capitalize">{{ source.source_type }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ source.count.toLocaleString() }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-gray-200">
                                    <div
                                        :style="{ width: `${(source.count / stats.total_articles) * 100}%` }"
                                        :class="source.source_type === 'news' ? 'bg-blue-500' : 'bg-purple-500'"
                                        class="h-2 rounded-full"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Candidates by Party -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Candidates by Party</h3>
                        </div>
                        <div class="p-6">
                            <div v-for="party in stats.candidates_by_party.slice(0, 5)" :key="party.party" class="mb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">{{ party.party }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ party.count.toLocaleString() }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-gray-200">
                                    <div
                                        :style="{ width: `${(party.count / stats.total_candidates) * 100}%` }"
                                        class="h-2 rounded-full bg-indigo-500"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Recent Candidates -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Recently Added Candidates</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div v-for="candidate in recentCandidates" :key="candidate.id" class="px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <Link
                                            :href="route('candidates.show', candidate.id)"
                                            class="font-medium text-indigo-600 hover:text-indigo-500"
                                        >
                                            {{ candidate.name }}
                                        </Link>
                                        <p class="text-sm text-gray-500">
                                            {{ candidate.election?.office?.name }} - {{ candidate.election?.state?.name }}
                                        </p>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ formatDate(candidate.created_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Articles -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Recently Added Articles</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div v-for="article in recentArticles" :key="article.id" class="px-6 py-4">
                                <div>
                                    <a
                                        :href="article.url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                                    >
                                        {{ article.title }}
                                    </a>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ article.source }} • {{ article.candidate?.name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    stats: Object,
    recentCandidates: Array,
    recentArticles: Array,
});

const syncForms = reactive({
    fec: {
        cycle: '',
        processing: false,
    },
    articles: {
        processing: false,
    },
    states: {
        processing: false,
    },
});

function syncFec() {
    syncForms.fec.processing = true;
    router.post(route('admin.sync.fec'), { cycle: syncForms.fec.cycle }, {
        onFinish: () => {
            syncForms.fec.processing = false;
        },
    });
}

function fetchArticles() {
    syncForms.articles.processing = true;
    router.post(route('admin.sync.articles'), {}, {
        onFinish: () => {
            syncForms.articles.processing = false;
        },
    });
}

function seedStates() {
    syncForms.states.processing = true;
    router.post(route('admin.sync.states'), {}, {
        onFinish: () => {
            syncForms.states.processing = false;
        },
    });
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}
</script>
