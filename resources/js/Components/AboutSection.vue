<script setup>
import SectionHeading from './SectionHeading.vue';
import { ArrowUpRight, Sparkles } from 'lucide-vue-next';
</script>
<template>
  <section id="about" class="section about-section">
    <div class="container about-layout">
      <SectionHeading eyebrow="A little about us" title="Good work starts with a better question." />
      <div class="about-content">
        <p class="about-statement">We are a close-knit team of thinkers, makers and problem-solvers. We bring clarity to complexity and turn bold ideas into <span>things that matter.</span></p>
        <p class="muted">Aster is an independent creative studio working at the intersection of strategy, design and technology. We believe the best outcomes happen when curiosity meets craft.</p>
        <a class="under-link" href="#team">Get to know us <ArrowUpRight :size="16" /></a>
      </div>
    </div>
    <div class="container stats-grid">
      <div><strong>07<span>+</span></strong><small>Years of making</small></div>
      <div><strong>48</strong><small>Projects delivered</small></div>
      <div><strong>12</strong><small>Countries reached</small></div>
      <div><strong>94<span>%</span></strong><small>Client partnerships</small></div>
    </div>
    <div class="about-note"><Sparkles :size="18" /><span>Small team. Big-picture thinking. Thoughtful details.</span></div>
  </section>
</template>
