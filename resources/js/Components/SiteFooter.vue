<script setup>
import { ArrowUpRight, Instagram, Linkedin, Dribbble } from 'lucide-vue-next';
const year = new Date().getFullYear();
</script>
<template>
  <footer class="site-footer">
    <div class="container footer-main">
      <div><a class="brand footer-brand" href="#"><span class="brand-mark">a.</span><span>aster<span class="brand-dot">.</span></span></a><p>Independent minds.<br>Meaningful work.</p></div>
      <div class="footer-links"><div><small>Explore</small><a href="#about">About</a><a href="#services">Services</a><a href="#work">Work</a><a href="#team">Team</a></div><div><small>Discover</small><a href="#blog">Journal</a><a href="#faq">FAQs</a><a href="#pricing">Ways to work</a><a href="#contact">Contact</a></div><div><small>Say hello</small><a href="mailto:hello@aster.studio">Email us <ArrowUpRight :size="13" /></a><div class="socials"><a href="#contact" aria-label="Instagram"><Instagram :size="17" /></a><a href="#contact" aria-label="LinkedIn"><Linkedin :size="17" /></a><a href="#contact" aria-label="Dribbble"><Dribbble :size="17" /></a></div></div></div>
    </div>
    <div class="container footer-bottom"><span>© {{ year }} Aster Studio. All rights reserved.</span><span>Made with intention <i>✳</i></span><div><a href="#top">Back to top ↑</a><a href="#contact">Privacy</a></div></div>
  </footer>
</template>
