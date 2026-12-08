<script setup>
import { ArrowDown, ArrowUpRight, MoveUpRight } from 'lucide-vue-next';
</script>
<template>
  <section class="hero">
    <div class="hero-grid container">
      <div class="hero-copy">
        <span class="eyebrow"><i></i> Independent creative studio · Est. 2018</span>
        <h1>Ideas into <span>impact.</span><br>Design into <em>meaning.</em></h1>
        <p class="hero-lead">We partner with ambitious people to build brands, products and digital experiences that move business forward.</p>
        <div class="hero-actions">
          <a class="button button-dark" href="#contact">Start a project <ArrowUpRight :size="17" /></a>
          <a class="text-link" href="#work">Explore our work <MoveUpRight :size="16" /></a>
        </div>
        <div class="hero-meta"><span>Scroll to explore</span><ArrowDown :size="15" /><span class="hero-meta-line"></span><span>01 — 06</span></div>
      </div>
      <div class="hero-art" aria-label="Abstract colorful studio artwork">
        <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
        <div class="art-sun"></div><div class="art-disc"></div><div class="art-block"></div>
        <div class="art-caption">Curiosity<br>creates change.</div>
        <div class="art-index">AST—001 / 2025</div>
      </div>
    </div>
    <div class="hero-bottom container"><span>Trusted by teams with big ideas</span><div class="client-logos"><b>vertex</b><b>◎ orbit</b><b>nōva</b><b>FORMA</b><b>◈ northstar</b></div></div>
  </section>
</template>
