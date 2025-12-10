<script setup lang="ts">
import { Dialog, DialogPanel } from '@headlessui/vue';
import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline';
import { Head } from '@inertiajs/vue3';
import { defineComponent, h, ref } from 'vue';

import { router } from '@inertiajs/vue3';
const navigation = [
    { name: 'Imbituba Conecta', href: '#' },
    { name: 'Eventos', href: '/eventos' },
    { name: 'Mentoria', href: '#' },
    { name: 'Calendário', href: '#' },
];
const stats = [
    { label: 'Impactados na Academia de Inovação 33,3% começous a empreender e 88,9% possuem desejo de empreender', value: 'Mais de 100 Alunos ' },
    { label: 'Academia de Inovação', value: '16 Modelos de Negócios Gerados' },
    { label: 'Academia de Inovação', value: '20 Parceiros do Comércio e Instituições Locais Engajadas' },
    { label: 'Academia de Inovação', value: 'Bolsas de estudos e +R$1000 em premiações' },
    { label: 'Startup Weekend Imbituba', value: '52 participantes inscritos' },
    { label: 'Startup Weekend Imbituba', value: '+30 Patrocinadores e Apoiadores' },
    { label: 'Startup Weekend Imbituba', value: '+30 mil pessoas alcançadas nas redes sociais' },
    { label: 'Startup Weekend Imbituba', value: 'Case de Startup X1 Valendo' },
];
const values = [
    {
        name: 'Be world-class',
        description:
            'Aut illo quae. Ut et harum ea animi natus. Culpa maiores et sed sint et magnam exercitationem quia. Ullam voluptas nihil vitae dicta molestiae et. Aliquid velit porro vero.',
    },
    {
        name: 'Share everything you know',
        description:
            'Mollitia delectus a omnis. Quae velit aliquid. Qui nulla maxime adipisci illo id molestiae. Cumque cum ut minus rerum architecto magnam consequatur. Quia quaerat minima.',
    },
    {
        name: 'Always learning',
        description:
            'Aut repellendus et officiis dolor possimus. Deserunt velit quasi sunt fuga error labore quia ipsum. Commodi autem voluptatem nam. Quos voluptatem totam.',
    },
    {
        name: 'Be supportive',
        description:
            'Magnam provident veritatis odit. Vitae eligendi repellat non. Eum fugit impedit veritatis ducimus. Non qui aspernatur laudantium modi. Praesentium rerum error deserunt harum.',
    },
    {
        name: 'Take responsibility',
        description:
            'Sit minus expedita quam in ullam molestiae dignissimos in harum. Tenetur dolorem iure. Non nesciunt dolorem veniam necessitatibus laboriosam voluptas perspiciatis error.',
    },
    {
        name: 'Enjoy downtime',
        description:
            'Ipsa in earum deserunt aut. Quos minus aut animi et soluta. Ipsum dicta ut quia eius. Possimus reprehenderit iste aspernatur ut est velit consequatur distinctio.',
    },
];
const team = [
    {
        name: 'Michael Foster',
        role: 'Co-Founder / CTO',
        imageUrl:
            'https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Dries Vincent',
        role: 'Business Relations',
        imageUrl:
            'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Lindsay Walton',
        role: 'Front-end Developer',
        imageUrl:
            'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Courtney Henry',
        role: 'Designer',
        imageUrl:
            'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Tom Cook',
        role: 'Director of Product',
        imageUrl:
            'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Whitney Francis',
        role: 'Copywriter',
        imageUrl:
            'https://images.unsplash.com/photo-1517365830460-955ce3ccd263?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Leonard Krasner',
        role: 'Senior Designer',
        imageUrl:
            'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Floyd Miles',
        role: 'Principal Designer',
        imageUrl:
            'https://images.unsplash.com/photo-1463453091185-61582044d556?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Emily Selman',
        role: 'VP, User Experience',
        imageUrl:
            'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Kristin Watson',
        role: 'VP, Human Resources',
        imageUrl:
            'https://images.unsplash.com/photo-1500917293891-ef795e70e1f6?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
        name: 'Emma Dorsey',
        role: 'Senior Developer',
        imageUrl:
            'https://images.unsplash.com/photo-1505840717430-882ce147ef2d?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
    {
<<<<<<< Updated upstream
        name: 'Alicia Bell',
        role: 'Junior Copywriter',
        imageUrl:
            'https://images.unsplash.com/photo-1509783236416-c9ad59bae472?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80',
    },
=======
        name: 'Marlei Goldmeyer',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/marlei.webp', import.meta.url).href,    },

    {
        name: 'Paulo Sergio Martins',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/sergio.webp', import.meta.url).href,    },

    {
        name: 'Wanessa Pacheco',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/vanessa.webp', import.meta.url).href,    },
    {
        name: 'Rodrigo Reis',
        role: 'Gestão',
        imageUrl: '',    },
    {
        name: 'Alex Torquato',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/alex.webp', import.meta.url).href,    },
    {
        name: 'Jackson José Loro',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/jackson.webp', import.meta.url).href,    },
    {
        name: 'Amanda Matos',
        role: 'Gestão',
        imageUrl: new URL('../../css/img/GrupoGestao/amanda.webp', import.meta.url).href,    },

>>>>>>> Stashed changes
];
const blogPosts = [
    {
        id: 1,
        title: 'O último evento oficial do Ecossistema de Inovação de Imbituba para quem quer ampliar repertório sobre inovação e fazer muito networking!',
        href: '#',
        imageUrl: new URL('../../css/img/Eventos/008.png', import.meta.url).href,
        date: '07 de Dezembro, 2025',
        datetime: '2025-12-07',
    },
    {
        id: 2,
        title: 'Se você é apaixonado por inovação e quer transformar uma ideia em um negócio real, o Startup Weekend Imbituba é para você!',
        href: '#',
        imageUrl: new URL('../../css/img/Eventos/009.png', import.meta.url).href,
        date: '01, 02 e 03 de Agosto, 2025',
        datetime: '2025-08-01',
    },
    {
        id: 3,
        title: 'Um programa de educação empreendedora do Sebrae em parceria com a Uniasselvi, feito para você que quer transformar conhecimento em ação e dar o primeiro passo no universo das startups.',
        href: '#',
        imageUrl: new URL('../../css/img/Eventos/007.webp', import.meta.url).href,
        date: '23 de Setembro, 2025',
        datetime: '2025-09-23',
    },
];
const footerNavigation = {
    main: [
        { name: 'About', href: '#' },
        { name: 'Blog', href: '#' },
        { name: 'Jobs', href: '#' },
        { name: 'Press', href: '#' },
        { name: 'Accessibility', href: '#' },
        { name: 'Partners', href: '#' },
    ],
    social: [
        {
            name: 'Facebook',
            href: 'https://www.facebook.com/p/Imbituba-Conecta-61559737137600/',
            icon: defineComponent({
                render: () =>
                    h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
                        h('path', {
                            'fill-rule': 'evenodd',
                            d: 'M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z',
                            'clip-rule': 'evenodd',
                        }),
                    ]),
            }),
        },
        {
            name: 'Instagram',
            href: 'https://www.instagram.com/imbitubaconecta/',
            icon: defineComponent({
                render: () =>
                    h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
                        h('path', {
                            'fill-rule': 'evenodd',
                            d: 'M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z',
                            'clip-rule': 'evenodd',
                        }),
                    ]),
            }),
        },
        // {
        //     name: 'X',
        //     href: '#',
        //     icon: defineComponent({
        //         render: () =>
        //             h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
        //                 h('path', {
        //                     d: 'M13.6823 10.6218L20.2391 3H18.6854L12.9921 9.61788L8.44486 3H3.2002L10.0765 13.0074L3.2002 21H4.75404L10.7663 14.0113L15.5685 21H20.8131L13.6819 10.6218H13.6823ZM11.5541 13.0956L10.8574 12.0991L5.31391 4.16971H7.70053L12.1742 10.5689L12.8709 11.5655L18.6861 19.8835H16.2995L11.5541 13.096V13.0956Z',
        //                 }),
        //             ]),
        //     }),
        // },
        // {
        //     name: 'GitHub',
        //     href: '#',
        //     icon: defineComponent({
        //         render: () =>
        //             h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
        //                 h('path', {
        //                     'fill-rule': 'evenodd',
        //                     d: 'M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z',
        //                     'clip-rule': 'evenodd',
        //                 }),
        //             ]),
        //     }),
        // },
        // {
        //     name: 'YouTube',
        //     href: '#',
        //     icon: defineComponent({
        //         render: () =>
        //             h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
        //                 h('path', {
        //                     'fill-rule': 'evenodd',
        //                     d: 'M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z',
        //                     'clip-rule': 'evenodd',
        //                 }),
        //             ]),
        //     }),
        // },
    ],
};

const mobileMenuOpen = ref(false);
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="bg-gray-900">
        <!-- Header -->
        <header class="bg-gray-900">
            <nav class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8" aria-label="Global">
                <a href="#" class="-m-1.5 p-1.5">
                    <span class="sr-only">Your Company</span>
                    <svg width="61" height="55" viewBox="0 0 61 55" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect width="61" height="55" fill="url(#pattern0_32_6)"/>
                        <defs>
                            <pattern id="pattern0_32_6" patternContentUnits="objectBoundingBox" width="1" height="1">
                                <use xlink:href="#image0_32_6" transform="matrix(0.00308781 0 0 0.00342466 -0.00176847 0)"/>
                            </pattern>
                            <image id="image0_32_6" width="325" height="292" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAUUAAAEkCAYAAAC43COiAAAFFmlUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIgogICAgeG1sbnM6cGhvdG9zaG9wPSJodHRwOi8vbnMuYWRvYmUuY29tL3Bob3Rvc2hvcC8xLjAvIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgeG1wOkNyZWF0ZURhdGU9IjIwMjUtMTItMDNUMTk6NDk6MTAtMDMwMCIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjUtMTItMDNUMTk6NTc6NDktMDM6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjUtMTItMDNUMTk6NTc6NDktMDM6MDAiCiAgIHBob3Rvc2hvcDpEYXRlQ3JlYXRlZD0iMjAyNS0xMi0wM1QxOTo0OToxMC0wMzAwIgogICBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIgogICBwaG90b3Nob3A6SUNDUHJvZmlsZT0ic1JHQiBJRUM2MTk2Ni0yLjEiCiAgIGV4aWY6UGl4ZWxYRGltZW5zaW9uPSIzMjUiCiAgIGV4aWY6UGl4ZWxZRGlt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"/>
                        </defs>
                    </svg>

                </a>
                <div class="flex lg:hidden">
                    <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-400" @click="mobileMenuOpen = true">
                        <span class="sr-only">Open main menu</span>
                        <Bars3Icon class="size-6" aria-hidden="true" />
                    </button>
                </div>
                <div class="hidden lg:flex lg:gap-x-12">
                    <a v-for="item in navigation" :key="item.name"
                       :href="item.href"
                       @click.prevent="item.name === 'Eventos' ? router.visit('/eventos') : null"
                       class="text-sm/6 font-semibold text-white cursor-pointer">
                        {{ item.name }}
                    </a>
                    <a href="#" class="text-sm/6 font-semibold text-white">Log in <span aria-hidden="true">&rarr;</span></a>
                </div>
            </nav>
            <Dialog class="lg:hidden" @close="mobileMenuOpen = false" :open="mobileMenuOpen">
                <div class="fixed inset-0 z-50"></div>
                <DialogPanel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                    <div class="flex items-center justify-between">
                        <a href="#" class="-m-1.5 p-1.5">
                            <span class="sr-only">Your Company</span>
                            <img class="h-8 w-auto" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="" />
                        </a>
                        <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-400" @click="mobileMenuOpen = false">
                            <span class="sr-only">Close menu</span>
                            <XMarkIcon class="size-6" aria-hidden="true" />
                        </button>
                    </div>
                    <div class="mt-6 flow-root">
                        <div class="-my-6 divide-y divide-white/10">
                            <div class="space-y-2 py-6">
                                <a v-for="item in navigation" :key="item.name"
                                   :href="item.href"
                                   @click.prevent="item.name === 'Eventos' ? router.visit('/eventos') : null"
                                   class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5 cursor-pointer">
                                    {{ item.name }}
                                </a>
                            </div>
                            <div class="py-6">
                                <a href="#" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Log in</a>
                            </div>
                        </div>
                    </div>
                </DialogPanel>
            </Dialog>
        </header>

        <main class="isolate">
            <!-- Hero section -->
            <div class="relative isolate -z-10">
                <svg
                    class="absolute inset-x-0 top-0 -z-10 h-[64rem] w-full [mask-image:radial-gradient(32rem_32rem_at_center,white,transparent)] stroke-white/10"
                    aria-hidden="true"
                >
                    <defs>
                        <pattern id="1f932ae7-37de-4c0a-a8b0-a6e3b4d44b84" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
                            <path d="M.5 200V.5H200" fill="none" />
                        </pattern>
                    </defs>
                    <svg x="50%" y="-1" class="overflow-visible fill-gray-800">
                        <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z" stroke-width="0" />
                    </svg>
                    <rect width="100%" height="100%" stroke-width="0" fill="url(#1f932ae7-37de-4c0a-a8b0-a6e3b4d44b84)" />
                </svg>
                <div class="absolute top-0 right-0 left-1/2 -z-10 -ml-24 transform-gpu overflow-hidden blur-3xl lg:ml-24 xl:ml-48" aria-hidden="true">
                    <div
                        class="aspect-[801/1036] w-[50.0625rem] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30"
                        style="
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
                        "
                    />
                </div>
                <div class="overflow-hidden">
                    <div class="mx-auto max-w-7xl px-6 pt-36 pb-32 sm:pt-60 lg:px-8 lg:pt-32">
                        <div class="mx-auto max-w-2xl gap-x-14 lg:mx-0 lg:flex lg:max-w-none lg:items-center">
                            <div class="relative w-full lg:max-w-xl lg:shrink-0 xl:max-w-2xl">
                                <h1 class="text-5xl font-semibold tracking-tight text-pretty text-white sm:text-7xl">Ecossistema Imbituba Conecta</h1>
                                <p class="mt-8 text-lg font-medium text-pretty text-gray-400 sm:max-w-md sm:text-xl/8 lg:max-w-none">
                                    O Ecossistema de Inovação de Imbituba reúne o setor privado, público, instituições de ensino e lideranças da
                                    comunidade, com o objetivo de potencializar a inovação no município.
                                </p>
                            </div>
                            <div class="mt-14 flex justify-end gap-8 sm:-mt-44 sm:justify-start sm:pl-20 lg:mt-0 lg:pl-0">
                                <div class="ml-auto w-44 flex-none space-y-8 pt-32 sm:ml-0 sm:pt-80 lg:order-last lg:pt-36 xl:order-none xl:pt-80">
                                    <div class="relative">
                                        <img
                                            src="../../css/img/005.webp"
                                            alt=""
                                            class="aspect-[2/3] w-full rounded-xl bg-gray-700/5 object-cover shadow-lg"
                                        />

                                        <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10 ring-inset" />
                                    </div>
                                </div>
                                <div class="mr-auto w-44 flex-none space-y-8 sm:mr-0 sm:pt-52 lg:pt-36">
                                    <div class="relative">
                                        <img
                                            src="../../css/img/001.webp"
                                            alt=""
                                            class="aspect-[2/3] w-full rounded-xl bg-gray-700/5 object-cover shadow-lg"
                                        />
                                        <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10 ring-inset" />
                                    </div>
                                    <div class="relative">
                                        <img
                                            src="../../css/img/002.webp"
                                            alt=""
                                            class="aspect-[2/3] w-full rounded-xl bg-gray-700/5 object-cover shadow-lg"
                                        />
                                        <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10 ring-inset" />
                                    </div>
                                </div>
                                <div class="w-44 flex-none space-y-8 pt-32 sm:pt-0">
                                    <div class="relative">
                                        <img
                                            src="../../css/img/003.webp"
                                            alt=""
                                            class="aspect-[2/3] w-full rounded-xl bg-gray-700/5 object-cover shadow-lg"
                                        />
                                        <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10 ring-inset" />
                                    </div>
                                    <div class="relative">
                                        <img
                                            src="../../css/img/004.webp"
                                            alt=""
                                            class="aspect-[2/3] w-full rounded-xl bg-gray-700/5 object-cover shadow-lg"
                                        />
                                        <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-white/10 ring-inset" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content section -->
            <div class="mx-auto -mt-12 max-w-7xl px-6 sm:mt-0 lg:px-8 xl:-mt-8">
                <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-none">
<<<<<<< Updated upstream
                    <h2 class="text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Our mission</h2>
                    <div class="mt-6 flex flex-col gap-x-8 gap-y-20 lg:flex-row">
                        <div class="lg:w-full lg:max-w-2xl lg:flex-auto">
                            <p class="text-xl/8 text-gray-300">
                                Aliquet nec orci mattis amet quisque ullamcorper neque, nibh sem. At arcu, sit dui mi, nibh dui, diam eget aliquam.
                                Quisque id at vitae feugiat egestas ac. Diam nulla orci at in viverra scelerisque eget. Eleifend egestas fringilla
                                sapien.
                            </p>
                            <p class="mt-10 max-w-xl text-base/7 text-gray-400">
                                Faucibus commodo massa rhoncus, volutpat. Dignissim sed eget risus enim. Mattis mauris semper sed amet vitae sed
                                turpis id. Id dolor praesent donec est. Odio penatibus risus viverra tellus varius sit neque erat velit. Faucibus
                                commodo massa rhoncus, volutpat. Dignissim sed eget risus enim. Mattis mauris semper sed amet vitae sed turpis id.
                            </p>
                        </div>
                        <div class="lg:flex lg:flex-auto lg:justify-center">
                            <dl class="w-64 space-y-8 xl:w-80">
                                <div v-for="stat in stats" :key="stat.label" class="flex flex-col-reverse gap-y-4">
                                    <dt class="text-base/7 text-gray-400">{{ stat.label }}</dt>
                                    <dd class="text-5xl font-semibold tracking-tight text-white">{{ stat.value }}</dd>
                                </div>
                            </dl>
                        </div>
=======
                    <h2 class="text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Missão</h2>
                    <div class="mt-6">
                        <p class="text-xl/8 text-gray-300">
                            Desenvolver o ecossistema de inovação, conectar pessoas, empresas e organizações que acreditam na inovação e em gerar
                            integração entre os setores.
                        </p>
                        <p class="mt-10 max-w-4xl text-base/7 text-gray-400">
                            Temos a visão de se tornar um ecossistema reconhecido por soluções transformadoras, impacto sustentável e
                            colaboração.Fomentar a criação de novos negócios inovadores no município
                        </p>
                        <br>
                        <br>
                        <br>
                        <h2 class="text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Algumas das nossas ações</h2>
                        <dl class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-12 gap-y-12 sm:grid-cols-2 lg:mx-0 lg:max-w-none">
                            <div v-for="stat in stats" :key="stat.label" class="flex flex-col gap-y-3">
                                <dd class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ stat.value }}</dd>
                                <dt class="text-sm/6 text-gray-400">{{ stat.label }}</dt>
                            </div>
                        </dl>
