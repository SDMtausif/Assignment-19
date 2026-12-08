<script setup>
defineProps({ eyebrow: String, title: String, description: String, light: Boolean });
</script>
<template>
  <div class="section-heading" :class="{ 'is-light': light }">
    <span class="eyebrow"><i></i>{{ eyebrow }}</span>
    <h2>{{ title }}</h2>
    <p v-if="description">{{ description }}</p>
  </div>
</template>
