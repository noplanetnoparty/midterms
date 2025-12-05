<template>
    <Head :title="candidate.name" />

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div>
                        <Link
                            :href="route('candidates.index')"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-500 mb-2 inline-block"
                        >
                            ← Back to Candidates
                        </Link>
                        <div class="flex items-center gap-3">
                            <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ candidate.name }}</h1>
                            <span
                                v-if="candidate.incumbent"
                                class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800"
                            >
                                Incumbent
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Candidate Info Sidebar -->
                <div class="lg:col-span-1">
                    <div class="rounded-lg bg-white p-6 shadow space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Candidate Information</h2>

                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Office</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ candidate.election.office.name }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">State</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ candidate.election.state.name }}</dd>
                                </div>

                                <div v-if="candidate.election.district">
                                    <dt class="text-sm font-medium text-gray-500">District</dt>
                                    <dd class="mt-1 text-sm text-gray-900">District {{ candidate.election.district }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Party</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ candidate.party }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Election Year</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ candidate.election.year }}</dd>
                                </div>

                                <div v-if="candidate.election.election_date">
                                    <dt class="text-sm font-medium text-gray-500">Election Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ formatDate(candidate.election.election_date) }}</dd>
                                </div>

                                <div v-if="candidate.fec_candidate_id">
                                    <dt class="text-sm font-medium text-gray-500">FEC ID</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ candidate.fec_candidate_id }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Contact Info -->
                        <div v-if="candidate.website || candidate.twitter || candidate.facebook" class="pt-6 border-t">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">Contact & Social</h3>
                            <div class="space-y-2">
                                <a
                                    v-if="candidate.website"
                                    :href="candidate.website"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-500"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                    </svg>
                                    Website
                                </a>
                                <a
                                    v-if="candidate.twitter"
                                    :href="`https://twitter.com/${candidate.twitter}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-500"
                                >
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                                    </svg>
                                    @{{ candidate.twitter }}
                                </a>
                                <a
                                    v-if="candidate.facebook"
                                    :href="`https://facebook.com/${candidate.facebook}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-500"
                                >
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                                    </svg>
                                    Facebook
                                </a>
                            </div>
                        </div>

                        <!-- Article Stats -->
                        <div class="pt-6 border-t">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">News Coverage</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ articleStats.total }}</div>
                                    <div class="text-xs text-gray-500">Total Articles</div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ articleStats.recent_24h }}</div>
                                    <div class="text-xs text-gray-500">Last 24 Hours</div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ articleStats.news }}</div>
                                    <div class="text-xs text-gray-500">News</div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ articleStats.social_media }}</div>
                                    <div class="text-xs text-gray-500">Social Media</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Articles Feed -->
                <div class="lg:col-span-2">
                    <div class="mb-4">
                        <h2 class="text-2xl font-bold text-gray-900">Recent News & Articles</h2>
                        <p class="mt-1 text-sm text-gray-500">Showing the latest {{ candidate.articles.length }} articles</p>
                    </div>

                    <!-- Articles List -->
                    <div class="space-y-4">
                        <article
                            v-for="article in candidate.articles"
                            :key="article.id"
                            class="rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow"
                        >
                            <div class="flex items-start gap-4">
                                <!-- Article Image -->
                                <div v-if="article.image_url" class="flex-shrink-0 hidden sm:block">
                                    <img
                                        :src="article.image_url"
                                        :alt="article.title"
                                        class="h-24 w-32 rounded object-cover"
                                        @error="(e) => e.target.style.display = 'none'"
                                    />
                                </div>

                                <!-- Article Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            :class="{
                                                'bg-blue-100 text-blue-800': article.source_type === 'news',
                                                'bg-purple-100 text-purple-800': article.source_type === 'social_media',
                                            }"
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        >
                                            {{ article.source }}
                                        </span>
                                        <span class="text-xs text-gray-500">{{ formatRelativeTime(article.published_at) }}</span>
                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        <a
                                            :href="article.url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="hover:text-indigo-600"
                                        >
                                            {{ article.title }}
                                        </a>
                                    </h3>

                                    <p v-if="article.summary" class="text-sm text-gray-600 mb-3 line-clamp-3">
                                        {{ article.summary }}
                                    </p>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a
                                            :href="article.url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-500 font-medium"
                                        >
                                            Read More
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                        <span v-if="article.author" class="text-gray-500">
                                            By {{ article.author }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <!-- Empty State -->
                        <div v-if="candidate.articles.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No articles yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Articles will appear here as they are discovered.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    candidate: Object,
    articleStats: Object,
});

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
}

function formatRelativeTime(dateString) {
    if (!dateString) return '';

    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;

    return formatDate(dateString);
}
</script>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
