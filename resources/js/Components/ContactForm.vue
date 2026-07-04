<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({ name: '', email: '', message: '' })
const submit = () => form.post('/contact', { onSuccess: () => form.reset() })
</script>

<template>
    <section id="contact" class="py-24 px-8 max-w-xl mx-auto">
        <p class="font-mono text-cyan text-center mb-2">// contact</p>
        <h2 class="font-display text-3xl font-bold text-center mb-10">Let's Talk</h2>
        <form @submit.prevent="submit" class="space-y-4">
            <input v-model="form.name" type="text" placeholder="Name"
                class="w-full p-3 rounded-xl border border-violet/20 bg-transparent focus:border-violet focus:outline-none transition" />
            <input v-model="form.email" type="email" placeholder="Email"
                class="w-full p-3 rounded-xl border border-violet/20 bg-transparent focus:border-violet focus:outline-none transition" />
            <textarea v-model="form.message" placeholder="Message" rows="4"
                class="w-full p-3 rounded-xl border border-violet/20 bg-transparent focus:border-violet focus:outline-none transition"></textarea>
            <button type="submit"
                class="w-full py-3 bg-gradient-to-r from-violet to-cyan text-white rounded-xl font-medium hover:opacity-90 transition">
                Send Message
            </button>
        </form>
    </section>
</template>
