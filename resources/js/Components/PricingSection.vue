<script setup>
import SectionHeading from './SectionHeading.vue';
import { Check, ArrowUpRight } from 'lucide-vue-next';
const plans = [
 { name: 'Essentials', note: 'For focused beginnings', price: 'Custom', featured: false, items: ['Discovery & direction', 'Core brand or product work', 'Dedicated project lead', 'Clear delivery roadmap'] },
 { name: 'Partnership', note: 'For ambitious growth', price: 'Custom', featured: true, items: ['Everything in Essentials', 'Cross-discipline team', 'Ongoing strategic support', 'Priority collaboration'] },
 { name: 'On demand', note: 'For teams who need a hand', price: 'Flexible', featured: false, items: ['Flexible creative capacity', 'Specialist expertise', 'Monthly planning session', 'Transparent reporting'] },
];
</script>
<template>
  <section id="pricing" class="section pricing-section">
    <div class="container">
      <SectionHeading eyebrow="Ways to work together" title="The right fit for your next chapter." description="Every challenge is different. We shape the scope around what will make the biggest difference." />
      <div class="pricing-grid">
        <article v-for="plan in plans" :key="plan.name" class="price-card" :class="{ featured: plan.featured }">
          <span v-if="plan.featured" class="popular-tag">Most popular</span>
          <small>{{ plan.note }}</small><h3>{{ plan.name }}</h3><div class="price">{{ plan.price }}<span v-if="plan.price === 'Custom'"> pricing</span></div>
          <a href="#contact" class="button" :class="plan.featured ? 'button-lime' : 'button-outline'">Let's discuss <ArrowUpRight :size="16" /></a>
          <div class="price-divider"></div><p class="included">What's included</p>
          <ul><li v-for="item in plan.items" :key="item"><Check :size="16" />{{ item }}</li></ul>
        </article>
      </div>
    </div>
  </section>
</template>
