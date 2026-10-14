<script setup lang="ts">
    import { Form, Head, usePage } from '@inertiajs/vue3';
    import { Link } from '@inertiajs/vue3';
    import { computed, ref } from 'vue';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import DeleteUser from '@/components/DeleteUser.vue';
    import Heading from '@/components/Heading.vue';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { edit } from '@/routes/profile';
    import { send } from '@/routes/verification';
    import { InputGroup, InputGroupAddon, InputGroupInput, InputGroupText } from '@/components/ui/input-group';
    import { Select, SelectContent, SelectGroup, SelectItem, SelectLabel, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { getInitials } from '@/composables/useInitials';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Profile settings',
                    href: edit(),
                },
            ],
        },
    });

    const page = usePage();
    const user = computed(() => page.props.auth.user);

    const genders = ref(['Female', 'Male', 'Prefer Not to Say'])

    const photoPreview = ref(null)
    const photoInput = ref(null)
    const newPhoto = ref('')

    const updatePhotoPreview = () => {
        const photo = photoInput.value.files[0]

        if (! photo) return;

        const reader = new FileReader();

        reader.onload = (e) => {
            photoPreview.value = e.target.result
            newPhoto.value = reader.result
        }

        reader.readAsDataURL(photo)
    }

    const selectNewPhoto = () => {
        photoInput.value.click()
    }
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <div class="flex flex-col space-y-6">
        <Heading
            variant="small"
            title="Profile"
            description="Update your name and email address"
        />

        <Form
            v-bind="ProfileController.update.form()"
            :transform="(data) => ({
                ...data,
                photo: newPhoto
            })"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <!-- Profile Photo -->
            <div class="col-span-6 sm:col-span-4">
                <div class="flex items-center space-x-4 mt-4">
                    <!-- Current Profile Photo -->
                    <Avatar
                        v-show="! photoPreview"
                        class="h-20 w-20 overflow-hidden"
                    >
                        <AvatarImage :src="user.avatar" :alt="user.username"
                        />
                        <AvatarFallback class="rounded-lg text-black dark:text-white">
                            {{ getInitials(user.username) }}
                        </AvatarFallback>
                    </Avatar>

                    <!-- New Profile Photo Preview -->
                    <div v-show="photoPreview">
                        <span
                            class="block rounded-full size-20 bg-cover bg-no-repeat bg-center"
                            :style="'background-image: url(\'' + photoPreview + '\');'"
                        ></span>
                    </div>

                    <div>
                        <input
                            id="photo"
                            ref="photoInput"
                            type="file"
                            class="hidden"
                            @change="updatePhotoPreview"
                        >
                        <Button
                            class="mt-2"
                            @click.prevent="selectNewPhoto"
                        >
                            Select a new photo
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input
                    id="name"
                    class="mt-1 block w-full"
                    name="name"
                    :default-value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Full name"
                />
                <InputError class="mt-2" :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="username">Username</Label>
                <InputGroup>
                    <InputGroupInput
                        id="username"
                        name="username"
                        :default-value="user.username"
                        autocomplete="username"
                        placeholder="Username"
                        class="mt-1 block w-full"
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
                    :default-value="user.gender"
                    type="text"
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
                    class="mt-1 block w-full"
                    name="email"
                    :default-value="user.email"
                    required
                    autocomplete="username"
                    placeholder="Email address"
                />
                <InputError class="mt-2" :message="errors.email" />
            </div>

            <div v-if="page.props.mustVerifyEmail && !user.email_verified_at">
                <p class="-mt-4 text-sm text-muted-foreground">
                    Your email address is unverified.
                    <Link
                        :href="send()"
                        as="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing" data-test="update-profile-button"
                    >Save</Button
                >
            </div>
        </Form>
    </div>

    <DeleteUser />
</template>
