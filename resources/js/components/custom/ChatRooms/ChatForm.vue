<script setup lang="ts">
    import InputError from '@/components/InputError.vue';
    import Button from '@/components/ui/button/Button.vue';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import { Textarea } from '@/components/ui/textarea';
    import { store } from '@/routes/rooms';
    import { RoomType } from '@/types/social';
    import { Form } from '@inertiajs/vue3';

    defineProps<{
        room: RoomType,
        username: string,
    }>()

    const emit = defineEmits(['scroll'])
</script>

<template>
    <Form
        :action="store(room.slug)"
        method="POST"
        :resetOnSuccess="['body']"
        :options="{preserveScroll: true}"
        @success="emit('scroll')"
        v-slot="{ errors, processing }"
        class="flex justify-between space-x-4 w-full"
    >
        <div class="flex flex-col justify-center w-full">
            <Textarea
                id="body"
                name="body"
                :placeholder="'Start chatting @' + username + '...'"
            ></Textarea>

            <InputError class="mt-2" :message="errors.body" />
        </div>
        <Button type="submit">
            <Spinner v-if="processing" />
            Submit
        </Button>
    </Form>
</template>
