<script setup>
import { useDarkMode } from '@/composables/useDarkMode'

const { isDark, toggle } = useDarkMode()
const links = ['About', 'Expertise', 'Projects', 'Reviews', 'Contact']
</script>

<template>
    <header
        class="fixed top-0 w-full flex items-center justify-between px-8 py-4 bg-paper/80 dark:bg-ink/80 backdrop-blur z-50 border-b border-violet/10">
        <span class="font-display font-bold text-lg text-violet dark:text-violet-light">Thomas<span
                class="text-coral">.</span>dev</span>

        <nav class="hidden md:flex gap-6 font-medium">
            <a v-for="link in links" :key="link" :href="`#${link.toLowerCase()}`" class="hover:text-cyan transition">
                {{ link }}
            </a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="/resume.pdf" download
                class="hidden md:inline-block text-sm px-4 py-2 border border-violet/30 rounded-full hover:bg-violet hover:text-white hover:border-violet transition">
                Download CV
            </a>
            <button @click="toggle" class="text-xl">
                {{ isDark ? '☀️' : '🌙' }}
            </button>
        </div>
    </header>
</template>
