<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { IdCard, KeyRound, ShieldCheck } from 'lucide-vue-next';
import CommunityLayout from '@/Layouts/CommunityLayout.vue';
import PageHeader from '@/components/PageHeader.vue';
import Card from '@/components/ui/card/Card.vue';
import CardHeader from '@/components/ui/card/CardHeader.vue';
import CardTitle from '@/components/ui/card/CardTitle.vue';
import CardDescription from '@/components/ui/card/CardDescription.vue';
import CardContent from '@/components/ui/card/CardContent.vue';
import CardFooter from '@/components/ui/card/CardFooter.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import Badge from '@/components/ui/badge/Badge.vue';
import Button from '@/components/ui/button/Button.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { useCommunity } from '@/composables/useCommunity';

const props = defineProps({
    user: { type: Object, required: true },
});

const { url } = useCommunity();

const roleLabel = computed(() => (props.user.role === 'admin' ? 'Admin' : 'Anggota'));
const roleVariant = computed(() => (props.user.role === 'admin' ? 'soft' : 'secondary'));

const profileForm = useForm({
    name: props.user.name ?? '',
    email: props.user.email ?? '',
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function saveProfile() {
    profileForm.patch(url('profile'), {
        preserveScroll: true,
        onSuccess: () => profileForm.defaults(),
    });
}

function savePassword() {
    passwordForm.patch(url('profile/password'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
        onError: () => passwordForm.reset('current_password', 'password', 'password_confirmation'),
    });
}
</script>

<template>
    <CommunityLayout :title="`Pengaturan — ${user.name}`">
        <PageHeader
            title="Pengaturan"
            subtitle="Kelola informasi akun dan kata sandi Anda."
        />

        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Profil -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base font-bold">
                        <IdCard class="h-4 w-4" aria-hidden="true" />
                        Profil
                    </CardTitle>
                    <CardDescription>Nama dan email yang dipakai untuk masuk.</CardDescription>
                </CardHeader>
                <form @submit.prevent="saveProfile">
                    <CardContent class="space-y-4">
                        <div class="space-y-1.5">
                            <Label for="p-name">Nama</Label>
                            <Input
                                id="p-name"
                                v-model="profileForm.name"
                                autocomplete="name"
                                required
                                :aria-invalid="!!profileForm.errors.name"
                            />
                            <p v-if="profileForm.errors.name" class="text-sm text-destructive" role="alert">
                                {{ profileForm.errors.name }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="p-email">Email</Label>
                            <Input
                                id="p-email"
                                v-model="profileForm.email"
                                type="email"
                                autocomplete="username"
                                required
                                :aria-invalid="!!profileForm.errors.email"
                            />
                            <p v-if="profileForm.errors.email" class="text-sm text-destructive" role="alert">
                                {{ profileForm.errors.email }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 rounded-lg bg-muted/60 px-3 py-2 text-sm">
                            <span class="text-muted-foreground">Peran &amp; komunitas:</span>
                            <Badge :variant="roleVariant">{{ roleLabel }}</Badge>
                            <span class="text-muted-foreground">·</span>
                            <span class="font-semibold">{{ user.community.toUpperCase() }}</span>
                            <span class="inline-flex items-center gap-1 text-xs text-muted-foreground">
                                <ShieldCheck class="h-3.5 w-3.5" aria-hidden="true" />
                                tidak dapat diubah sendiri
                            </span>
                        </div>
                    </CardContent>
                    <CardFooter>
                        <Button type="submit" :disabled="profileForm.processing">
                            <Spinner v-if="profileForm.processing" data-icon="inline-start" />
                            Simpan profil
                        </Button>
                    </CardFooter>
                </form>
            </Card>

            <!-- Password -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base font-bold">
                        <KeyRound class="h-4 w-4" aria-hidden="true" />
                        Ubah password
                    </CardTitle>
                    <CardDescription>Masukkan password saat ini untuk mengonfirmasi.</CardDescription>
                </CardHeader>
                <form @submit.prevent="savePassword">
                    <CardContent class="space-y-4">
                        <div class="space-y-1.5">
                            <Label for="p-current">Password saat ini</Label>
                            <Input
                                id="p-current"
                                v-model="passwordForm.current_password"
                                type="password"
                                autocomplete="current-password"
                                required
                                :aria-invalid="!!passwordForm.errors.current_password"
                            />
                            <p v-if="passwordForm.errors.current_password" class="text-sm text-destructive" role="alert">
                                {{ passwordForm.errors.current_password }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="p-new">Password baru</Label>
                            <Input
                                id="p-new"
                                v-model="passwordForm.password"
                                type="password"
                                autocomplete="new-password"
                                required
                                :aria-invalid="!!passwordForm.errors.password"
                            />
                            <p v-if="passwordForm.errors.password" class="text-sm text-destructive" role="alert">
                                {{ passwordForm.errors.password }}
                            </p>
                            <p class="text-xs text-muted-foreground">Minimal 8 karakter, kombinasi huruf besar &amp; kecil serta angka, dan berbeda dari password lama.</p>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="p-confirm">Konfirmasi password baru</Label>
                            <Input
                                id="p-confirm"
                                v-model="passwordForm.password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                required
                            />
                        </div>
                    </CardContent>
                    <CardFooter>
                        <Button type="submit" :disabled="passwordForm.processing">
                            <Spinner v-if="passwordForm.processing" data-icon="inline-start" />
                            Perbarui password
                        </Button>
                    </CardFooter>
                </form>
            </Card>
        </div>
    </CommunityLayout>
</template>
