<script setup lang="ts">
    import { Head, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Dashboard',
                    href: '#',
                },
            ],
        },
    });

    const page = usePage()
    const auth = computed(() => page.props.auth.user)
</script>

<template>
    <Head title="Dashboard" />

    {{ auth }}
</template>
