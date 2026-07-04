<script setup>
defineProps({ socialLinks: Array })
</script>

<template>
    <footer class="py-10 px-8 text-center border-t border-violet/10 bg-paper dark:bg-ink">
        <div class="flex justify-center gap-5 mb-4">
            <a v-for="link in socialLinks" :key="link.id" :href="link.url" target="_blank"
                class="p-2 rounded-full hover:bg-violet/10 transition">
                <img :src="`/storage/${link.icon}`" :alt="link.platform_name"
                    class="w-6 h-6 hover:scale-110 transition" />
            </a>
        </div>
        <p class="text-sm text-gray-500 font-mono">© {{ new Date().getFullYear() }} thomas.dev</p>
    </footer>
</template>
