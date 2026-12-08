<script setup>
import SectionHeading from './SectionHeading.vue';
import { Linkedin, ArrowUpRight } from 'lucide-vue-next';
defineProps({ team: Array });
</script>
<template>
  <section id="team" class="section team-section">
    <div class="container">
      <SectionHeading eyebrow="The people behind it" title="Good people make good things." description="A curious, multidisciplinary team that cares about the work and the people we make it with." />
      <div class="team-grid">
        <article v-for="(person, index) in team" :key="person.name" class="team-card">
          <div class="team-portrait" :class="`portrait-${index + 1}`"><span>{{ person.initials }}</span><div class="portrait-shape"></div></div>
          <div class="team-person"><div><h3>{{ person.name }}</h3><p>{{ person.role }}</p></div><a href="#contact" :aria-label="`Contact ${person.name}`"><Linkedin :size="17" /></a></div>
        </article>
      </div>
    </div>
  </section>
</template>
