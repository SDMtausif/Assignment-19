<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, Mail, MapPin, Phone } from 'lucide-vue-next';
const form = useForm({ name: '', email: '', subject: '', message: '' });
const page = usePage();
function submit() { form.post('/contact', { preserveScroll: true, onSuccess: () => form.reset() }); }
</script>
<template>
  <section id="contact" class="section contact-section">
    <div class="container contact-layout">
      <div class="contact-copy">
        <span class="eyebrow"><i></i> Have a good one in mind?</span>
        <h2>Let's make<br><em>something matter.</em></h2>
        <p>Tell us what you're thinking. The first conversation is always on us.</p>
        <div class="contact-details">
          <a href="mailto:hello@aster.studio"><Mail :size="18" /> hello@aster.studio</a>
          <a href="tel:+12125550184"><Phone :size="18" /> +1 (212) 555-0184</a>
          <span><MapPin :size="18" /> Brooklyn, New York · Working everywhere</span>
        </div>
      </div>
      <form class="contact-form" @submit.prevent="submit">
        <div v-if="page.props.flash?.success" class="form-success">{{ page.props.flash.success }}</div>
        <div class="form-row">
          <label>Your name<input v-model="form.name" type="text" placeholder="Name" required><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
          <label>Email address<input v-model="form.email" type="email" placeholder="you@company.com" required><small v-if="form.errors.email">{{ form.errors.email }}</small></label>
        </div>
        <label>Subject <span class="optional">(optional)</span><input v-model="form.subject" type="text" placeholder="What is this about?"></label>
        <label>Tell us a little about your project<textarea v-model="form.message" rows="4" placeholder="A little context goes a long way..." required></textarea><small v-if="form.errors.message">{{ form.errors.message }}</small></label>
        <button class="button button-lime" type="submit" :disabled="form.processing">{{ form.processing ? 'Sending...' : 'Send your message' }} <ArrowUpRight :size="17" /></button>
      </form>
    </div>
  </section>
</template>
