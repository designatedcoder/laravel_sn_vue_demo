<script setup lang="ts">
    import ChatForm from '@/components/custom/ChatRooms/ChatForm.vue';
    import ChatMessages from '@/components/custom/ChatRooms/ChatMessages.vue';
    import ChatUsers from '@/components/custom/ChatRooms/ChatUsers.vue';
    import { Card, CardContent, CardTitle } from '@/components/ui/card';
    import { update } from '@/routes/profile';
    import { MessageType, RoomType, UserType } from '@/types/social';
    import { Head, useForm, usePage } from '@inertiajs/vue3';
    import { useEchoPresence } from '@laravel/echo-vue';
    import { computed, nextTick, onMounted, onUnmounted, ref, useTemplateRef, watch } from 'vue';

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

    const props = defineProps<{
        room: RoomType,
    }>()

    const page = usePage()
    const auth = computed(() => page.props.auth.user)

    const bottom = useTemplateRef<HTMLDivElement>('bottom')
    const newMessages = ref(props.room.messages)
    const activeUsers = ref<UserType[]>([])
    const activeCount = ref(0)

    onMounted(() => {
        scrollToBottom()
    })

    onUnmounted(() => {
        activeCount.value --
        form.active_count = activeCount.value
        updateActiveCount()
    })

    const form = useForm({
        active_count: activeCount.value
    })

    const updateActiveCount = () => {
        form.submit(update(props.room.slug))
    };

    const scrollToBottom = () => {
        bottom.value?.scrollIntoView({
            behavior: 'smooth',
            block: 'end',
        })
    };

    useEchoPresence(
        `chat.${props.room.id}`,
        "NewChatEvent",
        (e: { message: MessageType }) => {
            // console.log(e)
            const newMessage = e.message
            newMessages.value.push(newMessage)
            scrollToBottom()
        }).channel()
            .here((users: UserType[]) => {
            // console.log('here:' + users.length)
            activeUsers.value = users
            activeCount.value = users.length
            form.active_count = activeCount.value
            updateActiveCount()
        })
            .joining((user: UserType) => {
                // console.log('joining:' + user.username)
                activeUsers.value.push(user)
                activeCount.value ++
                form.active_count = activeCount.value
                updateActiveCount()
            })
            .leaving((user: UserType) => {
                // console.log('leaving:' + user.username)
                activeUsers.value.splice(activeUsers.value.indexOf(user,1))
                activeCount.value --
                form.active_count = activeCount.value
                updateActiveCount()
            })

    watch(newMessages.value, () => {
        nextTick(() => {
            scrollToBottom()
        })
    })
</script>

<template>
    <Head :title="room.name + ' Room'" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
        <Card class="p-6 h-full">
            <CardTitle>
                <div class="flex items-center justify-between">
                    <p>{{ room.name }}</p>
                    <p>Current Chatters: {{ activeCount }}</p>
                </div>
            </CardTitle>
            <CardContent class="flex space-x-6 px-0">
                <!-- CHAT USERS-->
                <Card class="border gap-0 py-0 w-1/3">
                    <CardTitle class="text-center border text-lg py-2">Members</CardTitle>
                    <CardContent class="px-0 h-116 max-h-116 overflow-y-auto">
                        <p
                            class="text-center py-2"
                            v-if="activeUsers.length <= 0"
                        >loading...</p>
                        <div
                            class="hover:bg-gray-200"
                            v-for="(user, index) in activeUsers"
                            :key="index"
                        >
                            <ChatUsers :user />
                        </div>
                    </CardContent>
                </Card>
                <!-- CHAT USERS-->

                <!-- CHAT MESSAGES & FORM-->
                <Card class="border gap-0 py-0 w-2/3">
                    <CardContent class="px-0 h-104 max-h-104 overflow-y-auto">
                        <p
                            class="text-center py-2"
                            v-if="newMessages.length <= 0"
                        >
                            Be the first...
                        </p>
                        <!-- CHAT MESSAGES -->
                        <ChatMessages
                            v-for="(message, index) in newMessages"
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
                            @scroll="scrollToBottom"
                        />
                        <!-- CHAT FORM-->
                    </div>
                </Card>
                <!-- CHAT MESSAGES & FORM-->
            </CardContent>
        </Card>
    </div>
</template>
