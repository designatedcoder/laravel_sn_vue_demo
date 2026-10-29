<script setup lang="ts">
    import ChatForm from '@/components/custom/ChatRooms/ChatForm.vue';
    import ChatMessages from '@/components/custom/ChatRooms/ChatMessages.vue';
    import ChatUsers from '@/components/custom/ChatRooms/ChatUsers.vue';
    import { Card, CardContent, CardTitle } from '@/components/ui/card';
    import { RoomType } from '@/types/social';
    import { Head, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Chat Room',
                    href: '#',
                }
            ]
        }
    })

    defineProps<{
        room: RoomType,
    }>()

    const page = usePage()
    const auth = computed(() => page.props.auth.user)
</script>

<template>
    <Head :title="room.name + ' Room'" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
        <Card class="p-6 h-full">
            <CardTitle>
                <div class="flex items-center justify-between">
                    <p>{{ room.name }}</p>
                    <p>Current Chatters: 12</p>
                </div>
            </CardTitle>
            <CardContent class="flex space-x-6 px-0">
                <!-- CHAT USERS-->
                <ChatUsers />
                <!-- CHAT USERS-->

                <!-- CHAT MESSAGES & FORM-->
                <Card class="border gap-0 py-0 w-2/3">
                    <CardContent class="px-0 h-104 max-h-104 overflow-y-auto">
                        <p
                            class="text-center py-2"
                            v-if="room.messages.length <= 0"
                        >
                            Be the first...
                        </p>
                        <!-- CHAT MESSAGES -->
                        <ChatMessages
                            v-for="(message, index) in room.messages"
                            :key="index"
                            :message
                            :authId="auth.id"
                        />
                        <!-- CHAT MESSAGES -->

                        <div ref="bottom"></div>
                    </CardContent>

                    <div class="flex border-t px-4 py-2">
                        <!-- CHAT FORM-->
                        <ChatForm
                            :room
                            :username="auth.username"
                        />
                        <!-- CHAT FORM-->
                    </div>
                </Card>
                <!-- CHAT MESSAGES & FORM-->
            </CardContent>
        </Card>
    </div>
</template>
