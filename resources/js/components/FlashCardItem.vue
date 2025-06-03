<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface FlipCardProps {
    rotate?: 'x' | 'y';
    class?: string;
    active?: boolean; // New prop to control when swipe events are active
}

const props = withDefaults(defineProps<FlipCardProps>(), {
    rotate: 'y',
    active: true,
});

const isFlipped = ref(false);
const emit = defineEmits(['swipe-left', 'swipe-right']);

// Swipe detection logic - only when card is active
const touchStartX = ref(0);
const touchEndX = ref(0);

const handleTouchStart = (e: TouchEvent) => {
    if (!props.active) return;
    touchStartX.value = e.changedTouches[0].screenX;
};

const handleTouchEnd = (e: TouchEvent) => {
    if (!props.active) return;
    touchEndX.value = e.changedTouches[0].screenX;
    handleSwipe();
};

const handleSwipe = () => {
    const diff = touchStartX.value - touchEndX.value;
    const swipeThreshold = 50;

    if (diff > swipeThreshold) {
        emit('swipe-left');
    } else if (diff < -swipeThreshold) {
        emit('swipe-right');
    }
};

const rotationClass = {
    x: ['[transform:rotateX(180deg)]', '[transform:rotateX(180deg)]'],
    y: ['[transform:rotateY(180deg)]', '[transform:rotateY(180deg)]'],
};

const rotation = computed(() => rotationClass[props.rotate]);

const toggleFlip = () => {
    isFlipped.value = !isFlipped.value;
};

// Cleanup event listeners
onMounted(() => {
    window.addEventListener('touchstart', handleTouchStart);
    window.addEventListener('touchend', handleTouchEnd);
});

onUnmounted(() => {
    window.removeEventListener('touchstart', handleTouchStart);
    window.removeEventListener('touchend', handleTouchEnd);
});
</script>

<template>
    <div :class="cn('h-72 w-56 touch-none [perspective:1000px]', props.class)" @click="toggleFlip">
        <div :class="cn('relative h-full rounded-2xl transition-all duration-500 [transform-style:preserve-3d]', isFlipped ? rotation[1] : '')">
            <!-- Front -->
            <div class="absolute size-full overflow-hidden rounded-2xl border [backface-visibility:hidden]">
                <slot />
            </div>

            <!-- Back -->
            <div
                :class="
                    cn(
                        'absolute h-full w-full overflow-hidden rounded-2xl border bg-black/80 p-4 text-slate-200 [backface-visibility:hidden]',
                        rotation[1],
                    )
                "
            >
                <slot name="back" />
            </div>
        </div>
    </div>
</template>
