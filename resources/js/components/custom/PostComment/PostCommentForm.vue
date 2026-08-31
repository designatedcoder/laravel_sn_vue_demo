<script setup lang="ts">
    import InputError from '@/components/InputError.vue';
    import Button from '@/components/ui/button/Button.vue';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import Textarea from '@/components/ui/textarea/Textarea.vue';
    import { Form, usePage } from '@inertiajs/vue3';
    import { toast } from 'vue-sonner';

    defineProps<{
        action: string,
        authUsername: string,
        btnTxt: string,
        btnClr?: string,
        bgClr?: string,
        profile?: number
    }>()

    const page = usePage()
</script>

<template>
    <Form
        :action="action"
        method="POST"
        @success="() => {
            if (page.flash.message) {
                toast(page.flash.message, { position: 'top-right'})
            }
        }"
        :transform="(data) => ({
            ...data,
            profile: profile
        })"
        :resetOnSuccess="['body']"
        :options="{
            preserveScroll: true
        }"
        v-slot="{errors, processing}"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-2">
            <Textarea
                id="body"
                name="body"
                class="mt-1 block w-full"
                :class="bgClr ? bgClr : ''"
                :placeholder="`Post something @` + authUsername + ` ...`"
            />
            <InputError class="mt-2" :message="errors.body" />
        </div>

        <div class="flex justify-end items-center gap-4">
            <Button
                type="submit"
                class="hover:cursor-pointer"
                :class="btnClr ? btnClr : ''"
                :disabled="processing"
            >
                <Spinner
                    class="h-4 w-4 animate-spin"
                    v-if="processing"
                />
                {{ btnTxt }}
            </Button>
        </div>
    </Form>
</template>
