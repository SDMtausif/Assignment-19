<script setup>
import { onMounted, onUnmounted } from 'vue';
import SiteHeader from '../Components/SiteHeader.vue';
import HeroSection from '../Components/HeroSection.vue';
import AboutSection from '../Components/AboutSection.vue';
import ServicesSection from '../Components/ServicesSection.vue';
import FeaturesSection from '../Components/FeaturesSection.vue';
import PortfolioSection from '../Components/PortfolioSection.vue';
import TeamSection from '../Components/TeamSection.vue';
import TestimonialsSection from '../Components/TestimonialsSection.vue';
import PricingSection from '../Components/PricingSection.vue';
import FaqSection from '../Components/FaqSection.vue';
import BlogSection from '../Components/BlogSection.vue';
import ContactSection from '../Components/ContactSection.vue';
import SiteFooter from '../Components/SiteFooter.vue';

defineProps({ services: Array, projects: Array, team: Array, posts: Array });

let observer;
onMounted(() => {
  observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.section, .hero-copy, .hero-art').forEach(el => observer.observe(el));
});
onUnmounted(() => observer?.disconnect());
</script>

<template>
  <div id="top">
    <SiteHeader />
    <main>
      <HeroSection />
      <AboutSection />
      <ServicesSection :services="services" />
      <FeaturesSection />
      <PortfolioSection :projects="projects" />
      <TeamSection :team="team" />
      <TestimonialsSection />
      <PricingSection />
      <FaqSection />
      <BlogSection :posts="posts" />
      <ContactSection />
    </main>
    <SiteFooter />
  </div>
</template>
