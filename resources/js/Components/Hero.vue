<template>
    <section
        class="relative min-h-screen flex flex-col justify-center items-center text-center px-4 overflow-hidden bg-paper dark:bg-ink">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-violet/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-cyan/20 rounded-full blur-3xl"></div>

        <p class="font-mono text-cyan mb-3 tracking-wide">&lt; hello_world /&gt;</p>
        <h1
            class="font-display text-5xl md:text-7xl font-bold mb-4 bg-gradient-to-r from-violet to-cyan bg-clip-text text-transparent">
            Thomas Emad
        </h1>
        <p class="text-xl md:text-2xl text-violet dark:text-violet-light font-display mb-8">
            Full-Stack Software Developer
        </p>
        <p class="max-w-xl text-gray-600 dark:text-gray-300 mb-10">
            I build complete web applications — from backend architecture to
            polished frontend experiences.
        </p>
        <div class="flex gap-4">
            <a href="#projects"
                class="px-6 py-3 bg-violet text-white rounded-full font-medium hover:bg-violet-light transition shadow-lg shadow-violet/30">
                View My Projects
            </a>
            <a href="#contact"
                class="px-6 py-3 border-2 border-coral text-coral rounded-full font-medium hover:bg-coral hover:text-white transition">
                Contact Me
            </a>
        </div>
    </section>
</template>
