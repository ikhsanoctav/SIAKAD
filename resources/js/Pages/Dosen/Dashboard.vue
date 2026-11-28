<script setup>
import LecturerDashboard from '@/Pages/Lecturer/Dashboard.vue';

defineProps({
    stats: { type: Object, default: () => ({}) },
    studyPlans: { type: Array, default: () => [] },
    classes: { type: Array, default: () => [] },
    lecturers: { type: Array, default: () => [] },
    courses: { type: Array, default: () => [] },
});
</script>

<template>
    <LecturerDashboard
        :stats="stats"
        :study-plans="studyPlans"
        :classes="classes"
        :lecturers="lecturers"
        :courses="courses"
    />
</template>
