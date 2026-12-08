<script setup>
import SectionHeading from './SectionHeading.vue';
import { ArrowUpRight } from 'lucide-vue-next';
defineProps({ posts: Array });
</script>
<template>
  <section id="blog" class="section blog-section">
    <div class="container">
      <div class="section-topline"><SectionHeading eyebrow="Notes & perspectives" title="Ideas worth sharing." description="Thoughts on the things we're curious about, learning and making." /><a href="#contact" class="under-link">More from the studio <ArrowUpRight :size="16" /></a></div>
      <div class="blog-grid">
        <article v-for="post in posts" :key="post.title" class="blog-card">
          <a href="#contact" class="blog-image" :class="post.class"><span class="blog-image-label">ASTER JOURNAL</span><div class="blog-abstract"><i></i><b></b><span></span></div><span class="blog-arrow"><ArrowUpRight :size="18" /></span></a>
          <div class="blog-meta"><span>{{ post.category }}</span><span>{{ post.date }}</span></div>
          <h3><a href="#contact">{{ post.title }}</a></h3><small>{{ post.read }}</small>
        </article>
      </div>
    </div>
  </section>
</template>
