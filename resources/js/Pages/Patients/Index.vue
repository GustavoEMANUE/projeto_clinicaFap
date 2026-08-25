
    <script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    patients: Array,
});

const form = useForm({
    name: '',
    cpf: '',
    birth_date: '',
    phone: '',
    email: '',
    address: '',
    clinic_id: 1, // ajustar depois para selecionar dinamicamente
});

function submit() {
    form.post(route('patients.store'), {
        onSuccess: () => form.reset(),
    });
}

function remove(id) {
    if (confirm('Tem certeza que deseja excluir este paciente?')) {
        useForm({}).delete(route('patients.destroy', id));
    }
}
</script>

<template>
    <Head title="Pacientes" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pacientes</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Formulário de cadastro -->
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <h3 class="font-medium mb-4">Novo Paciente</h3>
                    <form @submit.prevent="submit" class="grid grid-cols-2 gap-4">
                        <input v-model="form.name" type="text" placeholder="Nome" class="border rounded p-2" required />
                        <input v-model="form.cpf" type="text" placeholder="CPF" class="border rounded p-2" />
                        <input v-model="form.birth_date" type="date" class="border rounded p-2" />
                        <input v-model="form.phone" type="text" placeholder="Telefone" class="border rounded p-2" />
                        <input v-model="form.email" type="email" placeholder="Email" class="border rounded p-2" />
                        <input v-model="form.address" type="text" placeholder="Endereço" class="border rounded p-2" />

                        <button type="submit" class="col-span-2 bg-indigo-600 text-white rounded p-2" :disabled="form.processing">
                            Salvar
                        </button>
                    </form>
                </div>

                <!-- Lista de pacientes -->
                <div class="bg-white shadow sm:rounded-lg">
                    <table class="w-full text-left">
                        <thead class="border-b">
                            <tr>
                                <th class="p-4">Nome</th>
                                <th class="p-4">Telefone</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="patient in patients" :key="patient.id" class="border-b">
                                <td class="p-4">{{ patient.name }}</td>
                                <td class="p-4">{{ patient.phone }}</td>
                                <td class="p-4">{{ patient.email }}</td>
                                <td class="p-4">
                                    <button @click="remove(patient.id)" class="text-red-600">Excluir</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>