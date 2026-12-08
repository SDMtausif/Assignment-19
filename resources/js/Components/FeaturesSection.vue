<script setup>
import { Aperture, HeartHandshake, Lightbulb, ScanFace } from 'lucide-vue-next';
import SectionHeading from './SectionHeading.vue';
const features = [
  { icon: Lightbulb, title: 'Think deeply', text: 'We ask the useful questions before jumping to easy answers.' },
  { icon: HeartHandshake, title: 'Work together', text: 'Open collaboration makes better work and stronger partnerships.' },
  { icon: Aperture, title: 'Make with care', text: 'Every decision is intentional, from the big idea to the smallest detail.' },
  { icon: ScanFace, title: 'Stay human', text: 'Technology and design should make life better for real people.' },
];
</script>
<template>
  <section class="section features-section">
    <div class="container">
      <SectionHeading eyebrow="The Aster approach" title="A different kind of creative partner." description="Good collaboration is not a deliverable. It is how we get to the right one." />
      <div class="features-grid">
        <article v-for="(feature, index) in features" :key="feature.title" class="feature-card">
          <span class="feature-count">0{{ index + 1 }}</span>
          <component :is="feature.icon" :size="29" :stroke-width="1.4" />
          <h3>{{ feature.title }}</h3><p>{{ feature.text }}</p>
        </article>
      </div>
    </div>
  </section>
</template>
