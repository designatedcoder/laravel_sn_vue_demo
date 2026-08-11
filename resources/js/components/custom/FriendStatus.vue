<script setup lang="ts">
    import { Form } from '@inertiajs/vue3';
    import Button from '../ui/button/Button.vue';
    import { Hourglass } from '@lucide/vue';
    import { UserType } from '@/types/social';
    import { destroy, edit, store, update } from '@/routes/friends';

    defineProps<{
        isFriendsWith: boolean,
        friendRequestSentTo: boolean,
        friendRequestSentFrom: boolean,
        user: UserType,
    }>()
</script>

<template>
    <div class="flex items-center justify-end space-x-2">
        <template v-if="isFriendsWith">
            <Form
                :action="destroy(user)"
                method="DELETE"
                :options="{preserveScroll: true}"
            >
                <Button
                    type="submit"
                    class="hover:cursor-pointer"
                    variant="destructive"
                >
                    Unfriend
                </Button>
            </Form>
        </template>

        <template v-else-if="friendRequestSentFrom">
            <Form
                :action="update(user)"
                method="PATCH"
                :options="{preserveScroll: true}"
            >
                <Button
                    type="submit"
                    class="bg-green-500 hover:bg-green-600 hover:cursor-pointer"
                >
                    Accept
                </Button>
            </Form>

            <Form
                :action="edit(user)"
                method="PUT"
                :options="{preserveScroll: true}"
            >
                <Button
                    type="submit"
                    class="hover:cursor-pointer"
                    variant="destructive"
                >
                    Ignore
                </Button>
            </Form>
        </template>

        <template v-else-if="friendRequestSentTo">
            <div class="flex items-center space-x-2">
                <Hourglass class="text-green-500" />
                <span>Pending response...</span>
            </div>
        </template>

        <template v-else>
            <Form
                :action="store(user)"
                method="POST"
                :options="{preserveScroll: true}"
            >
                <Button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 hover:cursor-pointer"
                >
                    Add Friend
                </Button>
            </Form>
        </template>
    </div>
</template>
