<script setup>
import SectionHeading from './SectionHeading.vue';
import { ArrowUpRight, Compass, Layers3, Code2 } from 'lucide-vue-next';
defineProps({ services: Array });
const icons = { compass: Compass, layers: Layers3, code: Code2 };
</script>
<template>
  <section id="services" class="section services-section">
    <div class="container">
      <SectionHeading eyebrow="What we do" title="From first thought to final detail." description="A considered mix of disciplines, brought together to solve the right problems." />
      <div class="service-list">
        <article v-for="service in services" :key="service.number" class="service-row">
          <span class="service-number">{{ service.number }}</span>
          <component :is="icons[service.icon]" class="service-icon" :size="27" :stroke-width="1.4" />
          <div class="service-copy"><h3>{{ service.title }}</h3><p>{{ service.description }}</p></div>
          <a href="#contact" class="round-arrow" :aria-label="`Discuss ${service.title}`"><ArrowUpRight :size="19" /></a>
        </article>
      </div>
    </div>
  </section>
</template>
