<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { Card, CardContent } from '@/components/ui/card';
    import { profiles } from '@/routes';
    import { MemberType } from '@/types/social';
    import { Head, InfiniteScroll, Link } from '@inertiajs/vue3';
    import { Handshake } from '@lucide/vue';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Members',
                    href: '#',
                },
            ],
        },
    });

    defineProps<{
        members: MemberType,
    }>()
</script>

<template>
    <Head title="Members" />

    <h3
        class="text-center font-semibold text-lg text-gray-800 leading-tight mt-5"
        v-if="members.data.length < 0"
    >
        You're the first user.
    </h3>

    <InfiniteScroll
        data="members"
        items-element="#card"
        v-else
    >
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
            <div
                id="card"
                class="grid auto-rows-min gap-4 md:grid-cols-3"
            >
                <Card
                    class="hover:bg-gray-100"
                    v-for="(member, index) in members.data"
                    :key="index"
                >
                    <CardContent>
                        <Link
                            :href="profiles(member.username)"
                            class="flex justify-between items-center"
                        >
                        <div class="flex items-center space-x-3">
                            <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                <AvatarImage
                                    :src="member.avatar"
                                    :alt="member.username"
                                />
                            </Avatar>
                            <p class="overflow-hidden">{{ member.username }}</p>
                        </div>
                        <p
                            class="overflow-hidden"
                            v-if="member.is_friends_with"
                        >
                            <Handshake class="text-green-500" />
                        </p>
                        </Link>
                    </CardContent>
                </Card>
            </div>
        </div>

        <template #loading>Loading more users...</template>
    </InfiniteScroll>
</template>
