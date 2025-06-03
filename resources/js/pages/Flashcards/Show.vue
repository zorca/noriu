<script setup lang="ts">
import FlashCard from '@/components/FlashCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Flashcards',
        href: '/flashcards',
    },
];

defineProps({ entity: Object });
</script>

<template>
    <Head title="Flashcards" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="flex items-center justify-center">
                    <FlashCard :items="entity.items">
                        <template #front="{ card }">
                            <div class="flex h-full flex-col items-center justify-center">
                                <p class="text-center">{{ card.front }}</p>
                            </div>
                        </template>

                        <template #back="{ card }">
                            <div class="flex h-full flex-col items-center justify-center">
                                <p class="text-center">{{ card.back }}</p>
                            </div>
                        </template>
                    </FlashCard>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
