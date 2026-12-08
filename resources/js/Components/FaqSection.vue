<script setup>
import { ref } from 'vue';
import SectionHeading from './SectionHeading.vue';
import { Plus, Minus } from 'lucide-vue-next';
const active = ref(0);
const faqs = [
 { q: 'What kind of clients do you work with?', a: 'We partner with ambitious startups, established businesses and teams building something new. The common thread is a desire to make a meaningful difference.' },
 { q: 'How does a typical project start?', a: 'It starts with a conversation. We learn about your goals, challenges and context, then shape a clear scope and plan together.' },
 { q: 'How long does a project usually take?', a: 'It depends on the challenge. A focused brand or digital sprint may take a few weeks, while larger product engagements can run for several months.' },
 { q: 'Can you work with our in-house team?', a: 'Absolutely. We often work alongside internal teams, bringing specialist skills and an outside perspective while keeping everyone aligned.' },
 { q: 'Do you offer ongoing support?', a: 'Yes. We offer flexible ongoing partnerships for teams who need a trusted creative and technology partner beyond launch.' },
];
</script>
<template>
  <section id="faq" class="section faq-section">
    <div class="container faq-layout">
      <SectionHeading eyebrow="A few answers" title="Good questions. Clear answers." description="Something else on your mind? We would love to hear it." />
      <div class="faq-list">
        <article v-for="(faq, index) in faqs" :key="faq.q" class="faq-item" :class="{ opened: active === index }">
          <button @click="active = active === index ? -1 : index"><span>{{ faq.q }}</span><Plus v-if="active !== index" :size="19" /><Minus v-else :size="19" /></button>
          <div v-if="active === index" class="faq-answer"><p>{{ faq.a }}</p></div>
        </article>
      </div>
    </div>
  </section>
</template>
