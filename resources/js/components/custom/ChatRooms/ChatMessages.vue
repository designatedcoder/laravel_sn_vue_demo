<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { Card, CardContent, CardTitle } from '@/components/ui/card';
    import { humanTime } from '@/composables/useHumanTime';
    import { profiles } from '@/routes';
    import { MessageType } from '@/types/social';
    import { Link } from '@inertiajs/vue3';

    defineProps<{
        message: MessageType,
        authId: number,
    }>()
</script>

<template>
    <Card
        class="gap-1 mx-6 my-4 p-4"
        :class="message.user.id != authId ? 'bg-blue-200 text-blue-800 ' : 'bg-green-400 text-green-800 '"
    >
        <CardTitle
            class="flex items-center justify-between"
            :class="message.user.id != authId ? 'flex-row-reverse' : ''"
        >
            <Link
                :href="profiles(message.user.username)"
                class="flex items-center space-x-1"
            >
                <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                    <AvatarImage
                        :src="message.user.avatar"
                        :alt="message.user.username"
                    />
                </Avatar>

                <div class="hover:underline">@{{ message.user.username }}</div>
            </Link>
            <span>{{ humanTime(message.created_at) }}</span>
        </CardTitle>
        <CardContent
            class="px-0"
            :class="message.user.id != authId ? 'text-end' : ''"
        >
            {{ message.body }}
        </CardContent>
    </Card>
</template>
