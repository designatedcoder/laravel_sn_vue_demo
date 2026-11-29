<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { profiles } from '@/routes';
    import { UserType } from '@/types/social';
    import { Link } from '@inertiajs/vue3';

    defineProps<{
        user: UserType
    }>()
</script>

<template>
    <Link
        :href="profiles(user.username)"
        class="flex items-center space-x-3 p-4 w-full border border-y"
    >
        <Avatar class="h-8 w-8 overflow-hidden rounded-full">
            <AvatarImage
                :src="user.avatar"
                :alt="user.username"
            />
        </Avatar>
        <p class="overflow-hidden">@{{ user.username }}</p>
    </Link>
</template>
