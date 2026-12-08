<script setup>
import { ref } from 'vue';
import { ArrowUpRight, Menu, X } from 'lucide-vue-next';
const open = ref(false);
const links = [
  ['About', '#about'], ['Services', '#services'], ['Work', '#work'],
  ['Team', '#team'], ['Insights', '#blog'],
];
</script>

<template>
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="#" aria-label="Aster home"><span class="brand-mark">a.</span><span>aster<span class="brand-dot">.</span></span></a>
      <nav class="desktop-nav" aria-label="Main navigation">
        <a v-for="link in links" :key="link[0]" :href="link[1]">{{ link[0] }}</a>
      </nav>
      <a class="nav-cta" href="#contact">Let's talk <ArrowUpRight :size="16" /></a>
      <button class="mobile-toggle" @click="open = !open" :aria-label="open ? 'Close menu' : 'Open menu'">
        <X v-if="open" /><Menu v-else />
      </button>
    </div>
    <nav v-if="open" class="mobile-nav">
      <a v-for="link in links" :key="link[0]" :href="link[1]" @click="open = false">{{ link[0] }}</a>
      <a href="#contact" @click="open = false">Let's talk ↗</a>
    </nav>
  </header>
</template>
