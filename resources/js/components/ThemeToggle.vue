<script setup>
import { Moon, Sun } from 'lucide-vue-next';
import { useTheme } from '@/composables/useTheme';

const { dark, toggle } = useTheme();
</script>

<template>
    <button
        type="button"
        class="inline-flex h-9 w-9 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 max-md:h-11 max-md:w-11"
        :aria-label="dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
        :title="dark ? 'Mode terang' : 'Mode gelap'"
        @click="toggle"
    >
        <Sun v-if="dark" class="h-4 w-4" aria-hidden="true" />
        <Moon v-else class="h-4 w-4" aria-hidden="true" />
    </button>
</template>
