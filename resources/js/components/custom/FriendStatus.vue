<script setup lang="ts">
    import { Form } from '@inertiajs/vue3';
    import Button from '../ui/button/Button.vue';
    import { Hourglass } from '@lucide/vue';

    defineProps<{
        isFriendsWith: boolean,
        friendRequestSentTo: boolean,
        friendRequestSentFrom: boolean,
    }>()
</script>

<template>
    <div class="flex items-center justify-end space-x-2">
        <template v-if="isFriendsWith">
            <Form>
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
            <Form>
                <Button
                    type="submit"
                    class="bg-green-500 hover:bg-green-600 hover:cursor-pointer"
                >Accept
                </Button>
            </Form>

            <Form>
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
            <Form>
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
