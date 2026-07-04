<script setup>
import { Head } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import Hero from '@/Components/Hero.vue'
import About from '@/Components/About.vue'
import Expertise from '@/Components/Expertise.vue'
import Projects from '@/Components/Projects.vue'
import Reviews from '@/Components/Reviews.vue'
import ContactForm from '@/Components/ContactForm.vue'
import Footer from '@/Components/Footer.vue'

const props = defineProps({
    projects: Array,
    reviews: Array,
    socialLinks: Array,
    tools: Array,
})
</script>

<template>

    <Head title="Thomas Emad — Software Developer" />

    <div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
        <Header />
        <Hero />
        <About />
        <Expertise :tools="tools" />
        <Projects :projects="projects" />
        <Reviews :reviews="reviews" />
        <ContactForm />
        <Footer :social-links="socialLinks" />
    </div>
</template>
