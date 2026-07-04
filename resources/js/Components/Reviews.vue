<script setup>
defineProps({ reviews: Array })
</script>

<template>
    <section id="reviews" class="py-24 px-8 bg-paper dark:bg-ink">
        <p class="font-mono text-coral text-center mb-2">// reviews</p>
        <h2 class="font-display text-3xl font-bold text-center mb-12">Client Reviews</h2>
        <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
            <div v-for="review in reviews" :key="review.id"
                class="p-6 rounded-2xl bg-white dark:bg-white/5 border border-violet/10 hover:border-cyan/40 transition">
                <p class="text-amber mb-3">{{ '★'.repeat(review.rating ?? 5) }}</p>
                <p class="italic text-gray-600 dark:text-gray-300 mb-5">"{{ review.review_text }}"</p>
                <div class="flex items-center gap-3">
                    <img v-if="review.client_photo" :src="`/storage/${review.client_photo}`"
                        class="w-10 h-10 rounded-full border-2 border-cyan" />
                    <div>
                        <p class="font-display font-semibold">{{ review.client_name }}</p>
                        <p class="text-xs text-gray-500 font-mono">{{ review.client_company }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
