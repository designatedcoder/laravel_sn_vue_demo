<script setup lang="ts">
    import { Form, Head } from '@inertiajs/vue3';
    import InputError from '@/components/InputError.vue';
    import PasswordInput from '@/components/PasswordInput.vue';
    import TextLink from '@/components/TextLink.vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { login } from '@/routes';
    import { store } from '@/routes/register';
    import { InputGroup, InputGroupAddon, InputGroupInput, InputGroupText } from '@/components/ui/input-group';
    import { Select, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
    import { ref } from 'vue';

    defineProps<{
        passwordRules: string;
    }>();

    defineOptions({
        layout: {
            title: 'Create an account',
            description: 'Enter your details below to create your account',
        },
    });

    const genders = ref(['Female', 'Male', 'Prefer Not to Say'])
</script>

<template>
    <Head title="Register" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Full name"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="username">Username</Label>
                <InputGroup>
                    <InputGroupInput
                        id="username"
                        :tabindex="2"
                        autocomplete="username"
                        name="username"
                        placeholder="Username"
                        required
                    />
                    <InputGroupAddon>
                        <InputGroupText>@</InputGroupText>
                    </InputGroupAddon>
                </InputGroup>
                <InputError :message="errors.username" />
            </div>

            <div class="grid gap-2">
                <Label for="gender">Gender</Label>
                <Select
                    id="gender"
                    name="gender"
                    :tabindex="3"
                    required
                >
                    <SelectTrigger class="w-full">
                        <SelectValue placeholder="Select a gender" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectGroup>
                            <SelectLabel>Genders</SelectLabel>
                            <SelectItem
                                v-for="(item, index) in genders"
                                :key="index"
                                :value="item"
                            >{{ item }}</SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>

                <InputError :message="errors.gender" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="4"
                    autocomplete="email"
                    name="email"
                    placeholder="email@example.com"
                    required
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="5"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirm password</Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="6"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Confirm password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                tabindex="7"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Create account
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Already have an account?
            <TextLink
                :href="login()"
                class="underline underline-offset-4"
                :tabindex="8"
                >Log in</TextLink
            >
        </div>
    </Form>
</template>
