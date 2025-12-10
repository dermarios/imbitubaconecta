<script setup lang="ts">
import { Dialog, DialogPanel } from '@headlessui/vue';
import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const navigation = [
  { name: 'Imbituba Conecta', href: '/' },
  { name: 'Eventos', href: '/eventos' },
  { name: 'Mentoria' },
  { name: 'Calendário' }
];
const mobileMenuOpen = ref(false);

const posts = [
  {
    id: 1,
    title: 'Techstars Startup Weekend Imbituba',
    href: '#',
    description:
      'O Techstars Startup Weekend é um evento global onde empreendedores, desenvolvedores, designers e entusiastas se reúnem para transformar ideias em negócios inovadores.',
    imageUrl: '/img/eventos/009.png',
    date: '01, 02 e 03 de Agosto de 2025',
    datetime: '2025-08-01',
  },
  {
    id: 2,
    title: 'Startup Garage',
    href: '#',
    description: 'Um programa de educação empreendedora do Sebrae em parceria com a Uniasselvi, feito para você que quer transformar conhecimento em ação e dar o primeiro passo no universo das startups.',
    imageUrl: '/img/eventos/007.webp',
    date: '23 de Setembro de 2025',
    datetime: '2025-09-23',
  },
];
</script>

<template>

  <Head title="Eventos">
    <link rel="preconnect" href="https://rsms.me/" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  </Head>
  <div class="bg-gray-900 relative overflow-hidden">

    <svg
      class="fixed inset-x-0 top-0 -z-10 h-[64rem] w-full [mask-image:radial-gradient(32rem_32rem_at_center,white,transparent)] stroke-white/10 pointer-events-none"
      aria-hidden="true">
      <defs>
        <pattern id="1f932ae7-37de-4c0a-a8b0-a6e3b4d44b84" width="200" height="200" x="50%" y="-1"
          patternUnits="userSpaceOnUse">
          <path d="M.5 200V.5H200" fill="none" />
        </pattern>
      </defs>
      <svg x="50%" y="-1" class="overflow-visible fill-gray-800">
        <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z"
          stroke-width="0" />
      </svg>
      <rect width="100%" height="100%" stroke-width="0" fill="url(#1f932ae7-37de-4c0a-a6b0-a6e3b4d44b84)" />
    </svg>
    <div
      class="absolute top-0 right-0 left-1/2 -z-10 -ml-24 transform-gpu overflow-hidden blur-3xl lg:ml-24 xl:ml-48 pointer-events-none"
      aria-hidden="true">
      <div class="aspect-[801/1036] w-[50.0625rem] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30" style="
          clip-path: polygon(
            63.1% 29.5%,
            100% 17.1%,
            76.6% 3%,
            48.4% 0%,
            44.6% 4.7%,
            54.5% 25.3%,
            59.8% 49%,
            55.2% 57.8%,
            44.4% 57.2%,
            27.8% 47.9%,
            35.1% 81.5%,
            0% 97.7%,
            39.2% 100%,
            35.2% 81.4%,
            97.2% 52.8%,
            63.1% 29.5%
          );
        " />
    </div>

    <header class="bg-gray-900">
      <nav class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8" aria-label="Global">
        <a href="#" class="-m-1.5 p-1.5" @click.prevent="router.visit('/')">
          <span class="sr-only">Imbituba Conecta</span>
          <svg width="61" height="55" viewBox="0 0 61 55" fill="none" xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink">
            <rect width="61" height="55" fill="url(#pattern0_32_6)" />
            <defs>
              <pattern id="pattern0_32_6" patternContentUnits="objectBoundingBox" width="1" height="1">
                <use xlink:href="#image0_32_6" transform="matrix(0.00308781 0 0 0.00342466 -0.00176847 0)" />
              </pattern>
              <image id="image0_32_6" width="325" height="292" preserveAspectRatio="none"
                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAUUAAAEkCAYAAAC43COiAAAFFmlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIgogICAgeG1sbnM6cGhvdG9zaG9wPSJodHRwOi8vbnMuYWRvYmUuY29tL3Bob3Rvc2hvcC8xLjAvIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgeG1wOkNyZWF0ZURhdGU9IjIwMjUtMTItMDNUMTk6NDk6MTAtMDMwMCIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjUtMTItMDNUMTk6NTc6NDktMDM6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjUtMTItMDNUMTk6NTc6NDktMDM6MDAiCiAgIHBob3Rvc2hvcDpEYXRlQ3JlYXRlZD0iMjAyNS0xMi0wM1QxOTo0OToxMC0wMzAwIgogICBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIgogICBwaG90b3Nob3A6SUNDUHJvZmlsZT0ic1JHQiBJRUM2MTk2Ni0yLjEiCiAgIGV4aWY6UGl4ZWxYRGltZW5zaW9uPSIzMjUiCiAgIGV4aWY6UGl4ZWxZRGlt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" />
            </defs>
          </svg>
        </a>
        <div class="flex lg:hidden">
          <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-400"
            @click="mobileMenuOpen = true">
            <span class="sr-only">Open main menu</span>
            <Bars3Icon class="size-6" aria-hidden="true" />
          </button>
        </div>
        <div class="hidden lg:flex lg:gap-x-12">
          <a v-for="item in navigation" :key="item.name" :href="item.href"
            @click.prevent="item.name === 'Eventos' ? router.visit('/eventos') : item.name === 'Imbituba Conecta' ? router.visit('/') : null"
            class="text-sm/6 font-semibold text-white cursor-pointer">
            {{ item.name }}
          </a>
          <a href="#" class="text-sm/6 font-semibold text-white">Log in <span aria-hidden="true">&rarr;</span></a>
        </div>
      </nav>
      <Dialog class="lg:hidden" @close="mobileMenuOpen = false" :open="mobileMenuOpen">
        <div class="fixed inset-0 z-50"></div>
        <DialogPanel
          class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
          <div class="flex items-center justify-between">
            <a href="#" class="-m-1.5 p-1.5" @click.prevent="router.visit('/')">
              <span class="sr-only">Imbituba Conecta</span>
              <img class="h-8 w-auto"
                src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="" />
            </a>
            <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-400" @click="mobileMenuOpen = false">
              <span class="sr-only">Close menu</span>
              <XMarkIcon class="size-6" aria-hidden="true" />
            </button>
          </div>
          <div class="mt-6 flow-root">
            <div class="-my-6 divide-y divide-white/10">
              <div class="space-y-2 py-6">
                <a v-for="item in navigation" :key="item.name" :href="item.href"
                  @click.prevent="item.name === 'Eventos' ? router.visit('/eventos') : item.name === 'Imbituba Conecta' ? router.visit('/') : null"
                  class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5 cursor-pointer">
                  {{ item.name }}
                </a>
              </div>
              <div class="py-6">
                <a href="#"
                  class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Log
                  in</a>
              </div>
            </div>
          </div>
        </DialogPanel>
      </Dialog>
    </header>

    <main class="isolate">

      <div class="relative isolate -z-10">

        <svg
          class="absolute inset-x-0 top-0 -z-10 h-[64rem] w-full [mask-image:radial-gradient(32rem_32rem_at_center,white,transparent)] stroke-white/10"
          aria-hidden="true">
          <defs>
            <pattern id="1f932ae7-37de-4c0a-a8b0-a6e3b4d44b84" width="200" height="200" x="50%" y="-1"
              patternUnits="userSpaceOnUse">
              <path d="M.5 200V.5H200" fill="none" />
            </pattern>
          </defs>
          <svg x="50%" y="-1" class="overflow-visible fill-gray-800">
            <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z"
              stroke-width="0" />
          </svg>
          <rect width="100%" height="100%" stroke-width="0" fill="url(#1f932ae7-37de-4c0a-a6b0-a6e3b4d44b84)" />
        </svg>
        <div
          class="absolute top-0 right-0 left-1/2 -z-10 -ml-24 transform-gpu overflow-hidden blur-3xl lg:ml-24 xl:ml-48"
          aria-hidden="true">
          <div class="aspect-[801/1036] w-[50.0625rem] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30" style="
              clip-path: polygon(
                63.1% 29.5%,
                100% 17.1%,
                76.6% 3%,
                48.4% 0%,
                44.6% 4.7%,
                54.5% 25.3%,
                59.8% 49%,
                55.2% 57.8%,
                44.4% 57.2%,
                27.8% 47.9%,
                35.1% 81.5%,
                0% 97.7%,
                39.2% 100%,
                35.2% 81.4%,
                97.2% 52.8%,
                63.1% 29.5%
              );
            " />
        </div>
        <div class="overflow-hidden">
          <div class="mx-auto max-w-7xl px-6 pt-36 pb-32 sm:pt-60 lg:px-8 lg:pt-32">
            <div class="mx-auto max-w-2xl gap-x-14 lg:mx-0 lg:flex lg:max-w-none lg:items-center">
              <div class="relative w-full lg:max-w-xl lg:shrink-0 xl:max-w-2xl">
                <h1 class="text-5xl font-semibold tracking-tight text-pretty text-white sm:text-7xl">Eventos</h1>
                <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:max-w-md sm:text-xl/8 lg:max-w-none">
                  Acompanhe a agenda de encontros, workshops e iniciativas que impulsionam o nosso ecossistema.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="py-24 sm:py-32 relative overflow-hidden">

        <svg
          class="absolute inset-0 -z-10 h-full w-full opacity-60 [mask-image:radial-gradient(40rem_40rem_at_center,white,transparent)] stroke-white/10 pointer-events-none"
          aria-hidden="true">
          <defs>
            <pattern id="eventos-geo-1" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
              <path d="M.5 200V.5H200" fill="none" />
            </pattern>
          </defs>
          <svg x="50%" y="-1" class="overflow-visible fill-gray-800">
            <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z"
              stroke-width="0" />
          </svg>
          <rect width="100%" height="100%" stroke-width="0" fill="url(#eventos-geo-1)" />
        </svg>
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-16 max-w-7xl mx-auto">
            <div class="w-full lg:max-w-lg lg:flex-auto flex flex-col justify-center">
              <div
                class="text-white text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-tight drop-shadow-lg mb-6">
                Evento próximo</div>
              <p class="mt-2 text-2xl sm:text-3xl font-semibold text-indigo-300 drop-shadow">O último evento oficial do
                Ecossistema de Inovação de Imbituba para quem quer ampliar repertório sobre inovação e fazer muito
                networking.</p>
              <div class="mt-8 flex items-center gap-2 group cursor-pointer w-fit">
                <span class="text-lg font-semibold text-indigo-300">Clique na imagem e saiba mais</span>
                <svg class="w-7 h-7 text-indigo-300" fill="none" stroke="currentColor" stroke-width="3"
                  viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-4-4 4 4-4 4" />
                </svg>
              </div>
            </div>
            <div class="w-full lg:max-w-xl lg:flex-auto flex justify-center lg:justify-end items-center">
              <a href="/eventos/conecta-talk" class="w-full">
                <img src="/img/eventos/008.png" alt="Imagem de evento"
                  class="w-full rounded-2xl object-cover outline outline-1 -outline-offset-1 outline-white/10 lg:h-[40rem] lg:aspect-auto transition-transform duration-300 hover:scale-105 cursor-pointer" />
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="py-24 sm:py-32 relative overflow-hidden">

        <svg
          class="absolute inset-0 -z-10 h-full w-full opacity-60 [mask-image:radial-gradient(40rem_40rem_at_center,white,transparent)] stroke-white/10 pointer-events-none"
          aria-hidden="true">
          <defs>
            <pattern id="eventos-geo-2" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
              <path d="M.5 200V.5H200" fill="none" />
            </pattern>
          </defs>
          <svg x="50%" y="-1" class="overflow-visible fill-gray-800">
            <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z"
              stroke-width="0" />
          </svg>
          <rect width="100%" height="100%" stroke-width="0" fill="url(#eventos-geo-2)" />
        </svg>
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
          <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-balance text-4xl font-semibold tracking-tight text-white sm:text-5xl">Eventos Anteriores
            </h2>
            <p class="mt-2 text-lg/8 text-gray-300">Acompanhe como foram os últimos eventos</p>
          </div>
          <div class="mx-auto mt-16 flex flex-row items-start justify-center gap-12 max-w-4xl">
            <article v-for="post in posts.slice(0, 2)" :key="post.id"
              class="flex flex-col items-center justify-between w-full max-w-md">
              <div class="relative w-full flex justify-center group cursor-pointer" @click="post.id === 1 ? router.visit('/eventos/tech-week') : post.id === 2 ? router.visit('/eventos/startup-garage') : null">
                <img :src="post.imageUrl" alt=""
                  class="w-full h-64 sm:h-72 md:h-80 lg:h-96 rounded-2xl bg-gray-800 object-cover outline outline-1 -outline-offset-1 outline-white/10 transition-transform duration-300 group-hover:scale-105 cursor-pointer" />
                <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-white/10"></div>
              </div>
              <div class="flex max-w-xl grow flex-col justify-between items-center text-center">
                <div class="mt-8 flex items-center gap-x-4 text-xs justify-center">
                  <time :datetime="post.datetime"
                    class="relative z-10 rounded-full bg-gray-800/60 px-3 py-1.5 font-medium text-gray-300 hover:bg-gray-800">{{
                    post.date }}</time>
                </div>
                <div class="group relative grow">
                  <h3 class="mt-3 text-lg/6 font-semibold text-white group-hover:text-gray-300 cursor-pointer" @click="post.id === 1 ? router.visit('/eventos/tech-week') : post.id === 2 ? router.visit('/eventos/startup-garage') : null">
                    <span class="absolute inset-0"></span>
                    {{ post.title }}
                  </h3>
                  <p class="mt-5 text-sm/6 text-gray-400">{{ post.description }}</p>
                </div>
                <div class="relative mt-8 flex items-center gap-x-4 justify-center">
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>

    </main>
  </div>
</template>

