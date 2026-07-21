<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'User Profile',
                    href: '#',
                },
            ],
        },
    });

    type UserType = {
        id: number,
        avatar: string,
        username: string,
    }

    defineProps<{
        profile: UserType,
    }>()
</script>

<template>
    <Head title="User Profile" />

    {{ profile }}
</template>
