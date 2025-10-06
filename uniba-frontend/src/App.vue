<script setup>
import { RouterLink, RouterView } from 'vue-router'
import HelloWorld from './components/HelloWorld.vue'
import UiButton from './components/ui/button/Button.vue'
import { LucideHome } from 'lucide-vue-next'
import { SidebarProvider, SidebarTrigger } from '@/components/ui/sidebar'
import AppSidebar from '@/components/AppSidebar.vue'
import { Toaster } from '@/components/ui/toast'
</script>

<template>
  <SidebarProvider>
    <Toaster />
    <div class="flex h-full w-full">
      <!-- Sidebar -->
      <AppSidebar />

      <!-- Main Content -->
      <div class="flex-1 flex flex-col relative min-h-0">
        <!-- Sidebar toggle button, fixed to top-left of content area -->
        <SidebarTrigger class="top-4 left-4 z-10" />

        <!-- Page content (router-view) -->
        <div class="flex-1 overflow-auto">
          <router-view />
        </div>
      </div>
    </div>
  </SidebarProvider>
</template>
<style scoped>
header {
  line-height: 1.5;
  max-height: 100vh;
}

.logo {
  display: block;
  margin: 0 auto 2rem;
}

nav {
  width: 100%;
  font-size: 12px;
  text-align: center;
  margin-top: 2rem;
}

nav a.router-link-exact-active {
  color: var(--color-text);
}

nav a.router-link-exact-active:hover {
  background-color: transparent;
}

nav a {
  display: inline-block;
  padding: 0 1rem;
  border-left: 1px solid var(--color-border);
}

nav a:first-of-type {
  border: 0;
}

@media (min-width: 1024px) {
  header {
    display: flex;
    place-items: center;
    padding-right: calc(var(--section-gap) / 2);
  }

  .logo {
    margin: 0 2rem 0 0;
  }

  header .wrapper {
    display: flex;
    place-items: flex-start;
    flex-wrap: wrap;
  }

  nav {
    text-align: left;
    margin-left: -1rem;
    font-size: 1rem;

    padding: 1rem 0;
    margin-top: 1rem;
  }
}
</style>
