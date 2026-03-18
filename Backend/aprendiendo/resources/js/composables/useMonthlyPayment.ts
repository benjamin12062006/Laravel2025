import { computed, Ref, isRef } from 'vue';

export const useMonthlyPayment = (
  total: Ref<number> | number,
  interesRate: Ref<number> | number,
  duration: Ref<number> | number
) => {
  const monthlyPayment = computed(() => {
    const principal = isRef(total) ? total.value : total;
    const rate = isRef(interesRate) ? interesRate.value : interesRate;
    const years = isRef(duration) ? duration.value : duration;
    if (!principal || !years) return 0;
    const mRate = rate / 100 / 12;
    const n = years * 12;
    if (mRate === 0) return principal / n;
    const pow = Math.pow(1 + mRate, n);
    return (principal * mRate * pow) / (pow - 1);
  });
  const totalPaid = computed(() => {
    return (isRef(duration) ? duration.value : duration) * 12 * monthlyPayment.value;
  });

  const totalInterest = computed(() => {
    const principal = isRef(total) ? total.value : total;
    if (!principal) return 0;
    return totalPaid.value - principal;
  });

  return { monthlyPayment, totalPaid, totalInterest };
};