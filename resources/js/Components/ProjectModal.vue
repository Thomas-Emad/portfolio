<script setup>
defineProps({ project: Object })
defineEmits(['close'])

const palette = ['bg-violet/10 text-violet', 'bg-cyan/10 text-cyan', 'bg-coral/10 text-coral', 'bg-amber/10 text-amber']
</script>

<template>
    <div class="fixed inset-0 bg-ink/70 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        @click.self="$emit('close')">
        <div
            class="bg-white dark:bg-ink rounded-2xl max-w-2xl w-full p-6 overflow-y-auto max-h-[90vh] border border-violet/20">
            <button @click="$emit('close')" class="float-right text-xl hover:text-coral transition">✕</button>

            <img :src="`/storage/${project.mockup_image}`" class="w-full rounded-xl mb-4" />

            <h3 class="font-display text-2xl font-bold mb-2">{{ project.name }}</h3>
            <p class="font-mono text-sm text-cyan mb-4">
                {{ project.start_date }} → {{ project.end_date ?? 'ongoing' }}
            </p>
            <p class="text-gray-600 dark:text-gray-300 mb-5">{{ project.description }}</p>

            <div class="flex flex-wrap gap-2 mb-6">
                <span v-for="(tool, i) in project.tools" :key="tool.id" :class="palette[i % palette.length]"
                    class="px-3 py-1 rounded-full text-xs font-mono">
                    {{ tool.name }}
                </span>
            </div>

            <div class="flex gap-4">
                <a v-if="project.link" :href="project.link" target="_blank"
                    class="px-4 py-2 bg-violet text-white rounded-full text-sm hover:bg-violet-light transition">
                    Live Link
                </a>
                <a v-if="project.github_link" :href="project.github_link" target="_blank"
                    class="px-4 py-2 border border-violet/30 rounded-full text-sm hover:bg-violet/10 transition">
                    GitHub
                </a>
            </div>
        </div>
    </div>
</template>
