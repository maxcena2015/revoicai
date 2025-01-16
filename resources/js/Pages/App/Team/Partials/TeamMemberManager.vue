<template>
    <div>
        <div v-if="userPermissions.canAddTeamMembers">
            <SectionBorder />

            <!-- Add Team Member -->
            <FormSection @submitted="addTeamMember">
                <template #title>
                    {{ $t('addTeamMember') }}
                </template>

                <template #description>
                    {{ $t('addTeamMember_Desc') }}
                </template>

                <template #form>
                    <div class="col-span-6">
                        <div class="max-w-xl text-sm text-gray-600">
                            {{ $t('addTeamMember_Note') }}
                        </div>
                    </div>

                    <!-- Member Email -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="email" :value="$t('email')" />
                        <TextInput
                            id="email"
                            v-model="addTeamMemberForm.email"
                            type="email"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="addTeamMemberForm.errors.email" class="mt-2" />
                    </div>

                    <!-- Role -->
                    <div v-if="availableRoles.length > 0" class="col-span-6 lg:col-span-4">
                        <InputLabel for="roles" :value="$t('role')" />
                        <InputError :message="addTeamMemberForm.errors.role" class="mt-2" />

                        <div class="relative z-0 mt-1 border border-gray-200 rounded-lg cursor-pointer">
                            <button
                                v-for="(role, i) in availableRoles"
                                :key="role.key"
                                type="button"
                                class="relative px-4 py-3 inline-flex w-full rounded-lg focus:z-10 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                                :class="{'border-t border-gray-200 focus:border-none rounded-t-none': i > 0, 'rounded-b-none': i != Object.keys(availableRoles).length - 1}"
                                @click="addTeamMemberForm.role = role.key"
                            >
                                <div :class="{'opacity-50': addTeamMemberForm.role && addTeamMemberForm.role != role.key}">
                                    <!-- Role Name -->
                                    <div class="flex items-center">
                                        <div class="text-sm text-gray-600" :class="{'font-semibold': addTeamMemberForm.role == role.key}">
                                            {{ role.name }}
                                        </div>

                                        <svg v-if="addTeamMemberForm.role == role.key" class="ml-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>

                                    <!-- Role Description -->
                                    <div class="mt-2 text-xs text-gray-600 text-left">
                                        {{ role.description }}
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>
                </template>

                <template #actions>
                    <ActionMessage :on="addTeamMemberForm.recentlySuccessful" class="mr-3">
                        {{ $t('added') }}
                    </ActionMessage>
                    <PrimaryButton :class="{ 'opacity-25': addTeamMemberForm.processing }" :disabled="addTeamMemberForm.processing">
                        {{ $t('add') }}
                    </PrimaryButton>
                </template>
            </FormSection>
        </div>

        <div v-if="team.team_invitations.length > 0 && userPermissions.canAddTeamMembers">
            <SectionBorder />

            <!-- Team Member Invitations -->
            <ActionSection class="mt-10 sm:mt-0">
                <template #title>
                    {{ $t('pendingTeamInvitations') }}
                </template>

                <template #description>
                    {{ $t('pendingTeamInvitations_Desc') }}
                </template>

                <!-- Pending Team Member Invitation List -->
                <template #content>
                    <div class="space-y-6">
                        <div v-for="invitation in team.team_invitations" :key="invitation.id" class="flex items-center justify-between">
                            <div class="text-gray-600">
                                {{ invitation.email }}
                            </div>

                            <div class="flex items-center">
                                <!-- Cancel Team Invitation -->
                                <button
                                    v-if="userPermissions.canRemoveTeamMembers"
                                    class="cursor-pointer ml-6 text-sm text-red-500 focus:outline-none"
                                    @click="cancelTeamInvitation(invitation)"
                                >
                                    {{ $t('cancel') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </ActionSection>
        </div>

        <div v-if="team.users.length > 0">
            <SectionBorder />

            <!-- Manage Team Members -->
            <ActionSection class="mt-10 sm:mt-0">
                <template #title>
                    {{ $t('teamMembers') }}
                </template>

                <template #description>
                    {{ $t('teamMembers_Desc') }}
                </template>

                <!-- Team Member List -->
                <template #content>
                    <div class="space-y-6">
                        <div v-for="user in team.users" :key="user.id" class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img class="w-8 h-8 rounded-full object-cover" :src="user.profile_photo_url" :alt="user.name">
                                <div class="ml-4">
                                    {{ user.name }}
                                </div>
                            </div>

                            <div class="flex items-center">
                                <!-- Manage Team Member Role -->
                                <button
                                    v-if="userPermissions.canUpdateTeamMembers && availableRoles.length"
                                    class="ml-2 text-sm text-gray-400 underline"
                                    @click="manageRole(user)"
                                >
                                    {{ displayableRole(user.membership.role) }}
                                </button>
                                <div v-else-if="availableRoles.length" class="ml-2 text-sm text-gray-400">
                                    {{ displayableRole(user.membership.role) }}
                                </div>

                                <!-- Leave Team -->
                                <button
                                    v-if="$page.props.auth.user.id === user.id"
                                    class="cursor-pointer ml-6 text-sm text-red-500"
                                    @click="confirmLeavingTeam"
                                >
                                    {{ $t('leave') }}
                                </button>

                                <!-- Remove Team Member -->
                                <button
                                    v-else-if="userPermissions.canRemoveTeamMembers"
                                    class="cursor-pointer ml-6 text-sm text-red-500"
                                    @click="confirmTeamMemberRemoval(user)"
                                >
                                    {{ $t('remove') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </ActionSection>
        </div>

        <SectionBorder />

        <!-- Connect seller account -->
        <ActionSection class="mt-10 sm:mt-0">
            <template #title>
                {{ $t('connectAmazonAccount') }}
            </template>

            <template #description>
                {{ $t('connectAmazonAccount_Desc') }}
            </template>

            <!-- Connects accounts List -->
            <template #content>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center w-1/3">
                            <div />
                        </div>
                        <div class="w-full grid grid-cols-3 gap-4">
                            <div v-for="(regionsName, key) in regionsNames" :key="key" class="flex items-center">
                                {{ regionsName }}
                            </div>
                        </div>
                    </div>

                    <div v-for="(connectsAccount, account) in connectsAccountsAmazon" :key="account" class="flex items-center justify-between">
                        <div class="flex items-center w-1/3">
                            <div>
                                {{ $t('account.' + account) }}
                            </div>
                        </div>

                        <div class="w-full grid grid-cols-3 gap-4">
                            <div v-for="(regionsName, key) in regionsNames" :key="key" class="flex items-center">
                                <div class="whitespace-nowrap text-sm text-gray-500">
                                    <span
                                        class="flex justify-start text-xs font-medium items-center"
                                    >
                                        <template v-if="!connectsAccount[key]">
                                            <PrimaryButton
                                                type="button"
                                                class="!text-xxs"
                                                @click="connectToAmazon(account, key)"
                                            >
                                                {{ $t('connect') }}
                                            </PrimaryButton>
                                        </template>

                                        <template v-else>
                                            <template v-if="connectsAccount[key]?.marketplaces ?? false">
                                                <button
                                                    type="button"
                                                    :title="$t('viewMarketplaces')"
                                                    @click="openMarketplacesModal(connectsAccount[key].auth_type, connectsAccount[key].region, connectsAccount[key].marketplaces)"
                                                >
                                                    <BuildingStorefrontIcon class="inline h-6 w-6 mr-1 text-blue-700 hover:stroke-2" aria-hidden="true" />
                                                </button>
                                            </template>

                                            <template v-if="connectsAccount[key].active">
                                                <span class="px-2 py-1 border border-green-400 bg-green-50 text-green-700 ring-green-600/20 rounded-md">
                                                    Active
                                                </span>
                                            </template>

                                            <template v-else-if="!connectsAccount[key].active">
                                                <span class="px-2 py-1 border border-gray-400 bg-gray-50 text-gray-700 ring-gray-600/20 rounded-md">
                                                    Inactive
                                                </span>

                                                <button
                                                    type="button"
                                                    :title="$t('reconnect')"
                                                    @click="reconnectToAmazon(connectsAccount[key].id)"
                                                >
                                                    <ArrowPathIcon class="h-6 w-6 ml-2 text-green-700 hover:stroke-2" aria-hidden="true" />
                                                </button>
                                            </template>
                                        </template>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </ActionSection>

        <!-- Role Management Modal -->
        <DialogModal :show="currentlyManagingRole" @close="currentlyManagingRole = false">
            <template #title>
                {{ $t('manageRole') }}
            </template>

            <template #content>
                <div v-if="managingRoleFor">
                    <div class="relative z-0 mt-1 border border-gray-200 rounded-lg cursor-pointer">
                        <button
                            v-for="(role, i) in availableRoles"
                            :key="role.key"
                            type="button"
                            class="relative px-4 py-3 inline-flex w-full rounded-lg focus:z-10 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500"
                            :class="{'border-t border-gray-200 focus:border-none rounded-t-none': i > 0, 'rounded-b-none': i !== Object.keys(availableRoles).length - 1}"
                            @click="updateRoleForm.role = role.key"
                        >
                            <div :class="{'opacity-50': updateRoleForm.role && updateRoleForm.role !== role.key}">
                                <!-- Role Name -->
                                <div class="flex items-center">
                                    <div class="text-sm text-gray-600" :class="{'font-semibold': updateRoleForm.role === role.key}">
                                        {{ role.name }}
                                    </div>
                                    <svg v-if="updateRoleForm.role == role.key" class="ml-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <!-- Role Description -->
                                <div class="mt-2 text-xs text-gray-600">
                                    {{ role.description }}
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </template>

            <template #footer>
                <SecondaryButton @click="currentlyManagingRole = false">
                    {{ $t('cancel') }}
                </SecondaryButton>
                <PrimaryButton
                    class="ml-3"
                    :class="{ 'opacity-25': updateRoleForm.processing }"
                    :disabled="updateRoleForm.processing"
                    @click="updateRole"
                >
                    {{ $t('save') }}
                </PrimaryButton>
            </template>
        </DialogModal>

        <!-- Leave Team Confirmation Modal -->
        <ConfirmationModal :show="confirmingLeavingTeam" @close="confirmingLeavingTeam = false">
            <template #title>
                {{ $t('leaveTeam') }}
            </template>

            <template #content>
                {{ $t('leaveTeam_Desc') }}
            </template>

            <template #footer>
                <SecondaryButton
                    @click="confirmingLeavingTeam = false"
                >
                    {{ $t('cancel') }}
                </SecondaryButton>
                <DangerButton
                    class="ml-3"
                    :class="{ 'opacity-25': leaveTeamForm.processing }"
                    :disabled="leaveTeamForm.processing"
                    @click="leaveTeam"
                >
                    {{ $t('leave') }}
                </DangerButton>
            </template>
        </ConfirmationModal>

        <!-- Remove Team Member Confirmation Modal -->
        <ConfirmationModal :show="teamMemberBeingRemoved" @close="teamMemberBeingRemoved = null">
            <template #title>
                {{ $t('removeTeamMember') }}
            </template>

            <template #content>
                {{ $t('removeTeamMember_Desc') }}
            </template>

            <template #footer>
                <SecondaryButton
                    @click="teamMemberBeingRemoved = null"
                >
                    {{ $t('cancel') }}
                </SecondaryButton>
                <DangerButton
                    class="ml-3"
                    :class="{ 'opacity-25': removeTeamMemberForm.processing }"
                    :disabled="removeTeamMemberForm.processing"
                    @click="removeTeamMember"
                >
                    {{ $t('remove') }}
                </DangerButton>
            </template>
        </ConfirmationModal>

        <!-- Show List Marketplaces Modal -->
        <ActionModal
            :show="showMarketplacesModal"
            @close="closeMarketplacesModal"
        >
            <template #title>
                {{ $t('marketplaces.' + marketplacesListData.auth_type) }} ({{ $stringFormat(regionsNames[marketplacesListData?.region]) }}): {{ $t('marketplaces.title') }}
            </template>

            <template #content>
                <div v-if="marketplacesListData" class="grid grid-cols-2 gap-6 w-full">
                    <div v-for="marketplace in marketplacesListData.items ?? []" :key="marketplace.id" class="relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:border-gray-400">
                        <IconFlag :market-code="marketplace.market_code" :market="marketplace.market" />
                    </div>
                </div>
            </template>

            <template #footer>
                <SecondaryButton
                    @click="closeMarketplacesModal"
                >
                    {{ $t('marketplaces.close') }}
                </SecondaryButton>
            </template>
        </ActionModal>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import ActionMessage from '@/Components/ActionMessage.vue'
import ActionSection from '@/Components/ActionSection.vue'
import ActionModal from '@/Components/ActionModal.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import DangerButton from '@/Components/DangerButton.vue'
import DialogModal from '@/Components/DialogModal.vue'
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TextInput from '@/Components/TextInput.vue'
import IconFlag from '@/Components/IconFlag.vue'
import { ArrowPathIcon, BuildingStorefrontIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    team: Object,
    availableRoles: Array,
    userPermissions: Object,
    regionsNames: Object,
    connectsAccountsAmazon: Object
})

const addTeamMemberForm = useForm({
    email: '',
    role: null
})

const updateRoleForm = useForm({
    role: null
})

const leaveTeamForm = useForm({})
const removeTeamMemberForm = useForm({})

const currentlyManagingRole = ref(false)
const managingRoleFor = ref(null)
const confirmingLeavingTeam = ref(false)
const teamMemberBeingRemoved = ref(null)

const addTeamMember = () => {
    addTeamMemberForm.post(route('teams.members.store', props.team), {
        errorBag: 'addTeamMember',
        preserveScroll: true,
        onSuccess: () => addTeamMemberForm.reset()
    })
}

const cancelTeamInvitation = (invitation) => {
    router.delete(route('team.invitations.destroy', invitation), {
        preserveScroll: true
    })
}

const manageRole = (teamMember) => {
    managingRoleFor.value = teamMember
    updateRoleForm.role = teamMember.membership.role
    currentlyManagingRole.value = true
}

const updateRole = () => {
    updateRoleForm.put(route('teams.members.update', [props.team, managingRoleFor.value]), {
        preserveScroll: true,
        onSuccess: () => currentlyManagingRole.value = false
    })
}

const confirmLeavingTeam = () => {
    confirmingLeavingTeam.value = true
}

const leaveTeam = () => {
    leaveTeamForm.delete(route('teams.members.destroy', [props.team, usePage().props.auth.user]))
}

const confirmTeamMemberRemoval = (teamMember) => {
    teamMemberBeingRemoved.value = teamMember
}

const removeTeamMember = () => {
    removeTeamMemberForm.delete(route('teams.members.destroy', [props.team, teamMemberBeingRemoved.value]), {
        errorBag: 'removeTeamMember',
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => teamMemberBeingRemoved.value = null
    })
}

const displayableRole = (role) => {
    return props.availableRoles.find(r => r.key === role)?.name
}

const connectToAmazon = (auth_type, region) => {
    useForm({
        _method: 'POST',
        auth_type: auth_type,
        region: region
    }).post(route('team.amazon.connect'), {
        preserveScroll: true,
        onSuccess: () => { }
    })
}

const reconnectToAmazon = (id) => {
    useForm({
        _method: 'PUT'
    }).post(route('team.amazon.reconnect', id), {
        preserveScroll: true,
        onSuccess: () => { }
    })
}

const showMarketplacesModal = ref(false)
const marketplacesListData = ref(null)

const openMarketplacesModal = (auth_type, region, marketplaces) => {
    marketplacesListData.value = {
        auth_type: auth_type,
        region: region,
        items: marketplaces
    }
    showMarketplacesModal.value = true
}

const closeMarketplacesModal = () => {
    showMarketplacesModal.value = false
    marketplacesListData.value = null
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "addTeamMember": "Add Team Member",
        "addTeamMember_Desc": "Add a new team member to your team, allowing them to collaborate with you.",
        "addTeamMember_Note": "Please provide the email address of the person you would like to add to this team.",
        "email": "Email",
        "role": "Role",
        "added": "Added.",
        "add": "Add",
        "pendingTeamInvitations": "Pending Team Invitations",
        "pendingTeamInvitations_Desc": "These people have been invited to your team and have been sent an invitation email. They may join the team by accepting the email invitation.",
        "cancel": "Cancel",
        "teamMembers": "Team Members",
        "teamMembers_Desc": "All of the people that are part of this team.",
        "connectAmazonAccount": "Connect your seller/vendor account",
        "connectAmazonAccount_Desc": "To connect your Amazon seller or vendor account please select the region to which your account belongs.",
        "account": {
            "seller": "Seller",
            "vendor": "Vendor"
        },
        "connect": "Connect",
        "notConnect": "No connect",
        "reconnect": "Reconnect",
        "viewMarketplaces": "View marketplaces",
        "marketplaces": {
            "title": "Marketplaces",
            "seller": "Seller account",
            "vendor": "Vendor account",
            "close": "Close"
        },
        "leave": "Leave",
        "remove": "Remove",
        "manageRole": "Manage Role",
        "save": "Save",
        "leaveTeam": "Leave Team",
        "leaveTeam_Desc": "Are you sure you would like to leave this team?",
        "removeTeamMember": "Remove Team Member",
        "removeTeamMember_Desc": "Are you sure you would like to remove this person from the team?"
    },
    "de": {
        "addTeamMember": "Teammitglied hinzufügen",
        "addTeamMember_Desc": "Fügen Sie Ihrem Team ein neues Teammitglied hinzu, damit es mit Ihnen zusammenarbeiten kann.",
        "addTeamMember_Note": "Bitte geben Sie die E-Mail-Adresse der Person an, die Sie diesem Team hinzufügen möchten.",
        "email": "Email",
        "role": "Rolle",
        "added": "Hinzugefügt.",
        "add": "Hinzufügen",
        "pendingTeamInvitations": "Ausstehende Teameinladungen",
        "pendingTeamInvitations_Desc": "Diese Personen wurden in Ihr Team eingeladen und haben eine Einladungs-E-Mail erhalten. Sie können dem Team beitreten, indem Sie die E-Mail-Einladung annehmen.",
        "cancel": "Abbrechen",
        "teamMembers": "Teammitglieder",
        "teamMembers_Desc": "Alle Menschen, die Teil dieses Teams sind.",
        "connectAmazonAccount": "Verbinden Sie Ihr Seller/Vendor Konto",
        "connectAmazonAccount_Desc": "Um Ihr Amazon-Verkäufer- oder Vendorenkonto zu verbinden, wählen Sie bitte die Region aus, zu der Ihr Konto gehört.",
        "account": {
            "seller": "Seller",
            "vendor": "Vendor"
        },
        "connect": "Connect",
        "notConnect": "No connect",
        "reconnect": "Wieder verbinden",
        "viewMarketplaces": "Marktplätze ansehen",
        "marketplaces": {
            "title": "Marktplätze",
            "seller": "Verkäuferkonto",
            "vendor": "Kreditorenkonto",
            "close": "Schließen"
        },
        "leave": "Verlassen",
        "remove": "Entfernen",
        "manageRole": "Rolle verwalten",
        "save": "Speichern",
        "leaveTeam": "Verlasse das Team",
        "leaveTeam_Desc": "Sind Sie sicher, dass Sie dieses Team verlassen möchten?",
        "removeTeamMember": "Teammitglied entfernen",
        "removeTeamMember_Desc": "Sind Sie sicher, dass Sie diese Person aus dem Team entfernen möchten?"
    }
}
</i18n>
