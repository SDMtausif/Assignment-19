<script setup>
import SectionHeading from './SectionHeading.vue';
import { Quote, ArrowLeft, ArrowRight } from 'lucide-vue-next';
import { ref } from 'vue';
const active = ref(0);
const quotes = [
  { quote: 'Aster brought the clarity and creative energy we needed. They challenged our thinking in all the right ways and delivered work that has genuinely moved our business forward.', name: 'Jordan Lee', role: 'CEO, Northstar' },
  { quote: 'The team made a complicated product feel effortless. The process was thoughtful, collaborative and refreshingly human from the first conversation to launch.', name: 'Maya Chen', role: 'Product Lead, Forma' },
  { quote: 'They understood our ambition immediately and translated it into an identity that feels unmistakably us. We could not have asked for a better partner.', name: 'Alex Morgan', role: 'Founder, Atelier' },
];
</script>
<template>
  <section class="section testimonial-section">
    <div class="container testimonial-layout">
      <SectionHeading eyebrow="Kind words" title="Better together, always." light />
      <div class="quote-content">
        <Quote class="quote-mark" :size="34" />
        <Transition mode="out-in" name="fade"><blockquote :key="active">{{ quotes[active].quote }}</blockquote></Transition>
        <div class="quote-bottom"><div><strong>{{ quotes[active].name }}</strong><span>{{ quotes[active].role }}</span></div><div class="quote-controls"><button @click="active = (active + 2) % 3" aria-label="Previous testimonial"><ArrowLeft /></button><button @click="active = (active + 1) % 3" aria-label="Next testimonial"><ArrowRight /></button></div></div>
        <div class="quote-progress"><i :style="{ width: `${(active + 1) * 33.333}%` }"></i></div>
      </div>
    </div>
  </section>
</template>
