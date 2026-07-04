<script setup>
defineProps({ tools: Array })

const palette = ['bg-violet/10 text-violet', 'bg-cyan/10 text-cyan', 'bg-coral/10 text-coral', 'bg-amber/10 text-amber']
</script>

<template>
    <section id="expertise" class="py-24 px-8 text-center bg-paper dark:bg-ink">
        <p class="font-mono text-cyan mb-2">// expertise</p>
        <h2 class="font-display text-3xl font-bold mb-12">Tools &amp; Languages</h2>
        <div class="grid grid-cols-3 md:grid-cols-6 gap-6 max-w-3xl mx-auto">
            <div v-for="(tool, i) in tools" :key="tool.id" :class="palette[i % palette.length]"
                class="flex flex-col items-center justify-center rounded-2xl p-4 hover:scale-110 hover:-rotate-2 transition">
                <img :src="`/storage/${tool.icon}`" :alt="tool.name" class="w-10 h-10 mb-2" />
                <span class="text-xs font-mono">{{ tool.name }}</span>
            </div>
        </div>
    </section>
</template>