>>>>>>> Stashed changes
                    </div>
                </div>
            </div>

            <!-- Image section -->
            <div class="mt-32 sm:mt-40 xl:mx-auto xl:max-w-7xl xl:px-8">
                <img
                    src="../../css/img/006.webp"
                    alt=""
                    class="aspect-[5/2] w-full object-cover outline outline-1 -outline-offset-1 outline-white/10 xl:rounded-3xl"
                />
            </div>

            <!-- Feature section -->
            <div class="mx-auto mt-32 max-w-7xl px-6 sm:mt-40 lg:px-8">
                <div class="mx-auto max-w-2xl lg:mx-0">
                    <h2 class="text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Junte-se a nós</h2>
                    <p class="mt-6 text-lg/8 text-gray-300">
                        Seja protagonista na construção de um futuro inovador para Imbituba. Conecte-se, colabore e transforme ideias em realidade junto com a gente.
                    </p>
                </div>
                <dl class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 text-base/7 sm:grid-cols-2 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    <div v-for="value in values" :key="value.name">
                        <dt class="font-semibold text-white">{{ value.name }}</dt>
                        <dd class="mt-1 text-gray-400">{{ value.description }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Logo cloud -->
            <div class="relative isolate -z-10 mt-32 sm:mt-48">
                <div
                    class="absolute inset-x-0 top-1/2 -z-10 flex -translate-y-1/2 justify-center overflow-hidden [mask-image:radial-gradient(50%_45%_at_50%_55%,white,transparent)]"
                >
                    <svg class="h-[40rem] w-[80rem] flex-none stroke-white/10" aria-hidden="true">
                        <defs>
                            <pattern
                                id="e9033f3e-f665-41a6-84ef-756f6778e6fe"
                                width="200"
                                height="200"
                                x="50%"
                                y="50%"
                                patternUnits="userSpaceOnUse"
                                patternTransform="translate(-100 0)"
                            >
                                <path d="M.5 200V.5H200" fill="none" />
                            </pattern>
                        </defs>
                        <svg x="50%" y="50%" class="overflow-visible fill-gray-800">
                            <path d="M-300 0h201v201h-201Z M300 200h201v201h-201Z" stroke-width="0" />
                        </svg>
                        <rect width="100%" height="100%" stroke-width="0" fill="url(#e9033f3e-f665-41a6-84ef-756f6778e6fe)" />
                    </svg>
                </div>
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <h2 class="text-center text-lg/8 font-semibold text-white">Trusted by the world’s most innovative teams</h2>
                    <div
                        class="mx-auto mt-10 grid max-w-lg grid-cols-4 items-center gap-x-8 gap-y-10 sm:max-w-xl sm:grid-cols-6 sm:gap-x-10 lg:mx-0 lg:max-w-none lg:grid-cols-5"
                    >
                        <img
                            class="col-span-2 max-h-12 w-full object-contain lg:col-span-1"
                            src="https://tailwindcss.com/plus-assets/img/logos/158x48/transistor-logo-white.svg"
                            alt="Transistor"
                            width="158"
                            height="48"
                        />

                        <img
                            class="col-span-2 max-h-12 w-full object-contain lg:col-span-1"
                            src="https://tailwindcss.com/plus-assets/img/logos/158x48/reform-logo-white.svg"
                            alt="Reform"
                            width="158"
                            height="48"
                        />

                        <img
                            class="col-span-2 max-h-12 w-full object-contain lg:col-span-1"
                            src="https://tailwindcss.com/plus-assets/img/logos/158x48/tuple-logo-white.svg"
                            alt="Tuple"
                            width="158"
                            height="48"
                        />

                        <img
                            class="col-span-2 max-h-12 w-full object-contain sm:col-start-2 lg:col-span-1"
                            src="https://tailwindcss.com/plus-assets/img/logos/158x48/savvycal-logo-white.svg"
                            alt="SavvyCal"
                            width="158"
                            height="48"
                        />

                        <img
                            class="col-span-2 col-start-2 max-h-12 w-full object-contain sm:col-start-auto lg:col-span-1"
                            src="https://tailwindcss.com/plus-assets/img/logos/158x48/statamic-logo-white.svg"
                            alt="Statamic"
                            width="158"
                            height="48"
                        />
                    </div>
                </div>
            </div>

            <!-- Team section -->
            <div class="mx-auto mt-32 max-w-7xl px-6 sm:mt-48 lg:px-8">
                <div class="mx-auto max-w-2xl lg:mx-0">
                    <h2 class="text-4xl font-semibold tracking-tight text-pretty text-white sm:text-5xl">Our team</h2>
                    <p class="mt-6 text-lg/8 text-gray-400">
                        Um grupo de voluntários, formado por líderes, empresários e investidores de diferentes setores, unidos pela paixão em fomentar a inovação e o
                        empreendedorismo em nossa cidade. Trabalhamos para conectar pessoas, apoiar novas ideias e fortalecer o ambiente de negócios local.
                    </p>
                </div>
                <ul
                    role="list"
                    class="mx-auto mt-20 grid max-w-2xl grid-cols-2 gap-x-8 gap-y-16 text-center sm:grid-cols-3 md:grid-cols-4 lg:mx-0 lg:max-w-none lg:grid-cols-5 xl:grid-cols-6"
                >
                    <li v-for="person in team" :key="person.name">
                        <img
                            v-if="person.imageUrl"
                            class="mx-auto size-24 rounded-full outline outline-1 -outline-offset-1 outline-white/10"
                            :src="person.imageUrl"
                            alt=""
                        />
                        <span v-else class="mx-auto inline-block size-24 overflow-hidden rounded-full bg-gray-800 outline outline-1 -outline-offset-1 outline-white/10">
                            <svg class="size-full text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                        <h3 class="mt-6 text-base/7 font-semibold tracking-tight text-white">{{ person.name }}</h3>
                        <p class="text-sm/6 text-gray-400">{{ person.role }}</p>
                    </li>
                </ul>
            </div>

            <!-- Blog section -->
            <div class="mx-auto mt-32 max-w-7xl px-6 sm:mt-40 lg:px-8">
                <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-none">
                    <h2 
                        @click="router.visit('/eventos')" 
                        class="cursor-pointer text-4xl font-semibold tracking-tight text-balance text-white transition-colors duration-300 hover:text-gray-300 sm:text-5xl"
                    >
                        Eventos
                    </h2>
                    <p class="mt-2 text-lg/8 text-gray-400">Acompanhe a agenda de encontros, workshops e iniciativas que impulsionam o nosso ecossistema.</p>
                </div>
                <div class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    <article
                        v-for="post in blogPosts"
                        :key="post.id"
                        @click="router.visit(post.id === 1 ? '/eventos/conecta-talk' : post.id === 2 ? '/eventos/tech-week' : '/eventos/startup-garage')"
                        class="group relative isolate flex cursor-pointer flex-col justify-end overflow-hidden rounded-2xl bg-gray-800 px-8 pt-80 pb-8 transition-all duration-300 hover:scale-105 hover:bg-gray-700 sm:pt-48 lg:pt-80"
                    >
                        <img :src="post.imageUrl" alt="" class="absolute inset-0 -z-10 size-full object-cover" />
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/80 via-black/40 transition-all duration-300 group-hover:from-black/70 group-hover:via-black/30" />
                        <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-white/10 ring-inset transition-all duration-300 group-hover:ring-white/20" />

                        <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm/6 text-gray-300">
                            <time :datetime="post.datetime" class="mr-8">{{ post.date }}</time>
                            <div class="-ml-4 flex items-center gap-x-4">
                                <svg viewBox="0 0 2 2" class="-ml-0.5 size-0.5 flex-none fill-gray-300/50">
                                    <circle cx="1" cy="1" r="1" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="mt-3 text-lg/6 font-semibold text-white">
                            <a :href="post.href">
                                <span class="absolute inset-0" />
                                {{ post.title }}
                            </a>
                        </h3>
                    </article>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="mt-16 sm:mt-32">
            <div class="mx-auto max-w-7xl overflow-hidden px-6 py-20 sm:py-24 lg:px-8">
                <nav class="-mb-6 flex flex-wrap justify-center gap-x-12 gap-y-3 text-sm/6" aria-label="Footer">
                    <a v-for="item in footerNavigation.main" :key="item.name" :href="item.href" class="text-gray-400 hover:text-white">{{
                        item.name
                    }}</a>
                </nav>
                <div class="mt-16 flex justify-center gap-x-10">
                    <a v-for="item in footerNavigation.social" :key="item.name" :href="item.href" class="text-gray-400 hover:text-white">
                        <span class="sr-only">{{ item.name }}</span>
                        <component :is="item.icon" class="size-6" aria-hidden="true" />
                    </a>
                </div>
                <p class="mt-10 text-center text-sm/6 text-gray-400">&copy; 2025 Imbituba Conecta, Inc. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>