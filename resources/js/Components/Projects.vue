<script setup>
import { ref } from 'vue'
import ProjectCard from '@/Components/ProjectCard.vue'
import ProjectModal from '@/Components/ProjectModal.vue'

defineProps({ projects: Array })
const selectedProject = ref(null)
</script>

<template>
    <section id="projects" class="py-24 px-8 bg-gray-50 dark:bg-white/[0.02]">
        <p class="font-mono text-violet text-center mb-2">// projects</p>
        <h2 class="font-display text-3xl font-bold text-center mb-12">Things I've Built</h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            <ProjectCard v-for="project in projects" :key="project.id" :project="project"
                @click="selectedProject = project" />
        </div>

        <ProjectModal v-if="selectedProject" :project="selectedProject" @close="selectedProject = null" />
    </section>
</template>
