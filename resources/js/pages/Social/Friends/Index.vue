<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { Card, CardContent } from '@/components/ui/card';
    import { profiles } from '@/routes';
    import { UserType } from '@/types/social';
    import { Head, Link } from '@inertiajs/vue3';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Friends',
                    href: '#',
                },
            ],
        },
    });

    defineProps<{
        friends: UserType[],
        suggestions: UserType[],
    }>()
</script>

<template>
    <Head title="Friends" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
        <div class="flex flex-col space-y-4">
            <span class="text-lg underline">Suggestions:</span>
            <template v-if="suggestions.length <= 0">
                <h3 class="text-center font-semibold text-lg text-gray-800 leading-tight mt-5">
                    You're the first user.
                </h3>
            </template>
            <template v-else>
                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <Card
                        class="hover:bg-gray-100"
                        v-for="(suggestion, index) in suggestions"
                        :key="index"
                    >
                        <CardContent>
                            <Link
                                :href="profiles(suggestion.username)"
                                class="flex space-x-3"
                            >
                            <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                <AvatarImage
                                    :src="suggestion.avatar"
                                    :alt="suggestion.username"
                                />
                            </Avatar>
                            <p class="overflow-hidden">@{{ suggestion.username }} </p>
                            </Link>
                        </CardContent>
                    </Card>
                </div>
            </template>
        </div>

        <div class="flex flex-col space-y-4">
            <span class="text-lg underline">Friends:</span>
            <template v-if="friends.length <=0">
                <h3
                    class="text-center font-semibold text-lg text-gray-800 leading-tight mt-5"
                >
                    You have no friends yet.
                </h3>
            </template>
            <template v-else>
                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <Card
                        class="hover:bg-gray-100"
                        v-for="(friend, index) in friends"
                        :key="index"
                    >
                        <CardContent>
                            <Link :href="profiles(friend.username)" class="flex space-x-3">
                            <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                <AvatarImage
                                    :src="friend.avatar"
                                    :alt="friend.username"
                                />
                            </Avatar>
                            <p class="overflow-hidden">@{{ friend.username }}</p>
                            </Link>
                        </CardContent>
                    </Card>
                </div>
            </template>
        </div>
    </div>
</template>
