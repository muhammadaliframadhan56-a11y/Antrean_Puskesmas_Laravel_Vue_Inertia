<script setup>
import { onBeforeUnmount, onMounted } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({
    show: { type: Boolean, default: false },
    maxWidth: { type: String, default: 'md' }, // 'sm' | 'md' | 'lg'
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
});

const emit = defineEmits(['close']);

const widthClass = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
};

const onKeydown = (e) => {
    if (e.key === 'Escape' && props.show) {
        emit('close');
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/55 p-4 backdrop-blur-xs"
                @click.self="emit('close')"
            >
                <div
                    class="w-full rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xl transition-all"
                    :class="widthClass[maxWidth] ?? 'max-w-md'"
                    role="dialog"
                    aria-modal="true"
                >
                    <div v-if="title" class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3.5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ title }}</h3>
                            <p v-if="subtitle" class="mt-0.5 text-xs text-slate-500">{{ subtitle }}</p>
                        </div>
                        <button
                            type="button"
                            @click="emit('close')"
                            class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                            aria-label="Tutup modal"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
