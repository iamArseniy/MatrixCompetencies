<template>
    <div class="carousel-wrapper">
        <Carousel class="carousel">
            <CarouselContent class="carousel-content">
                <CarouselItem v-for="(group, gIndex) in filteredCompetencies" :key="gIndex" class="carousel-item">
                    <div class="item-container">
                        <p class="item-title">{{ group.name }}</p>
                        <LUCard class="card">
                            <LUCardContent class="card-content">
                                <PolarArea :data="getChartData(group)" :options="options" />
                            </LUCardContent>
                        </LUCard>
                    </div>
                </CarouselItem>
            </CarouselContent>
            <CarouselPrevious class="carousel-nav" />
            <CarouselNext class="carousel-nav" />
        </Carousel>
    </div>
</template>

<script setup lang="ts">
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import { Carousel, CarouselContent, CarouselItem, CarouselNext, CarouselPrevious } from '@components/ui/carousel';
import { LUCard, LUCardContent } from '@lu';
import { ArcElement, Chart as ChartJS, Legend, RadialLinearScale, Tooltip } from 'chart.js';
import { computed } from 'vue';
import { PolarArea } from 'vue-chartjs';

const props = defineProps<{
    competencies: CompetencyGroup[];
}>();

ChartJS.register(RadialLinearScale, ArcElement, Tooltip, Legend);
const filteredCompetencies = computed(() =>
    props.competencies.filter((group) => (group.competencies?.length ?? 0) > 0)
);

const getChartData = (group: CompetencyGroup) => {
    const labels: string[] = [];
    const scores: number[] = [];

    group.competencies?.forEach((comp) => {
        const firstScore = comp?.userCompetencyScores?.[0];
        const score = firstScore?.score ?? null;
        const lead = firstScore?.leadMarkAverage ?? null;
        if (score === null && lead === null) return;

        const finalScore = ((score ?? 0) + (lead ?? 0)) / 2;
        labels.push(comp.name);
        scores.push(finalScore);
    });

    return {
        labels,
        datasets: [
            {
                data: scores,
                backgroundColor: labels.map((_, i) => colors[i % colors.length]),
                borderWidth: 1,
            },
        ],
    };
};

const colors = [
    'rgba(255,99,132,0.7)',
    'rgba(54,162,235,0.7)',
    'rgba(201,203,207,0.7)',
    'rgba(153,102,255,0.7)',
    'rgba(255,206,86,0.7)',
    'rgba(75,192,192,0.7)',
    'rgba(255,159,64,0.7)',
];

const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
    },
    scales: {
        r: {
            min: 0,
            max: 10,
            ticks: {
                stepSize: 1,
            },
        },
    },
};
</script>

<style scoped>
.carousel-wrapper {
    position: relative;
    width: 100%;
    max-width: 350px;
    margin: 0 auto;
}

.carousel {
    width: 100%;
}

.carousel-content {
    display: flex;
    gap: 12px;
}

.carousel-item {
    flex: 0 0 auto;
}

.item-container {
    padding: 4px;
}

.item-title {
    margin-bottom: 20px;
    font-size: 16px;
    font-weight: 600;
    text-align: center;
}

.card {
    width: 330px;
    height: 330px;
    display: flex;
    flex-direction: column;
    margin: 8px auto;
    border-radius: 8px;
    box-shadow: 0 0 4px rgba(0, 0, 0, 0.1);
}

.card-content {
    display: flex;
    flex-direction: column;
}

.carousel-nav {
    position: absolute;
    top: 50%;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.no-diagram {
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 480px) {
    .carousel-wrapper {
        max-width: 250px;
    }

    .card {
        width: 240px;
        height: 240px;
    }

    .item-title {
        font-size: 14px;
        margin-bottom: 12px;
    }

    .card-content {
        padding: 6px;
    }

    .carousel-nav {
        width: 28px;
        height: 28px;
    }
}
</style>
