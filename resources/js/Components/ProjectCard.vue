<script setup>
defineProps({ project: Object })
</script>

<template>
    <div class="cursor-pointer rounded-2xl overflow-hidden border-2 border-transparent hover:border-violet bg-white dark:bg-white/5 hover:shadow-xl hover:shadow-violet/20 transition group"
        @click="$emit('click')">
        <div class="relative overflow-hidden">
            <img :src="`/storage/${project.mockup_image}`" :alt="project.name"
                class="w-full h-40 object-cover group-hover:scale-105 transition duration-300" />
            <div v-if="project.featured"
                class="absolute top-3 right-3 bg-coral text-white text-xs font-mono px-2 py-1 rounded-full">
                featured
            </div>
        </div>
        <div class="p-5">
            <h3 class="font-display font-bold text-lg mb-1">{{ project.name }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ project.description }}</p>
        </div>
    </div>
</template>
