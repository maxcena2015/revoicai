import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

export function useCredits () {
    const totalTeamCredits = computed(() => usePage().props.auth.user?.current_team?.total_credits ?? 0)
    const isUnlimitedCreditPlan = computed(() => usePage().props.auth.user?.current_team?.is_unlimited_credit_plan ?? false)
    const isEnoughTeamCredits = computed(() => checkCredits(1))

    function checkCredits(value) {
        return (usePage().props.auth.user?.current_team?.total_credits ?? 0) >= value || usePage().props.auth.user?.current_team?.is_unlimited_credit_plan
    }

    return {
        totalTeamCredits,
        isUnlimitedCreditPlan,
        isEnoughTeamCredits,
        checkCredits
    }
}