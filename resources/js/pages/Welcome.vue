<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

if (window.Telegram.WebApp.initData) {
    router.post('/auth/telegram', { 'initData': window.Telegram.WebApp.initData });
}
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] dark:bg-[#0a0a0a] lg:justify-center lg:p-8">
        <div class="duration-750 starting:opacity-0 flex w-full items-center justify-center opacity-100 transition-opacity lg:grow">
            <main class="flex w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-lg lg:max-w-4xl lg:flex-row">
                <h1>Noriu kalbeti</h1>
            </main>
        </div>
        <div class="h-14.5 hidden lg:block"></div>
    </div>
</template>
