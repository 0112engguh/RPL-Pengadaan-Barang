<script setup>
import { Head } from '@inertiajs/vue3';
import CtaSection from '@/Components/Landing/CtaSection.vue';
import FaqSection from '@/Components/Landing/FaqSection.vue';
import FeaturesSection from '@/Components/Landing/FeaturesSection.vue';
import HeroSection from '@/Components/Landing/HeroSection.vue';
import LandingFooter from '@/Components/Landing/LandingFooter.vue';
import LandingNav from '@/Components/Landing/LandingNav.vue';
import ProblemSection from '@/Components/Landing/ProblemSection.vue';
import RolesSection from '@/Components/Landing/RolesSection.vue';
import SecuritySection from '@/Components/Landing/SecuritySection.vue';
import StatusCycleSection from '@/Components/Landing/StatusCycleSection.vue';
import StatusMarquee from '@/Components/Landing/StatusMarquee.vue';
import WorkflowSection from '@/Components/Landing/WorkflowSection.vue';

defineProps({
  loginUrl: { type: String, required: true },
});
</script>

<template>
  <Head title="SiPBarang | Sistem Informasi Pengadaan Barang">
    <meta
      head-key="description"
      name="description"
      content="SiPBarang menyatukan pengajuan, persetujuan, vendor, Purchase Order, dan penerimaan barang dalam satu alur yang bisa dilacak."
    />
  </Head>

  <div class="min-h-screen bg-cream">
    <LandingNav />

    <main id="atas">
      <HeroSection />
      <StatusMarquee />
      <ProblemSection />
      <WorkflowSection />
      <StatusCycleSection />
      <RolesSection />
      <FeaturesSection />
      <SecuritySection />
      <FaqSection />
      <CtaSection :login-url="loginUrl" />
    </main>

    <LandingFooter />
  </div>
</template>
