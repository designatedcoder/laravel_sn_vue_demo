<script setup lang="ts">
    import { DropdownMenu, DropdownMenuContent, DropdownMenuGroup, DropdownMenuItem, DropdownMenuLabel, DropdownMenuSeparator, DropdownMenuTrigger } from '../ui/dropdown-menu';
    import { SidebarMenu, SidebarMenuButton, SidebarMenuItem, useSidebar } from '../ui/sidebar';
    import { Form, Link, router, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import Badge from '../ui/badge/Badge.vue';
    import { ChevronsUpDown, Trash, Bell } from '@lucide/vue';
    import Button from '../ui/button/Button.vue';
    import { Avatar, AvatarImage } from '../ui/avatar';
    import { destroy, store, update } from '@/routes/notifications';
    import { humanTime } from '@/composables/useHumanTime';
    import { NotificationDataType, NotificationType } from '@/types';
    import { useEchoNotification } from '@laravel/echo-vue';

    const { isMobile, state } = useSidebar()

    const page = usePage()

    const auth = computed(() => page.props.auth.user)

    const notifications = computed(() => page.props.auth.notifications)
    const unreads = computed(() => page.props.auth.unreadNotifications)
    const reads = computed(() => page.props.auth.readNotifications)

    useEchoNotification<NotificationType & NotificationDataType>(
        `App.Models.User.${auth.value.id}`,
        (notification) => {
            // console.log(notification);
            const newUnreadNotifications = {
                data: {
                    avatar: notification.avatar,
                    message: notification.message,
                    link: notification.link,
                    sent: notification.sent,
                    username: notification.username,
                },
                id: notification.id
            }
            unreads.value.unshift(newUnreadNotifications)
        }
    );
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        size="lg"
                        class="group text-sidebar-accent-foreground data-[state=open]:bg-sidebar-accent"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <Badge
                                    v-if="unreads.length > 0"
                                    variant="destructive"
                                    class="w-4 h-4 absolute right-0 dark:bg-red-500"
                                >
                                    {{ unreads.length }}
                                </Badge>
                                <Bell class="w-8 h-8" />
                            </div>

                            <span>Notifications</span>
                        </div>

                        <ChevronsUpDown class="ml-auto size-4" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>

                <DropdownMenuContent
                    class="min-w-56 max-w-96 max-h-124 ml-6 overflow-y-auto rounded-lg"
                    :side="
                    isMobile
                        ? 'bottom'
                        : state === 'collapsed'
                            ? 'left'
                            : 'bottom'
                    "
                    align="end"
                    :side-offset="4"
                >
                    <DropdownMenuLabel class="text-center">
                        <Form
                            :action="update()"
                            method="PATCH"
                            :options="{ preserveScroll: true }"
                            v-if="notifications.length >= 0"
                        >
                            <span v-if="unreads.length <=0">You have 0 unread notifications.</span>
                            <Button
                                type="submit"
                                variant="link"
                                class="h-6 hover:underline hover:cursor-pointer"
                                v-else
                            >
                                Mark all as read.
                            </Button>
                        </Form>
                        <span v-else>You have 0 notifications.</span>
                    </DropdownMenuLabel>

                    <DropdownMenuGroup>
                        <DropdownMenuItem
                            v-for="(unread, index) in unreads"
                            :key="index"
                            class="flex items-center justify-between bg-gray-200 border-b-slate-400 border space-x-6 dark:bg-secondary dark:hover:bg-gray-800"
                        >
                            <Form
                                :action="store(unread)"
                                method="POST"
                                :options="{ preserveScroll: true }"
                                @success="() => {
                                    router.visit(unread.data.link)
                                }"
                            >
                                <Button
                                    type="submit"
                                    variant="link"
                                    class="flex space-x-2 text-left gap-0 whitespace-normal px-0 py-8 hover:cursor-pointer hover:no-underline focus-visible:ring-0 dark:hover:bg-transparent"
                                >
                                    <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                        <AvatarImage
                                            :src="unread.data.avatar"
                                            :alt="unread.data.username"
                                        />
                                    </Avatar>

                                    <div class="flex flex-col items-start space-y-2">
                                        <span>{{ unread.data.message }}</span>
                                        <span class="font-medium italic w-full">
                                            {{ humanTime(unread.data.sent) }}
                                        </span>
                                    </div>
                                </Button>
                            </Form>

                            <Form
                                :action="destroy(unread)"
                                method="DELETE"
                                :options="{ preserveScroll: true }"
                            >
                                <Button
                                    type="submit"
                                    variant="ghost"
                                    class="hover:cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-600"
                                >
                                    <Trash class="text-red-500" />
                                </Button>
                            </Form>
                        </DropdownMenuItem>
                    </DropdownMenuGroup>

                    <DropdownMenuSeparator />

                    <DropdownMenuGroup>
                        <DropdownMenuItem
                            v-for="(read, index) in reads"
                            :key="index"
                            class="flex items-center justify-between border-b-slate-400 border"
                        >
                            <Link
                                :href="read.data.link"
                                class="flex space-x-2 text-left hover:cursor-pointer"
                            >
                                <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                    <AvatarImage
                                        :src="read.data.avatar"
                                        :alt="read.data.username"
                                    />
                                </Avatar>

                                <div class="flex flex-col items-start space-y-2">
                                    <span>{{ read.data.message }}</span>
                                    <span class="font-medium italic w-full">
                                        {{ humanTime(read.data.sent) }}
                                    </span>
                                </div>
                            </Link>

                            <Form
                                :action="destroy(read)"
                                method="DELETE"
                                :options="{ preserveScroll: true }"
                            >
                                <Button
                                    type="submit"
                                    variant="ghost"
                                    class="hover:cursor-pointer hover:bg-gray-300 dark:hover:bg-gray-600"
                                >
                                    <Trash class="text-red-500" />
                                </Button>
                            </Form>
                        </DropdownMenuItem>
                    </DropdownMenuGroup>
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>
