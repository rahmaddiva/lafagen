<script setup>
import { LayoutGrid, Zap } from 'lucide-vue-next';
import { useStyle } from '@/composables/useStyle';

const { brutal, toggle } = useStyle();
</script>

<template>
    <!--
      Nama aksesibel dipasang lewat aria-label, bukan teks tersembunyi: kalau
      label visual dan teks sr-only berdampingan, keduanya tergabung tanpa
      pemisah ("BrutalGaya tampilan") sehingga terbaca aneh oleh pembaca layar.
    -->
    <button
        type="button"
        class="inline-flex h-9 items-center gap-1.5 rounded-md border px-2.5 text-xs font-bold uppercase tracking-wide transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 max-md:min-h-[44px]"
        :aria-label="`Gaya tampilan: ${brutal ? 'Brutal' : 'Biasa'}`"
        :aria-pressed="brutal"
        :title="brutal ? 'Ganti ke tema biasa' : 'Ganti ke tema neobrutalism'"
        @click="toggle"
    >
        <component :is="brutal ? Zap : LayoutGrid" class="h-4 w-4 shrink-0" aria-hidden="true" />
        <span class="hidden sm:inline">{{ brutal ? 'Brutal' : 'Biasa' }}</span>
    </button>
</template>
