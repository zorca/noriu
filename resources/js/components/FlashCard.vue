<script setup lang="ts">
import { ref } from 'vue';
import FlashCardItem from './FlashCardItem.vue';

const props = defineProps({
    items: {
        type: Object,
        required: true,
    },
    initialIndex: {
        type: Number,
        default: 0,
    },
});

const currentIndex = ref(props.initialIndex);
const flipStates = ref(props.items.map(() => false));

const nextCard = () => {
    flipStates.value[currentIndex.value] = false; // Reset flip state when leaving
    currentIndex.value = (currentIndex.value + 1) % props.items.length;
};

const prevCard = () => {
    flipStates.value[currentIndex.value] = false; // Reset flip state when leaving
    currentIndex.value = (currentIndex.value - 1 + props.items.length) % props.items.length;
};

const handleSwipeLeft = () => {
    nextCard();
};

const handleSwipeRight = () => {
    prevCard();
};

const handleCardFlip = (index: number) => {
    flipStates.value[index] = !flipStates.value[index];
};
</script>

<template>
    <div class="relative flex h-80 w-full items-center justify-center">
        <!-- Navigation buttons -->
        <button @click="prevCard" class="absolute left-4 z-10 rounded-full bg-white/20 p-2 backdrop-blur-sm">←</button>

        <button @click="nextCard" class="absolute right-4 z-10 rounded-full bg-white/20 p-2 backdrop-blur-sm">→</button>

        <!-- Card container -->
        <div class="relative h-72 w-56">
            <FlashCardItem
                v-for="(card, index) in items"
                :key="index"
                :class="[
                    'absolute transition-all duration-300',
                    {
                        'z-20': index === currentIndex,
                        'z-10 -translate-x-20 opacity-0': index < currentIndex,
                        'z-10 translate-x-20 opacity-0': index > currentIndex,
                    },
                ]"
                :active="index === currentIndex"
                :isFlipped="flipStates[index]"
                @swipe-left="handleSwipeLeft"
                @swipe-right="handleSwipeRight"
                @update:isFlipped="(val) => handleCardFlip(index, val)"
            >
                <template #default>
                    <slot name="front" :card="card" :index="index" />
                </template>
                <template #back>
                    <slot name="back" :card="card" :index="index" />
                </template>
            </FlashCardItem>
        </div>
    </div>
</template>
