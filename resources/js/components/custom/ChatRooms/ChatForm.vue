<script setup lang="ts">
    import Button from '@/components/ui/button/Button.vue';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import { Textarea } from '@/components/ui/textarea';
    import { Form } from '@inertiajs/vue3';

</script>

<template>
    <Form class="flex justify-between space-x-4 w-full">
        <div class="flex flex-col justify-center w-full">
            <Textarea
                id="body"
                name="body"
                placeholder="Start chatting username..."
            ></Textarea>

            <!-- <InputError class="mt-2" :message="errors.body" /> -->
        </div>
        <Button type="submit">
            <Spinner />
            Submit
        </Button>
    </Form>
</template>
