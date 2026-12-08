<script setup>
import SectionHeading from './SectionHeading.vue';
import { ArrowUpRight } from 'lucide-vue-next';
defineProps({ projects: Array });
</script>
<template>
  <section id="work" class="section work-section">
    <div class="container">
      <div class="section-topline"><SectionHeading eyebrow="Selected work" title="Made to make a difference." description="A selection of partnerships, ideas and outcomes we're proud to put into the world." /><a class="under-link" href="#contact">Have a project in mind? <ArrowUpRight :size="16" /></a></div>
      <div class="projects-grid">
        <a v-for="project in projects" :key="project.number" href="#contact" class="project-card">
          <div class="project-visual" :class="project.class">
            <span class="project-visual-number">{{ project.number }} / ASTER</span>
            <div v-if="project.class === 'project-one'" class="visual-one"><span>NORTH<br>STAR</span><i></i></div>
            <div v-else-if="project.class === 'project-two'" class="visual-two"><div class="mini-window"><b>forma.</b><span></span><span></span><span></span></div></div>
            <div v-else class="visual-three"><div class="ceramic ceramic-a"></div><div class="ceramic ceramic-b"></div><div class="ceramic ceramic-c"></div></div>
            <span class="project-open"><ArrowUpRight :size="20" /></span>
          </div>
          <div class="project-info"><div><small>{{ project.category }}</small><h3>{{ project.title }}</h3></div><ArrowUpRight :size="19" /></div>
        </a>
      </div>
    </div>
  </section>
</template>
